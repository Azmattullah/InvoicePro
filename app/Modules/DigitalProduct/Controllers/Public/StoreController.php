<?php

namespace App\Modules\DigitalProduct\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\DigitalProduct;
use App\Models\DigitalProductOrder;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class StoreController extends Controller
{
    public function index($user_id)
    {
        $vendor = User::findOrFail($user_id);
        $sub = $vendor->currentSubscription();
        if (!$sub || !$sub->plan->has_digital_products) {
            abort(404, 'Store not found or feature disabled.');
        }
        $products = $vendor->digitalProducts()->where('is_active', true)->latest()->paginate(12);
        return view('DigitalProduct::public.store', compact('vendor', 'products'));
    }

    public function showProduct($user_id, $slug)
    {
        $vendor = User::findOrFail($user_id);
        $product = $vendor->digitalProducts()->where('slug', $slug)->where('is_active', true)->firstOrFail();
        return view('DigitalProduct::public.product', compact('vendor', 'product'));
    }

    public function checkout(Request $request, $user_id, $slug)
    {
        $vendor = User::findOrFail($user_id);
        $product = $vendor->digitalProducts()->where('slug', $slug)->where('is_active', true)->firstOrFail();

        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
        ]);

        $amount = $product->price - $product->discount_amount;
        if ($amount < 0) $amount = 0;
        if ($product->tax_rate > 0) {
            $amount += ($amount * ($product->tax_rate / 100));
        }

        $order = DigitalProductOrder::create([
            'product_id'     => $product->id,
            'user_id'        => $vendor->id,
            'customer_name'  => $request->customer_name,
            'customer_email' => $request->customer_email,
            'amount'         => $amount,
            'status'         => 'pending',
            'order_hash'     => Str::uuid()->toString(),
        ]);

        // Notify the vendor immediately when a client places an order
        UserNotification::create([
            'user_id' => $vendor->id,
            'title'   => __('New Digital Product Order'),
            'message' => __(':name ordered ":product" for $:amount', [
                'name'    => $request->customer_name,
                'product' => $product->title,
                'amount'  => number_format($amount, 2),
            ]),
            'type'    => 'order',
            'link'    => route('user.digital-products.orders'),
            'is_read' => false,
        ]);

        return redirect()->route('public.store.payment', $order->order_hash);
    }

    public function payment($hash)
    {
        $order = DigitalProductOrder::with(['product', 'vendor.userGateways'])->where('order_hash', $hash)->firstOrFail();

        if ($order->status === 'paid') {
            return redirect()->route('public.store.success', $order->order_hash);
        }

        $eligibleGateways = $order->vendor->userGateways->filter(function($gateway) use ($order) {
            if (!$gateway->is_active) return false;
            $amount = (float) $order->amount;
            $min = $gateway->min_amount !== null ? (float) $gateway->min_amount : 0;
            $max = $gateway->max_amount !== null ? (float) $gateway->max_amount : 0;
            if ($min > 0 && $amount < $min) return false;
            if ($max > 0 && $amount > $max) return false;
            return true;
        });

        return view('DigitalProduct::public.payment', compact('order', 'eligibleGateways'));
    }

    public function process(Request $request, $hash)
    {
        $order = DigitalProductOrder::with(['product', 'vendor'])->where('order_hash', $hash)->firstOrFail();

        if ($order->status === 'paid') {
            return redirect()->route('public.store.success', $order->order_hash);
        }

        $request->validate(['gateway_id' => 'required|exists:user_gateways,id']);

        $gateway = $order->vendor->userGateways()->where('id', $request->gateway_id)->where('is_active', true)->firstOrFail();

        // Store chosen gateway so we can mark order paid on callback
        $order->update(['payment_method' => $gateway->type, 'gateway_id' => $gateway->id]);

        return match($gateway->type) {
            'stripe' => $this->handleStripe($order, $gateway),
            'paypal' => $this->handlePaypal($order, $gateway),
            'paystack' => $this->handlePaystack($order, $gateway),
            'flutterwave' => $this->handleFlutterwave($order, $gateway),
            'razorpay' => $this->handleRazorpay($order, $gateway),
            default => back()->with('error', 'This payment method is not yet supported for digital products.')
        };
    }

    protected function handleStripe($order, $gateway)
    {
        \Stripe\Stripe::setApiKey($gateway->credentials['secret_key']);
        $session = \Stripe\Checkout\Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => ['name' => $order->product->title],
                    'unit_amount' => (int)($order->amount * 100),
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => route('public.store.success', $order->order_hash) . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('public.store.payment', $order->order_hash),
        ]);
        return redirect($session->url);
    }

    protected function handlePaypal($order, $gateway)
    {
        $clientId = $gateway->credentials['client_id'];
        $secret = $gateway->credentials['secret'];
        $baseUrl = 'https://api-m.paypal.com';

        $tokenResponse = \Illuminate\Support\Facades\Http::asForm()
            ->withBasicAuth($clientId, $secret)
            ->post($baseUrl . '/v1/oauth2/token', ['grant_type' => 'client_credentials']);

        if (!$tokenResponse->successful()) {
            return back()->with('error', 'Could not connect to PayPal.');
        }

        $accessToken = $tokenResponse->json()['access_token'];
        $response = \Illuminate\Support\Facades\Http::withToken($accessToken)
            ->post($baseUrl . '/v2/checkout/orders', [
                'intent' => 'CAPTURE',
                'purchase_units' => [[
                    'amount' => ['currency_code' => 'USD', 'value' => number_format($order->amount, 2, '.', '')],
                    'description' => $order->product->title,
                ]],
                'application_context' => [
                    'return_url' => route('public.store.success', $order->order_hash),
                    'cancel_url' => route('public.store.payment', $order->order_hash),
                ]
            ]);

        if ($response->successful()) {
            foreach ($response->json()['links'] as $link) {
                if ($link['rel'] === 'approve') return redirect($link['href']);
            }
        }
        return back()->with('error', 'PayPal order creation failed.');
    }

    protected function handlePaystack($order, $gateway)
    {
        $response = \Illuminate\Support\Facades\Http::withToken($gateway->credentials['secret_key'])
            ->post('https://api.paystack.co/transaction/initialize', [
                'email' => $order->customer_email,
                'amount' => (int)($order->amount * 100),
                'callback_url' => route('public.store.success', $order->order_hash),
            ]);
        if ($response->successful()) {
            return redirect($response->json()['data']['authorization_url']);
        }
        return back()->with('error', 'Paystack initialization failed.');
    }

    protected function handleFlutterwave($order, $gateway)
    {
        $response = \Illuminate\Support\Facades\Http::withToken($gateway->credentials['secret_key'])
            ->post('https://api.flutterwave.com/v3/payments', [
                'tx_ref' => 'DPO-' . $order->id . '-' . time(),
                'amount' => $order->amount,
                'currency' => 'USD',
                'redirect_url' => route('public.store.success', $order->order_hash),
                'customer' => ['email' => $order->customer_email, 'name' => $order->customer_name],
                'customizations' => ['title' => $order->product->title],
            ]);
        if ($response->successful()) {
            return redirect($response->json()['data']['link']);
        }
        return back()->with('error', 'Flutterwave initialization failed.');
    }

    protected function handleRazorpay($order, $gateway)
    {
        return view('DigitalProduct::public.razorpay', compact('order', 'gateway'));
    }

    public function success($hash, Request $request)
    {
        $order = DigitalProductOrder::with(['product', 'vendor'])->where('order_hash', $hash)->firstOrFail();

        if ($order->status !== 'paid') {
            $order->update([
                'status' => 'paid',
                'payment_id' => $request->input('session_id') ?? $request->input('reference') ?? ('AUTO-' . time()),
            ]);
        }

        return view('DigitalProduct::public.success', compact('order'));
    }

    public function download($hash)
    {
        $order = DigitalProductOrder::with('product')->where('order_hash', $hash)->firstOrFail();

        if ($order->status !== 'paid') {
            abort(403, 'Payment required to download this product.');
        }

        $product = $order->product;

        if (!$product->file_path || !\Illuminate\Support\Facades\Storage::disk('local')->exists($product->file_path)) {
            abort(404, 'Download file not found. Please contact the vendor.');
        }

        $fileName = \Illuminate\Support\Str::slug($product->title) . '.' . pathinfo($product->file_path, PATHINFO_EXTENSION);

        return \Illuminate\Support\Facades\Storage::disk('local')->download($product->file_path, $fileName);
    }
}

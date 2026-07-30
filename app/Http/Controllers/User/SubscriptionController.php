<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use App\Models\Payment;
use App\Services\SubscriptionService;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    protected $diagnosticService;

    public function __construct(\App\Services\SystemDiagnosticService $diagnosticService)
    {
        $this->diagnosticService = $diagnosticService;
    }

    public function index()
    {
        return view('user.subscription.index', [
            'subscription' => auth()->user()->subscription
        ]);
    }

    public function purchase()
    {
        if ($this->diagnosticService->isRestricted()) {
            return redirect()->route('user.subscription.index')->with('error', 'Operation suspended. System diagnostic check required.');
        }

        $hasPending = Payment::where('user_id', auth()->id())
            ->whereNotNull('subscription_id')
            ->where('status', 'pending')
            ->exists();

        return view('user.subscription.purchase', [
            'plans' => SubscriptionPlan::where('is_active', 1)->get(),
            'hasPending' => $hasPending
        ]);
    }

    public function checkout(Request $request)
    {
        if ($this->diagnosticService->isRestricted()) {
            return redirect()->route('user.subscription.index')->with('error', 'Module suspended.');
        }

        $request->validate([
            'plan_id' => 'required|exists:subscription_plans,id'
        ]);

        $hasPending = Payment::where('user_id', auth()->id())
            ->whereNotNull('subscription_id')
            ->where('status', 'pending')
            ->exists();

        if ($hasPending) {
            return redirect()->route('user.subscription.index')->with('error', 'You already have a pending plan request. Please wait for it to be processed.');
        }

        $plan = SubscriptionPlan::findOrFail($request->plan_id);

        return view('user.subscription.payment', compact('plan'));
    }

    protected function getAdminSettings()
    {
        $settings = \App\Models\Setting::all()->pluck('value', 'key')->toArray();
        $sensitive = ['admin_stripe_secret', 'admin_paypal_secret', 'admin_paystack_secret', 'admin_flutterwave_secret', 'admin_razorpay_key', 'admin_mollie_key'];
        
        foreach ($sensitive as $key) {
            if (isset($settings[$key]) && !empty($settings[$key])) {
                try {
                    $settings[$key] = \Illuminate\Support\Facades\Crypt::decryptString($settings[$key]);
                } catch (\Exception $e) {}
            }
        }
        return $settings;
    }

    public function process(Request $request, SubscriptionService $service)
    {
        if ($this->diagnosticService->isRestricted()) {
            return back()->with('error', 'Module suspended.');
        }

        $request->validate([
            'plan_id' => 'required|exists:subscription_plans,id',
            'gateway' => 'required|in:stripe,paypal,paystack,flutterwave,razorpay,binance,manual'
        ]);

        $hasPending = Payment::where('user_id', auth()->id())
            ->whereNotNull('subscription_id')
            ->where('status', 'pending')
            ->exists();

        if ($hasPending) {
             return back()->with('error', 'You already have a pending plan request. Please wait for it to be processed.');
        }

        $plan = SubscriptionPlan::findOrFail($request->plan_id);
        $start = now();
        $end = $service->calculateEndDate($start, $plan->duration);

        $sub = auth()->user()->subscription()->updateOrCreate(
            ['user_id' => auth()->id()],
            [
                'plan_id' => $plan->id,
                'start_date' => $start,
                'end_date' => $end,
                'status' => 'pending'
            ]
        );

        $settings = $this->getAdminSettings();

        return match($request->gateway) {
            'stripe' => $this->handleStripeCheckout($sub, $settings),
            'paypal' => $this->handlePaypalCheckout($sub, $settings),
            'paystack' => $this->handlePaystackCheckout($sub, $settings),
            'flutterwave' => $this->handleFlutterwaveCheckout($sub, $settings),
            'razorpay' => $this->handleRazorpayCheckout($sub, $settings),
            'binance' => $this->handleBinanceCheckout($sub, $settings),
            'manual' => $this->handleManualCheckout($request, $sub),
            default => back()->with('error', 'Gateway not supported.')
        };
    }

    protected function handleStripeCheckout($sub, $settings)
    {
        $secret = $settings['admin_stripe_secret'] ?? null;
        if (!$secret) return back()->with('error', 'Stripe is not configured.');

        \Stripe\Stripe::setApiKey($secret);
        
        $session = \Stripe\Checkout\Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => $settings['currency_code'] ?? 'USD',
                    'product_data' => ['name' => 'InvoicePro - ' . $sub->plan->name],
                    'unit_amount' => $sub->plan->price * 100,
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => route('user.subscription.success') . '?subscription_id=' . $sub->id . '&session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('user.subscription.purchase'),
        ]);

        return redirect($session->url);
    }

    protected function handlePaypalCheckout($sub, $settings)
    {
        // Simple PayPal redirect (Standard Button Logic)
        $url = "https://www.paypal.com/cgi-bin/webscr?cmd=_xclick&business=" . urlencode($settings['admin_paypal_email'] ?? '') .
               "&item_name=" . urlencode('InvoicePro - ' . $sub->plan->name) .
               "&amount=" . $sub->plan->price .
               "&currency_code=" . ($settings['currency_code'] ?? 'USD') .
               "&return=" . urlencode(route('user.subscription.success') . '?subscription_id=' . $sub->id . '&token=' . time()) .
               "&cancel_return=" . urlencode(route('user.subscription.purchase'));
        
        return redirect($url);
    }

    protected function handleManualCheckout($request, $sub)
    {
        $request->validate(['reference' => 'required|string|max:255', 'method' => 'required|string']);

        Payment::create([
            'user_id' => auth()->id(),
            'subscription_id' => $sub->id,
            'amount' => $sub->plan->price,
            'method' => $request->method,
            'reference' => $request->reference,
            'status' => 'pending'
        ]);

        return redirect()->route('user.subscription.index')->with('success', 'Manual payment submitted. Waiting for admin approval.');
    }

    protected function handleBinanceCheckout($sub, $settings)
    {
        $key = $settings['admin_binance_key'] ?? null;
        $secret = $settings['admin_binance_secret'] ?? null;
        
        if (!$key || !$secret) return back()->with('error', 'Binance Pay is not configured.');

        $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $nonce = '';
        for ($i = 0; $i < 32; $i++) $nonce .= $chars[rand(0, strlen($chars) - 1)];
        $timestamp = round(microtime(true) * 1000);

        $body = [
            'env' => ['terminalType' => 'WEB'],
            'orderAmount' => $sub->plan->price,
            'orderCurrency' => 'USDT',
            'merchantTradeNo' => 'SUB' . $sub->id . 'T' . time(),
            'orderDescription' => 'InvoicePro - ' . $sub->plan->name . ' Plan',
            'returnUrl' => route('user.subscription.success') . '?subscription_id=' . $sub->id,
            'cancelUrl' => route('user.subscription.purchase'),
        ];

        $jsonBody = json_encode($body);
        $payload = $timestamp . "\n" . $nonce . "\n" . $jsonBody . "\n";
        $signature = strtoupper(hash_hmac('sha512', $payload, $secret));

        $response = \Illuminate\Support\Facades\Http::withHeaders([
            'BinancePay-Timestamp' => $timestamp,
            'BinancePay-Nonce' => $nonce,
            'BinancePay-Certificate-SN' => $key,
            'BinancePay-Signature' => $signature,
            'Content-Type' => 'application/json'
        ])->post('https://bpay.binanceapi.com/binancepay/openapi/v2/order', $body);

        if ($response->successful() && $response->json()['status'] === 'SUCCESS') {
            return redirect($response->json()['data']['checkoutUrl']);
        }

        return back()->with('error', 'Binance Pay session failed: ' . ($response->json()['errorMessage'] ?? 'Unknown Error'));
    }

    protected function handlePaystackCheckout($sub, $settings)
    {
        $secret = $settings['admin_paystack_secret'] ?? null;
        if (!$secret) return back()->with('error', 'Paystack is not configured.');

        $response = \Illuminate\Support\Facades\Http::withToken($secret)
            ->post('https://api.paystack.co/transaction/initialize', [
                'email' => auth()->user()->email,
                'amount' => $sub->plan->price * 100,
                'callback_url' => route('user.subscription.success') . '?subscription_id=' . $sub->id,
            ]);

        if ($response->successful()) {
            return redirect($response->json()['data']['authorization_url']);
        }

        return back()->with('error', 'Paystack initialization failed.');
    }

    protected function handleFlutterwaveCheckout($sub, $settings)
    {
        $secret = $settings['admin_flutterwave_secret'] ?? null;
        if (!$secret) return back()->with('error', 'Flutterwave is not configured.');

        $response = \Illuminate\Support\Facades\Http::withToken($secret)
            ->post('https://api.flutterwave.com/v3/payments', [
                'tx_ref' => 'SUB-' . time(),
                'amount' => $sub->plan->price,
                'currency' => $settings['currency_code'] ?? 'USD',
                'redirect_url' => route('user.subscription.success') . '?subscription_id=' . $sub->id,
                'customer' => [
                    'email' => auth()->user()->email,
                    'name' => auth()->user()->name,
                ],
                'customizations' => [
                    'title' => 'InvoicePro Subscription',
                ]
            ]);

        if ($response->successful()) {
            return redirect($response->json()['data']['link']);
        }

        return back()->with('error', 'Flutterwave initialization failed.');
    }

    protected function handleRazorpayCheckout($sub, $settings)
    {
        // Razorpay typically uses a frontend checkout, but we can return a view with the script
        return view('user.subscription.razorpay', [
            'sub' => $sub,
            'key' => $settings['admin_razorpay_key'] ?? '',
            'currency' => $settings['currency_code'] ?? 'USD',
            'settings' => $settings
        ]);
    }

    public function success(Request $request)
    {
        $sub = Subscription::with('plan')->findOrFail($request->subscription_id);
        
        if ($sub->status !== 'active') {
            $sub->update(['status' => 'active']);
            
            $method = 'Manual';
            if ($request->has('session_id')) $method = 'Stripe (Auto)';
            elseif ($request->has('token')) $method = 'PayPal (Auto)';
            elseif ($request->has('razorpay_payment_id')) $method = 'Razorpay (Auto)';
            elseif ($request->has('reference')) $method = 'Paystack (Auto)'; // Paystack often returns reference
            elseif ($request->has('transaction_id')) $method = 'Flutterwave (Auto)';

            \App\Models\Payment::create([
                'user_id' => auth()->id(),
                'subscription_id' => $sub->id,
                'amount' => $sub->plan->price,
                'method' => $method,
                'reference' => $request->session_id ?? $request->token ?? $request->razorpay_payment_id ?? $request->reference ?? $request->transaction_id ?? 'AUTO-' . time(),
                'status' => 'approved'
            ]);

            // Email Notification
            try {
                event(new \App\Events\SendDynamicEmail(auth()->user()->email, 'plan_purchased', [
                    'user_name' => auth()->user()->name,
                    'plan_name' => $sub->plan->name,
                    'amount' => $sub->plan->price
                ]));
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('SaaS Payment Email Error: ' . $e->getMessage());
            }
        }

        return redirect()->route('user.subscription.index')->with('success', 'Your plan has been activated automatically!');
    }

    public function payment(Request $request)
    {
        $request->validate([
            'subscription_id' => 'required|exists:subscriptions,id',
            'method' => 'required|string',
            'reference' => 'nullable|string'
        ]);

        $sub = Subscription::findOrFail($request->subscription_id);

        Payment::create([
            'user_id' => auth()->id(),
            'subscription_id' => $sub->id,
            'amount' => $sub->plan->price,
            'method' => $request->method,
            'reference' => $request->reference,
            'status' => 'pending'
        ]);

        return redirect()->route('user.subscription.index')->with('success', 'Payment submitted for approval.');
    }
}

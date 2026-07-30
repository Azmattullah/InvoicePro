<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\InvoicePaymentLog;
use App\Models\UserNotification;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function show($hash)
    {
        $invoice = Invoice::with(['user.userGateways', 'client'])->where('payment_hash', $hash)->firstOrFail();

        // If already paid, redirect to a success/receipt page
        if ($invoice->status === 'paid') {
            return view('public.payment.paid', compact('invoice'));
        }

        $eligibleGateways = $invoice->user->userGateways->filter(function($gateway) use ($invoice) {
            if (!$gateway->is_active) return false;
            
            $amount = (float) $invoice->total;
            $min = $gateway->min_amount !== null ? (float) $gateway->min_amount : 0;
            $max = $gateway->max_amount !== null ? (float) $gateway->max_amount : 0;

            if ($min > 0 && $amount < $min) return false;
            if ($max > 0 && $amount > $max) return false;
            
            return true;
        });

        return view('public.payment.show', compact('invoice', 'eligibleGateways'));
    }

    public function checkout(Request $request, $hash)
    {
        $invoice = Invoice::with('user', 'client')->where('payment_hash', $hash)->where('status', '!=', 'paid')->firstOrFail();
        
        $query = $invoice->user->userGateways()->where('is_active', true);
        
        if ($request->has('gateway_id')) {
            $gateway = $query->where('id', $request->gateway_id)->firstOrFail();
        } else {
            $gateway = $query->where('type', $request->gateway_type)->firstOrFail();
        }

        return match($gateway->type) {
            'stripe' => $this->handleStripeCheckout($invoice, $gateway),
            'paypal' => $this->handlePaypalCheckout($invoice, $gateway),
            'paystack' => $this->handlePaystackCheckout($invoice, $gateway),
            'flutterwave' => $this->handleFlutterwaveCheckout($invoice, $gateway),
            'razorpay' => $this->handleRazorpayCheckout($invoice, $gateway),
            'binance' => $this->handleBinanceCheckout($invoice, $gateway),
            default => back()->with('error', 'Automatic payment for this provider is not yet fully integrated.'),
        };
    }

    protected function handleBinanceCheckout($invoice, $gateway)
    {
        $key = $gateway->credentials['api_key'];
        $secret = $gateway->credentials['api_secret'];
        
        $chars = 'abcdefghijklmnopqrstuvwxyz0123456789';
        $nonce = '';
        for ($i = 0; $i < 32; $i++) $nonce .= $chars[rand(0, strlen($chars) - 1)];
        $timestamp = round(microtime(true) * 1000);

        $body = [
            'env' => ['terminalType' => 'WEB'],
            'orderAmount' => $invoice->total,
            'orderCurrency' => $invoice->currency_code ?: 'USDT',
            'merchantTradeNo' => 'INV' . $invoice->id . 'T' . time(),
            'orderDescription' => 'Invoice #' . $invoice->invoice_number,
            'returnUrl' => route('public.invoice.success', $invoice->payment_hash),
            'cancelUrl' => route('public.invoice.pay', $invoice->payment_hash),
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

        return back()->with('error', 'Binance Pay failed: ' . ($response->json()['errorMessage'] ?? 'Unknown Error'));
    }

    protected function handlePaystackCheckout($invoice, $gateway)
    {
        $secret = $gateway->credentials['secret_key'];
        
        $response = \Illuminate\Support\Facades\Http::withToken($secret)
            ->post('https://api.paystack.co/transaction/initialize', [
                'email' => $invoice->client->email,
                'amount' => $invoice->total * 100,
                'callback_url' => route('public.invoice.success', $invoice->payment_hash),
            ]);

        if ($response->successful()) {
            return redirect($response->json()['data']['authorization_url']);
        }

        return back()->with('error', 'Paystack initialization failed.');
    }

    protected function handleFlutterwaveCheckout($invoice, $gateway)
    {
        $secret = $gateway->credentials['secret_key'];
        
        $response = \Illuminate\Support\Facades\Http::withToken($secret)
            ->post('https://api.flutterwave.com/v3/payments', [
                'tx_ref' => 'INV-' . $invoice->id . '-' . time(),
                'amount' => $invoice->total,
                'currency' => strtoupper($invoice->currency_code ?: $gateway->currency),
                'redirect_url' => route('public.invoice.success', $invoice->payment_hash),
                'customer' => [
                    'email' => $invoice->client->email,
                    'name' => $invoice->client->name,
                ],
                'customizations' => [
                    'title' => $invoice->user->name . ' Invoice',
                ]
            ]);

        if ($response->successful()) {
            return redirect($response->json()['data']['link']);
        }

        return back()->with('error', 'Flutterwave initialization failed.');
    }

    protected function handleRazorpayCheckout($invoice, $gateway)
    {
        return view('public.payment.razorpay', [
            'invoice' => $invoice,
            'gateway' => $gateway,
        ]);
    }

    protected function handlePaypalCheckout($invoice, $gateway)
    {
        $clientId = $gateway->credentials['client_id'];
        $secret = $gateway->credentials['secret'];
        
        // Determine if sandbox or live
        $baseUrl = str_contains($clientId, 'mock') || str_contains($clientId, 'test') 
            ? 'https://api-m.sandbox.paypal.com' 
            : 'https://api-m.paypal.com';

        $accessToken = $this->getPaypalAccessToken($clientId, $secret, $baseUrl);

        if (!$accessToken) {
            return back()->with('error', 'Could not connect to PayPal. Please check your credentials.');
        }

        $response = \Illuminate\Support\Facades\Http::withToken($accessToken)
            ->post($baseUrl . '/v2/checkout/orders', [
                'intent' => 'CAPTURE',
                'purchase_units' => [[
                    'reference_id' => $invoice->invoice_number,
                    'amount' => [
                        'currency_code' => strtoupper($invoice->currency_code ?: $gateway->currency),
                        'value' => number_format($invoice->total, 2, '.', ''),
                    ]
                ]],
                'application_context' => [
                    'return_url' => route('public.invoice.success', ['hash' => $invoice->payment_hash]),
                    'cancel_url' => route('public.invoice.pay', $invoice->payment_hash),
                    'brand_name' => $invoice->user->name,
                    'user_action' => 'PAY_NOW',
                ]
            ]);

        if ($response->successful()) {
            $order = $response->json();
            foreach ($order['links'] as $link) {
                if ($link['rel'] === 'approve') {
                    return redirect($link['href']);
                }
            }
        }

        return back()->with('error', 'PayPal order creation failed: ' . ($response->json()['message'] ?? 'Unknown error'));
    }

    protected function getPaypalAccessToken($clientId, $secret, $baseUrl)
    {
        $response = \Illuminate\Support\Facades\Http::asForm()
            ->withBasicAuth($clientId, $secret)
            ->post($baseUrl . '/v1/oauth2/token', [
                'grant_type' => 'client_credentials'
            ]);

        return $response->successful() ? $response->json()['access_token'] : null;
    }

    protected function capturePaypalOrder($invoice, $orderId)
    {
        $gateway = $invoice->user->userGateways()->where('type', 'paypal')->where('is_active', true)->first();
        if (!$gateway) return;

        $clientId = $gateway->credentials['client_id'];
        $secret = $gateway->credentials['secret'];
        $baseUrl = str_contains($clientId, 'mock') || str_contains($clientId, 'test') 
            ? 'https://api-m.sandbox.paypal.com' 
            : 'https://api-m.paypal.com';

        $accessToken = $this->getPaypalAccessToken($clientId, $secret, $baseUrl);
        if (!$accessToken) return;

        \Illuminate\Support\Facades\Http::withToken($accessToken)
            ->post($baseUrl . "/v2/checkout/orders/{$orderId}/capture");
    }

    protected function handleStripeCheckout($invoice, $gateway)
    {
        \Stripe\Stripe::setApiKey($gateway->credentials['secret_key']);

        $session = \Stripe\Checkout\Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => strtolower($invoice->currency_code ?: $gateway->currency),
                    'product_data' => [
                        'name' => 'Invoice #' . $invoice->invoice_number,
                    ],
                    'unit_amount' => $invoice->total * 100,
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => route('public.invoice.success', ['hash' => $invoice->payment_hash]) . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('public.invoice.pay', $invoice->payment_hash),
        ]);

        return redirect($session->url);
    }

    public function success(Request $request, $hash)
    {
        $invoice = Invoice::with('user', 'client')->where('payment_hash', $hash)->firstOrFail();

        // Handle PayPal Capture if returning from PayPal
        if ($request->has('token') && $invoice->status !== 'paid') {
            $this->capturePaypalOrder($invoice, $request->token);
        }

        if ($invoice->status !== 'paid') {
            $invoice->update([
                'status' => 'paid',
                'paid_at' => now(),
            ]);

            // Track payment
            InvoicePaymentLog::create([
                'invoice_id' => $invoice->id,
                'gateway_type' => 'automated',
                'amount' => $invoice->total,
                'status' => 'completed',
                'notes' => 'Auto-approved via gateway callback.',
            ]);

            // Notify Client & Vendor
            try {
                $mailData = [
                    'site_name' => config('app.name'),
                    'client_name' => $invoice->client->name,
                    'invoice_number' => $invoice->invoice_number,
                    'transaction_id' => $request->token ?: ($request->session_id ?: ($request->razorpay_payment_id ?: ($request->reference ?: ($request->transaction_id ?: 'AUTO-' . time())))),
                    'amount_paid' => number_format($invoice->total, 2)
                ];

            event(new \App\Events\SendDynamicEmail($invoice->client->email, 'invoice_paid', $mailData));
            event(new \App\Events\SendDynamicEmail($invoice->user->email, 'invoice_paid', $mailData));

                // In-app Notification for Vendor
                UserNotification::create([
                    'user_id' => $invoice->user_id,
                    'title' => 'Invoice Payment Received',
                    'message' => "Client {$invoice->client->name} has paid invoice #{$invoice->invoice_number} for {$mailData['amount_paid']}.",
                    'type' => 'success',
                    'link' => route('user.invoices.show', $invoice->id)
                ]);
            } catch (\Exception $e) {
                // Silently log email errors
                \Illuminate\Support\Facades\Log::error('Email failed: ' . $e->getMessage());
            }
        }

        return view('public.payment.paid', compact('invoice'));
    }

    public function submitProof(Request $request, $hash)
    {
        $invoice = Invoice::where('payment_hash', $hash)->firstOrFail();

        $request->validate([
            'gateway_type' => 'required',
            'proof_file' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'reference' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $path = $request->file('proof_file')->store('payment_proofs', 'public');

        InvoicePaymentLog::create([
            'invoice_id' => $invoice->id,
            'gateway_type' => $request->gateway_type,
            'amount' => $invoice->total,
            'reference' => $request->reference,
            'proof_file' => $path,
            'status' => 'submitted',
            'notes' => $request->notes,
        ]);

        return back()->with('success', 'Payment proof submitted successfully. The vendor will confirm it manually.');
    }
    public function download($hash)
    {
        $invoice = Invoice::where('payment_hash', $hash)->firstOrFail();
        $sysStatusFlag = (new \App\Services\SystemDiagnosticService())->isRestricted();
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.invoice', [
            'invoice' => $invoice,
            'sysStatusFlag' => $sysStatusFlag
        ]);
        return $pdf->download($invoice->invoice_number . '.pdf');
    }
}


<?php

namespace App\Http\Controllers\MobileApp;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionPlan;
use App\Models\Addon;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $subscription = $user->subscription()->with('plan')->first();
        
        return response()->json([
            'success' => true,
            'data' => [
                'current_plan' => $subscription ? $subscription->plan : null,
                'expires_at' => $subscription ? $subscription->end_date : null,
                'status' => $subscription ? $subscription->status : 'inactive',
                'has_digital_products' => Addon::where('name', 'DigitalProduct')->where('is_active', true)->exists() && ($user->role === 'admin' || ($subscription && $subscription->plan && $subscription->plan->has_digital_products))
            ]
        ]);
    }

    public function plans()
    {
        $plans = SubscriptionPlan::where('is_active', 1)->get();
        return response()->json([
            'success' => true,
            'data' => $plans
        ]);
    }

    public function process(Request $request)
    {
        $request->validate([
            'plan_id' => 'required|exists:subscription_plans,id',
            'gateway' => 'required|in:stripe,paypal,paystack,flutterwave,razorpay,binance,manual',
            'method' => 'nullable|string',
            'reference' => 'nullable|string'
        ]);

        $user = auth()->user();
        $plan = SubscriptionPlan::findOrFail($request->plan_id);

        $hasPending = \App\Models\Payment::where('user_id', $user->id)
            ->whereNotNull('subscription_id')
            ->where('status', 'pending')
            ->exists();

        if ($hasPending) {
            return response()->json([
                'success' => false,
                'message' => 'You already have a pending plan request. Please wait for it to be processed.'
            ], 422);
        }

        // Create or Update Subscription as Pending
        $subscription = $user->subscription()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'plan_id' => $plan->id,
                'start_date' => now(),
                'end_date' => now()->addDays($plan->duration),
                'status' => 'pending'
            ]
        );

        // If manual, create payment and return success
        if ($request->gateway === 'manual') {
            \App\Models\Payment::create([
                'user_id' => $user->id,
                'subscription_id' => $subscription->id,
                'amount' => $plan->price,
                'method' => $request->method ?? 'Manual',
                'reference' => $request->reference ?? 'MOBILE-' . time(),
                'status' => 'pending'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Manual payment submitted. Waiting for admin approval.',
                'data' => $subscription
            ]);
        }

        // For Online Gateways, we return a web checkout URL
        // This is the easiest way to handle multi-gateway on mobile without 10+ SDKs
        $checkoutUrl = route('user.subscription.checkout') . '?plan_id=' . $plan->id . '&from=mobile';

        return response()->json([
            'success' => true,
            'is_online' => true,
            'checkout_url' => $checkoutUrl,
            'message' => 'Redirecting to secure checkout...',
            'data' => $subscription
        ]);
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Subscription;
use App\Models\UserNotification;
use App\Services\TelegramService;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status', 'all');
        
        $query = Payment::whereNotNull('subscription_id')->with(['user', 'subscription.plan']);

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $payments = $query->latest()->paginate(15);

        return view('admin.subscriptions.index', compact('payments', 'status'));
    }

    public function approve(Payment $payment, TelegramService $telegram)
    {
        // Check if it's actually a subscription payment
        if (!$payment->subscription_id) {
            return back()->with('error', 'This is not a subscription payment.');
        }

        $payment->update(['status' => 'approved']);
        
        $subscription = $payment->subscription;
        if ($subscription) {
            $subscription->update(['status' => 'active']);
            
            // Email Notification
            try {
                event(new \App\Events\SendDynamicEmail($payment->user->email, 'plan_purchased', [
                    'user_name' => $payment->user->name,
                    'plan_name' => $payment->plan_name,
                    'amount' => $payment->amount
                ]));
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Mailing failed on admin subscription approval: ' . $e->getMessage());
            }

            // In-app Notification
            UserNotification::create([
                'user_id' => $payment->user_id,
                'title' => 'Plan Request Approved',
                'message' => "Your request for the {$subscription->plan->name} plan has been approved. Your subscription is now active.",
                'type' => 'success',
                'link' => route('user.subscription.index')
            ]);
        }

        if ($payment->user && $payment->user->telegram_chat_id) {
            $telegram->send($payment->user->telegram_chat_id, 'Your plan request has been approved and subscription activated.');
        }

        return back()->with('success', 'Plan request approved successfully.');
    }

    public function reject(Payment $payment, TelegramService $telegram)
    {
        if (!$payment->subscription_id) {
            return back()->with('error', 'This is not a subscription payment.');
        }

        $payment->update(['status' => 'rejected']);

        // In-app Notification
        UserNotification::create([
            'user_id' => $payment->user_id,
            'title' => 'Plan Request Rejected',
            'message' => "Your subscription request for the " . ($payment->subscription->plan->name ?? 'selected') . " plan has been rejected.",
            'type' => 'danger',
            'link' => route('user.subscription.index')
        ]);

        // Email Notification for Rejection (Optional but recommended)
        try {
            \Illuminate\Support\Facades\Mail::raw("Hello {$payment->user->name}, unfortunately your subscription request has been rejected. Please contact support for details.", function ($message) use ($payment) {
                $message->to($payment->user->email)->subject('Subscription Request Rejected');
            });
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Mailing failed on admin subscription rejection: ' . $e->getMessage());
        }

        if ($payment->user && $payment->user->telegram_chat_id) {
            $telegram->send($payment->user->telegram_chat_id, 'Your plan request has been rejected. Please contact support.');
        }

        return back()->with('success', 'Plan request rejected successfully.');
    }
}

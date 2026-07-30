<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Services\TelegramService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        return view('admin.payments.index', [
            'payments' => Payment::where('status', 'pending')->with('user')->latest()->get()
        ]);
    }

    public function approve(Payment $payment, TelegramService $telegram)
    {
        $payment->update(['status' => 'approved']);

        if ($payment->subscription_id) {
            $payment->subscription->update(['status' => 'active']);
            
            // Send Subscription Confirmation Email
            try {
                event(new \App\Events\SendDynamicEmail($payment->user->email, 'plan_purchased', [
                    'user_name' => $payment->user->name,
                    'plan_name' => $payment->plan_name,
                    'amount' => $payment->amount
                ]));
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Mailing failed on subscription approval: ' . $e->getMessage());
            }
        }

        if ($payment->user && $payment->user->telegram_chat_id) {
            $telegram->send($payment->user->telegram_chat_id, 'Your payment has been approved and subscription activated.');
        }

        return back()->with('success', 'Payment approved successfully');
    }

    public function reject(Payment $payment, TelegramService $telegram)
    {
        $payment->update(['status' => 'rejected']);

        if ($payment->user && $payment->user->telegram_chat_id) {
            $telegram->send($payment->user->telegram_chat_id, 'Your payment has been rejected. Please contact support.');
        }

        return back()->with('success', 'Payment rejected successfully');
    }
}

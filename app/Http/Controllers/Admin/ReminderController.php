<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InvoiceReminder;
use Illuminate\Http\Request;
use App\Mail\DynamicMailable;
use Illuminate\Support\Facades\Mail;

class ReminderController extends Controller
{
    public function index()
    {
        $reminders = InvoiceReminder::with(['invoice.client', 'invoice.user'])
            ->latest()
            ->paginate(15);
            
        return view('admin.reminders.index', compact('reminders'));
    }

    public function resend(InvoiceReminder $reminder)
    {
        $invoice = $reminder->invoice;
        
        $templateKey = match ($reminder->type) {
            'before_due' => 'invoice_reminder_before',
            'on_due' => 'invoice_reminder_on_due',
            'after_due' => 'invoice_reminder_after',
            default => 'invoice_reminder_before',
        };

        $data = [
            'site_name' => config('app.name'),
            'client_name' => $invoice->client->name,
            'vendor_name' => $invoice->user->name,
            'invoice_number' => $invoice->invoice_number,
            'invoice_amount' => $invoice->currency_symbol . number_format($invoice->total, 2),
            'payment_url' => route('public.invoice.pay', $invoice->payment_hash),
            'due_date' => \Carbon\Carbon::parse($invoice->due_date)->format('M d, Y'),
        ];

        Mail::to($invoice->client->email)->queue(new DynamicMailable($templateKey, $data));

        $reminder->update([
            'is_sent' => true,
            'sent_at' => now(),
        ]);

        return back()->with('success', 'Reminder resent successfully!');
    }
}

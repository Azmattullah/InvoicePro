<?php

namespace App\Console\Commands;

use App\Models\InvoiceReminder;
use App\Models\Setting;
use App\Mail\DynamicMailable;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class SendInvoiceReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'invoices:send-reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send scheduled invoice payment reminders to clients';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $reminders = InvoiceReminder::with(['invoice.client', 'invoice.user'])
            ->where('is_sent', false)
            ->where('scheduled_at', '<=', now())
            ->get();

        $this->info("Processing {$reminders->count()} pending reminders...");

        foreach ($reminders as $reminder) {
            /** @var \App\Models\InvoiceReminder $reminder */
            $invoice = $reminder->invoice;

            // Skip if already paid or reminded disabled
            if ($invoice->status === 'paid' || !$invoice->reminder_enabled) {
                $reminder->update(['is_sent' => true, 'sent_at' => now()]);
                continue;
            }

            try {
                $templateKey = $this->getTemplateKey($reminder->type);
                
                $data = [
                    'site_name' => config('app.name'),
                    'client_name' => $invoice->client->name,
                    'vendor_name' => $invoice->user->name,
                    'invoice_number' => $invoice->invoice_number,
                    'invoice_amount' => $invoice->currency_symbol . number_format($invoice->total, 2),
                    'payment_url' => route('public.invoice.pay', $invoice->payment_hash),
                    'due_date' => \Carbon\Carbon::parse($invoice->due_date)->format('M d, Y'),
                ];

                event(new \App\Events\SendDynamicEmail($invoice->client->email, $templateKey, $data));

                $reminder->update([
                    'is_sent' => true,
                    'sent_at' => now(),
                ]);

                $this->info("Sent {$reminder->type} reminder for Invoice #{$invoice->invoice_number}");
            } catch (\Exception $e) {
                Log::error("Failed to send reminder ID {$reminder->id}: " . $e->getMessage());
                $this->error("Failed to send reminder ID {$reminder->id}");
            }
        }

        $this->info('Done!');
    }

    protected function getTemplateKey(string $type): string
    {
        return match ($type) {
            'before_due' => 'invoice_reminder_before',
            'on_due' => 'invoice_reminder_on_due',
            'after_due' => 'invoice_reminder_after',
            default => 'invoice_reminder_before',
        };
    }
}

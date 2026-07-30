<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\InvoiceReminder;
use Carbon\Carbon;

class InvoiceReminderService
{
    /**
     * Generate reminder schedules for an invoice based on its due date and settings.
     */
    public function generateSchedules(Invoice $invoice)
    {
        // Delete existing un-sent reminders first
        $invoice->reminders()->where('is_sent', false)->delete();

        if (!$invoice->reminder_enabled || !is_array($invoice->reminder_settings)) {
            return;
        }

        foreach ($invoice->reminder_settings as $offset) {
            $offset = (int) $offset;
            $scheduledAt = Carbon::parse($invoice->due_date)->addDays($offset)->startOfDay()->addHours(9); // Default to 9 AM

            // Don't schedule reminders for the past
            if ($scheduledAt->isPast()) {
                continue;
            }

            $type = $this->getReminderType($offset);

            InvoiceReminder::create([
                'invoice_id' => $invoice->id,
                'days_offset' => $offset,
                'type' => $type,
                'scheduled_at' => $scheduledAt,
                'is_sent' => false,
            ]);
        }
    }

    protected function getReminderType(int $offset): string
    {
        if ($offset < 0) {
            return 'before_due';
        } elseif ($offset === 0) {
            return 'on_due';
        } else {
            return 'after_due';
        }
    }
}

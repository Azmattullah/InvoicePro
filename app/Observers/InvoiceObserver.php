<?php

namespace App\Observers;

use App\Models\Invoice;
use Illuminate\Support\Facades\DB;

class InvoiceObserver
{
    /**
     * Handle the Invoice "deleting" event.
     *
     * @param  \App\Models\Invoice  $invoice
     * @return void
     */
    public function deleting(Invoice $invoice)
    {
        // Wrap everything in a transaction to ensure data integrity
        DB::transaction(function () use ($invoice) {
            // 1. Restore stock if the invoice WAS NOT already rejected
            // (If it was rejected, markAsRejected already restored the stock)
            if ($invoice->status !== 'rejected') {
                foreach ($invoice->items as $item) {
                    if ($item->product_id) {
                        $item->product->increment('new_stock', $item->quantity);
                    }
                }
            }

            // 2. Automatically delete all associated items
            $invoice->items()->delete();
            
            // 3. Delete any associated logs and reminders
            $invoice->paymentLogs()->delete();
            $invoice->reminders()->delete();
        });
    }
}

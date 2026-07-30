<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\RecurringInvoice;
use App\Models\Invoice;
use App\Services\InvoiceService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\DynamicMailable;

class GenerateRecurringInvoices extends Command
{
    protected $signature = 'invoices:generate-recurring';
    protected $description = 'Generate regular invoices from recurring templates';

    public function handle(InvoiceService $invoiceService)
    {
        $today = Carbon::today();
        $dueRecurringInvoices = RecurringInvoice::where('status', 'active')
            ->where('next_generation_date', '<=', $today)
            ->with(['items', 'user', 'client'])
            ->get();

        if ($dueRecurringInvoices->isEmpty()) {
            $this->info('No due recurring invoices found.');
            return;
        }

        /** @var \App\Models\RecurringInvoice $recurring */
        foreach ($dueRecurringInvoices as $recurring) {
            // Stock Pre-check (Consolidated)
            $hasStock = true;
            $productQuantities = [];
            foreach ($recurring->items as $item) {
                if ($item->product_id) {
                    $productQuantities[$item->product_id] = ($productQuantities[$item->product_id] ?? 0) + $item->quantity;
                }
            }

            foreach ($productQuantities as $productId => $totalQuantity) {
                $product = \App\Models\Product::find($productId);
                if ($product->new_stock < $totalQuantity) {
                    Log::warning("Skipping recurring invoice generation for template #{$recurring->id} due to low stock of '{$product->name}' (Available: {$product->new_stock}, Needed: {$totalQuantity})");
                    $hasStock = false;
                    break;
                }
            }

            if (!$hasStock) {
                continue;
            }

            DB::transaction(function () use ($recurring, $invoiceService) {
                // 1. Create standard invoice
                $invoice = Invoice::create([
                    'user_id' => $recurring->user_id,
                    'client_id' => $recurring->client_id,
                    'recurring_invoice_id' => $recurring->id,
                    'invoice_number' => $invoiceService->generateInvoiceNumber(),
                    'invoice_date' => now(),
                    'due_date' => now()->addDays(7),
                    'subtotal' => $recurring->subtotal,
                    'tax' => $recurring->tax,
                    'tax_rate' => $recurring->tax_rate,
                    'promo_code' => $recurring->promo_code,
                    'discount_amount' => $recurring->discount_amount,
                    'total' => $recurring->total,
                    'currency_code' => $recurring->currency_code,
                    'currency_symbol' => $recurring->currency_symbol,
                    'notes' => $recurring->notes,
                    'status' => 'pending'
                ]);

                // 2. Create invoice items
                foreach ($recurring->items as $item) {
                    $invoice->items()->create([
                        'product_id' => $item->product_id,
                        'item_name' => $item->item_name,
                        'quantity' => $item->quantity,
                        'unit_price' => $item->unit_price,
                        'total_price' => $item->total_price
                    ]);

                    if ($item->product_id) {
                        $item->product->decrement('new_stock', $item->quantity);
                    }
                }

                // 3. Update recurring record
                $recurring->occurrences += 1;
                $recurring->last_generated_at = now();
                
                if ($recurring->stop_after && $recurring->occurrences >= $recurring->stop_after) {
                    $recurring->status = 'completed';
                }

                $recurring->next_generation_date = $this->calculateNextDate($recurring->next_generation_date, $recurring->frequency);
                $recurring->save();

                // 4. Send email
                try {
                    event(new \App\Events\SendDynamicEmail($invoice->client->email, 'invoice_created', [
                        'site_name' => config('app.name'),
                        'client_name' => $invoice->client->name,
                        'vendor_name' => $recurring->user->name,
                        'invoice_number' => $invoice->invoice_number,
                        'invoice_amount' => number_format($invoice->total, 2),
                        'payment_url' => route('public.invoice.pay', $invoice->payment_hash),
                        'due_date' => \Carbon\Carbon::parse($invoice->due_date)->format('M d, Y')
                    ]));
                    $this->info("Generated and sent invoice {$invoice->invoice_number} for client {$recurring->client->name}");
                } catch (\Exception $e) {
                    Log::error("Failed to email recurring invoice {$invoice->id}: " . $e->getMessage());
                }
            });
        }
    }

    private function calculateNextDate($currentDate, $frequency)
    {
        $date = Carbon::parse($currentDate);
        switch ($frequency) {
            case 'daily': return $date->addDay();
            case 'weekly': return $date->addWeek();
            case 'bi-weekly': return $date->addWeeks(2);
            case 'monthly': return $date->addMonth();
            case 'quarterly': return $date->addMonths(3);
            case 'semi-annually': return $date->addMonths(6);
            case 'yearly': return $date->addYear();
            default: return $date->addMonth();
        }
    }
}

<?php

namespace App\Http\Controllers\MobileApp;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Services\InvoiceService;
use App\Services\InvoiceReminderService;
use App\Services\SystemDiagnosticService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class InvoiceController extends Controller
{
    protected $diagnosticService;
    protected $reminderService;
    protected $invoiceService;

    public function __construct(
        SystemDiagnosticService $diagnosticService,
        InvoiceReminderService $reminderService,
        InvoiceService $invoiceService
    ) {
        $this->diagnosticService = $diagnosticService;
        $this->reminderService = $reminderService;
        $this->invoiceService = $invoiceService;
    }

    public function index()
    {
        $invoices = auth()->user()->invoices()->with('client')->latest()->get();
        return response()->json(['success' => true, 'data' => $invoices]);
    }

    public function store(Request $request)
    {
        if ($this->diagnosticService->isRestricted()) {
            return response()->json(['success' => false, 'message' => 'Module suspended.'], 403);
        }

        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'nullable|exists:products,id',
            'items.*.name' => 'required|string',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'tax_rate' => 'nullable|numeric|min:0|max:100',
            'discount_amount' => 'nullable|numeric|min:0',
            'due_date' => 'required|date',
            'currency_code' => 'nullable|string|max:10',
            'currency_symbol' => 'nullable|string|max:10',
            'promo_code' => 'nullable|string|max:50',
            'reminder_enabled' => 'nullable|boolean',
            'reminder_settings' => 'nullable|array',
        ]);


        // Stock Validation
        foreach ($request->items as $item) {
            if (!empty($item['product_id'])) {
                $product = \App\Models\Product::find($item['product_id']);
                if ($product->new_stock < $item['quantity']) {
                    return response()->json(['success' => false, 'message' => "Insufficient stock for {$product->name}"], 422);
                }
            }
        }

        $totals = $this->invoiceService->calculateTotals(
            $request->items, 
            (float) $request->input('tax_rate', 0), 
            (float) $request->input('discount_amount', 0)
        );
        
        $number = $this->invoiceService->generateInvoiceNumber();

        return DB::transaction(function() use ($request, $totals, $number) {
            $invoice = auth()->user()->invoices()->create([
                'client_id' => $request->client_id,
                'invoice_number' => $number,
                'invoice_date' => now(),
                'due_date' => $request->due_date,
                'subtotal' => $totals['subtotal'],
                'tax' => $totals['tax'],
                'tax_rate' => $request->input('tax_rate', 0),
                'discount_amount' => $request->input('discount_amount', 0),
                'total' => $totals['total'],
                'currency_code' => $request->input('currency_code', 'USD'),
                'currency_symbol' => $request->input('currency_symbol', '$'),
                'promo_code' => $request->input('promo_code'),
                'reminder_enabled' => $request->boolean('reminder_enabled', true),
                'reminder_settings' => $request->input('reminder_settings', [-3, 0, 7]),
                'status' => 'pending',
            ]);


            $this->reminderService->generateSchedules($invoice);

            foreach ($request->items as $item) {
                $invoice->items()->create([
                    'product_id' => $item['product_id'] ?? null,
                    'item_name' => $item['name'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'total_price' => $item['quantity'] * $item['unit_price']
                ]);

                if (!empty($item['product_id'])) {
                    $product = \App\Models\Product::find($item['product_id']);
                    $product->decrement('new_stock', $item['quantity']);
                }
            }

            try {
                event(new \App\Events\SendDynamicEmail($invoice->client->email, 'invoice_created', [
                    'site_name' => config('app.name'),
                    'client_name' => $invoice->client->name,
                    'vendor_name' => auth()->user()->name,
                    'invoice_number' => $invoice->invoice_number,
                    'invoice_amount' => number_format($invoice->total, 2),
                    'payment_url' => route('public.invoice.pay', $invoice->payment_hash),
                    'due_date' => \Carbon\Carbon::parse($invoice->due_date)->format('M d, Y')
                ]));
            } catch (\Exception $e) {
                Log::error('Mobile Invoice Email Failed: ' . $e->getMessage());
            }

            return response()->json(['success' => true, 'data' => $invoice], 201);
        });
    }

    public function update(Request $request, $id)

    {
        if ($this->diagnosticService->isRestricted()) {
            return response()->json(['success' => false, 'message' => 'Module suspended.'], 403);
        }

        $invoice = auth()->user()->invoices()->findOrFail($id);

        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'nullable|exists:products,id',
            'items.*.name' => 'required|string',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'tax_rate' => 'nullable|numeric|min:0|max:100',
            'discount_amount' => 'nullable|numeric|min:0',
            'due_date' => 'required|date',
            'currency_code' => 'nullable|string|max:10',
            'currency_symbol' => 'nullable|string|max:10',
            'promo_code' => 'nullable|string|max:50',
            'reminder_enabled' => 'nullable|boolean',
            'reminder_settings' => 'nullable|array',
        ]);

        $totals = $this->invoiceService->calculateTotals(
            $request->items, 
            (float) $request->input('tax_rate', 0), 
            (float) $request->input('discount_amount', 0)
        );

        return DB::transaction(function() use ($request, $invoice, $totals) {
            // Restore stock for old items
            foreach ($invoice->items as $oldItem) {
                if ($oldItem->product_id) {
                    $oldItem->product->increment('new_stock', $oldItem->quantity);
                }
            }

            // Update Invoice
            $invoice->update([
                'client_id' => $request->client_id,
                'due_date' => $request->due_date,
                'subtotal' => $totals['subtotal'],
                'tax' => $totals['tax'],
                'tax_rate' => $request->input('tax_rate', 0),
                'discount_amount' => $request->input('discount_amount', 0),
                'total' => $totals['total'],
                'currency_code' => $request->input('currency_code', 'USD'),
                'currency_symbol' => $request->input('currency_symbol', '$'),
                'promo_code' => $request->input('promo_code'),
                'reminder_enabled' => $request->boolean('reminder_enabled', true),
                'reminder_settings' => $request->input('reminder_settings', [-3, 0, 7]),
            ]);

            // Sync Reminders
            $this->reminderService->generateSchedules($invoice);

            // Sync Items
            $invoice->items()->delete();
            foreach ($request->items as $item) {
                $invoice->items()->create([
                    'product_id' => $item['product_id'] ?? null,
                    'item_name' => $item['name'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'total_price' => $item['quantity'] * $item['unit_price']
                ]);

                if (!empty($item['product_id'])) {
                    $product = \App\Models\Product::find($item['product_id']);
                    $product->decrement('new_stock', $item['quantity']);
                }
            }

            return response()->json(['success' => true, 'data' => $invoice]);
        });
    }


    public function show($id)
    {
        $invoice = auth()->user()->invoices()->with(['client', 'items.product'])->findOrFail($id);
        return response()->json(['success' => true, 'data' => $invoice]);
    }

    public function updateStatus(Request $request, $id)
    {
        $invoice = auth()->user()->invoices()->findOrFail($id);
        $request->validate(['status' => 'required|in:paid,rejected,cancelled']);

        if ($request->status === 'paid') {
            $invoice->update(['status' => 'paid', 'paid_at' => now()]);
        } elseif ($request->status === 'rejected') {
            DB::transaction(function() use ($invoice) {
                foreach ($invoice->items as $item) {
                    if ($item->product_id) {
                        $item->product->increment('new_stock', $item->quantity);
                    }
                }
                $invoice->update(['status' => 'rejected']);
            });
        } else {
            $invoice->update(['status' => $request->status]);
        }

        return response()->json(['success' => true, 'data' => $invoice]);
    }

    public function destroy($id)
    {
        $invoice = auth()->user()->invoices()->findOrFail($id);
        $invoice->delete();
        return response()->json(['success' => true, 'message' => 'Invoice deleted successfully']);
    }
}

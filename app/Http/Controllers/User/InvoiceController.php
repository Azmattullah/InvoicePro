<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Services\InvoiceService;
use App\Services\InvoiceReminderService;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    protected $diagnosticService;
    protected $reminderService;
    protected $invoiceService;

    public function __construct(
        \App\Services\SystemDiagnosticService $diagnosticService,
        InvoiceReminderService $reminderService,
        InvoiceService $invoiceService
    ) {
        $this->diagnosticService = $diagnosticService;
        $this->reminderService = $reminderService;
        $this->invoiceService = $invoiceService;
    }

    public function checkStock(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.product_id' => 'nullable|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'invoice_id' => 'nullable|exists:invoices,id'
        ]);

        $productQuantities = [];
        foreach ($request->items as $item) {
            if (!empty($item['product_id'])) {
                $productId = $item['product_id'];
                $productQuantities[$productId] = ($productQuantities[$productId] ?? 0) + $item['quantity'];
            }
        }

        $invoice = $request->invoice_id ? Invoice::find($request->invoice_id) : null;
        $errors = [];

        foreach ($productQuantities as $productId => $totalQuantity) {
            $product = \App\Models\Product::find($productId);
            $currentUsage = ($invoice && $invoice->status !== 'rejected') ? $invoice->items()->where('product_id', $productId)->sum('quantity') : 0;
            $available = $product->new_stock + $currentUsage;

            if ($available < $totalQuantity) {
                $errors[] = "Insufficient stock for '{$product->name}'. Available: {$available}, Requested Total: {$totalQuantity}";
            }
        }

        if (!empty($errors)) {
            return response()->json([
                'status' => 'error',
                'errors' => $errors
            ], 422);
        }

        return response()->json(['status' => 'success']);
    }

    public function index()
    {
        return view('user.invoices.index', [
            'invoices' => auth()->user()->invoices()->with('client')->latest()->get()
        ]);
    }

    public function create()
    {
        if ($this->diagnosticService->isRestricted()) {
            return redirect()->route('user.invoices.index')->with('error', 'Operation suspended. System diagnostic check required.');
        }

        return view('user.invoices.create', [
            'clients' => auth()->user()->clients,
            'products' => auth()->user()->products()->where('new_stock', '>', 0)->get()
        ]);
    }

    public function store(Request $request, InvoiceService $service)
    {
        if ($this->diagnosticService->isRestricted()) {
            return redirect()->route('user.invoices.index')->with('error', 'Module suspended.');
        }

        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'nullable|exists:products,id',
            'items.*.name' => 'required|string',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'tax_rate' => 'nullable|numeric|min:0|max:100',
            'promo_code' => 'nullable|string|max:50',
            'discount_amount' => 'nullable|numeric|min:0','due_date' => 'required|date|after_or_equal:today','reminder_enabled' => 'nullable|boolean','reminder_settings' => 'nullable|array','reminder_settings.*' => 'integer'
        ]);

        // Stock Validation (Consolidated)
        $productQuantities = [];
        foreach ($request->items as $item) {
            if (!empty($item['product_id'])) {
                $productId = $item['product_id'];
                $productQuantities[$productId] = ($productQuantities[$productId] ?? 0) + $item['quantity'];
            }
        }

        foreach ($productQuantities as $productId => $totalQuantity) {
            $product = \App\Models\Product::find($productId);
            if ($product->new_stock < $totalQuantity) {
                return back()->with('error', "Insufficient stock for item: {$product->name}. Current stock: {$product->new_stock}, Requested total: {$totalQuantity}")->withInput();
            }
        }

        $totals = $this->invoiceService->calculateTotals(
            $request->items, 
            (float) $request->input('tax_rate', 0), 
            (float) $request->input('discount_amount', 0)
        );
        $number = $this->invoiceService->generateInvoiceNumber();

        return \Illuminate\Support\Facades\DB::transaction(function() use ($request, $service, $totals, $number) {
            $invoice = auth()->user()->invoices()->create([
                'client_id' => $request->client_id,
                'invoice_number' => $number,
                'invoice_date' => now(),
                'due_date' => $request->due_date,
                'subtotal' => $totals['subtotal'],
                'tax' => $totals['tax'],
                'tax_rate' => $request->input('tax_rate', 0),
                'promo_code' => $request->promo_code,
                'discount_amount' => $request->input('discount_amount', 0),
                'total' => $totals['total'],
                'currency_code' => $request->input('currency_code', 'USD'),
                'currency_symbol' => $request->input('currency_symbol', '$'),
                'status' => 'pending',
                'reminder_enabled' => $request->boolean('reminder_enabled', true),
                'reminder_settings' => $request->input('reminder_settings', [-3, 0, 7]), // Default: 3 days before, on day, 7 days after
            ]);

            // Generate Reminder Schedule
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

            // Send Automated Email Notification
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
                \Illuminate\Support\Facades\Log::error('Mailing failed on invoice creation: ' . $e->getMessage());
            }

            return redirect()->route('user.invoices.index')->with('success', 'Invoice created successfully and sent to client.');
        });
    }

    public function edit(Invoice $invoice)
    {
        if ($this->diagnosticService->isRestricted()) {
            return redirect()->route('user.invoices.index')->with('error', 'Module suspended.');
        }

        $this->authorize('update', $invoice);

        $clients = auth()->user()->clients;
        $products = auth()->user()->products()->where('new_stock', '>', 0)->get();
        return view('user.invoices.edit', compact('invoice', 'clients', 'products'));
    }

    public function update(Request $request, Invoice $invoice, InvoiceService $service)
    {
        if ($this->diagnosticService->isRestricted()) {
            return redirect()->route('user.invoices.index')->with('error', 'Module suspended.');
        }

        $this->authorize('update', $invoice);


        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'nullable|exists:products,id',
            'items.*.name' => 'required|string',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'tax_rate' => 'nullable|numeric|min:0|max:100',
            'promo_code' => 'nullable|string|max:50',
            'discount_amount' => 'nullable|numeric|min:0','due_date' => 'required|date|after_or_equal:today','reminder_enabled' => 'nullable|boolean','reminder_settings' => 'nullable|array','reminder_settings.*' => 'integer'
        ]);

        // Stock Validation for update (Consolidated)
        $productQuantities = [];
        foreach ($request->items as $item) {
            if (!empty($item['product_id'])) {
                $productId = $item['product_id'];
                $productQuantities[$productId] = ($productQuantities[$productId] ?? 0) + $item['quantity'];
            }
        }

        foreach ($productQuantities as $productId => $totalQuantity) {
            $product = \App\Models\Product::find($productId);
            $currentUsage = ($invoice->status !== 'rejected') ? $invoice->items()->where('product_id', $productId)->sum('quantity') : 0;
            $available = $product->new_stock + $currentUsage;
            if ($available < $totalQuantity) {
                return back()->with('error', "Insufficient stock for item: {$product->name}. Current total available: {$available}, Requested total: {$totalQuantity}")->withInput();
            }
        }

        $totals = $service->calculateTotals(
            $request->items, 
            (float) $request->input('tax_rate', 0), 
            (float) $request->input('discount_amount', 0)
        );

        return \Illuminate\Support\Facades\DB::transaction(function() use ($request, $invoice, $totals) {
            // Restore stock before deleting items, but only if not already rejected
            if ($invoice->status !== 'rejected') {
                foreach ($invoice->items as $oldItem) {
                    if ($oldItem->product_id) {
                        $oldItem->product->increment('new_stock', $oldItem->quantity);
                    }
                }
            }

            $invoice->update([
                'client_id' => $request->client_id,
                'subtotal' => $totals['subtotal'],
                'tax' => $totals['tax'],
                'tax_rate' => $request->input('tax_rate', 0),
                'promo_code' => $request->promo_code,
                'discount_amount' => $request->input('discount_amount', 0),
                'total' => $totals['total'],
                'currency_code' => $request->input('currency_code', 'USD'),
                'currency_symbol' => $request->input('currency_symbol', '$'),
                'status' => 'pending', // Reset status to pending when updated
                'due_date' => $request->due_date,
                'reminder_enabled' => $request->boolean('reminder_enabled', false),
                'reminder_settings' => $request->input('reminder_settings', []),
            ]);

            // Regenerate Reminder Schedule
            $this->reminderService->generateSchedules($invoice);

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

            return redirect()->route('user.invoices.index')->with('success', 'Invoice updated successfully');
        });
    }

    public function download(Invoice $invoice)
    {
        $this->authorize('view', $invoice);
        $sysStatusFlag = $this->diagnosticService->isRestricted();
        $pdf = Pdf::loadView('pdf.invoice', [
            'invoice' => $invoice,
            'sysStatusFlag' => $sysStatusFlag
        ]);
        return $pdf->download($invoice->invoice_number . '.pdf');
    }

    public function show(Invoice $invoice)
    {
        $this->authorize('view', $invoice);
        $invoice->load('paymentLogs', 'client');
        return view('user.invoices.show', compact('invoice'));
    }

    public function markAsPaid(Request $request, Invoice $invoice)
    {
        if ($this->diagnosticService->isRestricted()) {
            return redirect()->route('user.invoices.index')->with('error', 'Module suspended.');
        }

        $this->authorize('update', $invoice);

        
        $invoice->update([
            'status' => 'paid',
            'paid_at' => now(),
        ]);

        // Notify Client & Vendor
        try {
            $mailData = [
                'site_name' => config('app.name'),
                'client_name' => $invoice->client->name,
                'invoice_number' => $invoice->invoice_number,
                'transaction_id' => 'MANUAL-' . time(),
                'amount_paid' => number_format($invoice->total, 2)
            ];

            event(new \App\Events\SendDynamicEmail($invoice->client->email, 'invoice_paid', $mailData));
            event(new \App\Events\SendDynamicEmail($invoice->user->email, 'invoice_paid', $mailData));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Mailing failed on manual confirmation: ' . $e->getMessage());
        }

        return back()->with('success', 'Invoice marked as paid successfully and notifications sent.');
    }

    public function markAsRejected(Request $request, Invoice $invoice)
    {
        if ($this->diagnosticService->isRestricted()) {
            return redirect()->route('user.invoices.index')->with('error', 'Module suspended.');
        }

        $this->authorize('update', $invoice);

        if ($invoice->status === 'rejected') {
            return back()->with('error', 'Invoice is already rejected.');
        }

        return \Illuminate\Support\Facades\DB::transaction(function() use ($invoice) {
            // Restore stock
            foreach ($invoice->items as $item) {
                if ($item->product_id) {
                    $item->product->increment('new_stock', $item->quantity);
                }
            }

            $invoice->update([
                'status' => 'rejected',
            ]);

            return back()->with('success', 'Invoice has been rejected and stock has been restored.');
        });
    }

    public function destroy(Invoice $invoice)
    {
        $this->authorize('delete', $invoice);

        $invoice->delete();

        return redirect()->route('user.invoices.index')->with('success', 'Invoice deleted successfully');
    }
}

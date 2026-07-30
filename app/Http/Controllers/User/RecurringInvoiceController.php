<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\RecurringInvoice;
use App\Services\InvoiceService;
use App\Services\SystemDiagnosticService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class RecurringInvoiceController extends Controller
{
    protected $diagnosticService;

    public function __construct(SystemDiagnosticService $diagnosticService)
    {
        $this->diagnosticService = $diagnosticService;
    }

    public function index()
    {
        return view('user.recurring_invoices.index', [
            'recurringInvoices' => auth()->user()->recurringInvoices()->with('client')->latest()->get()
        ]);
    }

    public function create()
    {
        if ($this->diagnosticService->isRestricted()) {
            return redirect()->route('user.recurring-invoices.index')->with('error', 'Module suspended.');
        }

        return view('user.recurring_invoices.create', [
            'clients' => auth()->user()->clients,
            'products' => auth()->user()->products()->where('new_stock', '>', 0)->get()
        ]);
    }

    public function store(Request $request, InvoiceService $service)
    {
        if ($this->diagnosticService->isRestricted()) {
            return redirect()->route('user.recurring-invoices.index')->with('error', 'Module suspended.');
        }

        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'frequency' => 'required|in:daily,weekly,bi-weekly,monthly,quarterly,semi-annually,yearly',
            'start_date' => 'required|date|after_or_equal:today',
            'stop_after' => 'nullable|integer|min:1',
            'items' => 'required|array|min:1',
            'items.*.name' => 'required|string',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'tax_rate' => 'nullable|numeric|min:0|max:100',
            'discount_amount' => 'nullable|numeric|min:0'
        ]);

        $totals = $service->calculateTotals(
            $request->items, 
            (float) $request->input('tax_rate', 0), 
            (float) $request->input('discount_amount', 0)
        );

        $recurring = auth()->user()->recurringInvoices()->create([
            'client_id' => $request->client_id,
            'frequency' => $request->frequency,
            'start_date' => $request->start_date,
            'next_generation_date' => $request->start_date,
            'stop_after' => $request->stop_after,
            'subtotal' => $totals['subtotal'],
            'tax' => $totals['tax'],
            'tax_rate' => $request->input('tax_rate', 0),
            'discount_amount' => $request->input('discount_amount', 0),
            'total' => $totals['total'],
            'currency_code' => $request->input('currency_code', 'USD'),
            'currency_symbol' => $request->input('currency_symbol', '$'),
            'notes' => $request->notes,
            'status' => 'active'
        ]);

        foreach ($request->items as $item) {
            $recurring->items()->create([
                'item_name' => $item['name'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'total_price' => $item['quantity'] * $item['unit_price']
            ]);
        }

        return redirect()->route('user.recurring-invoices.index')->with('success', 'Recurring invoice template created.');
    }

    public function show(RecurringInvoice $recurringInvoice)
    {
        $this->authorize('view', $recurringInvoice);
        $recurringInvoice->load('client', 'items', 'generatedInvoices');
        return view('user.recurring_invoices.show', compact('recurringInvoice'));
    }

    public function edit(RecurringInvoice $recurringInvoice)
    {
        $this->authorize('update', $recurringInvoice);
        $clients = auth()->user()->clients;
        $products = auth()->user()->products()->where('new_stock', '>', 0)->get();
        return view('user.recurring_invoices.edit', compact('recurringInvoice', 'clients', 'products'));
    }

    public function update(Request $request, RecurringInvoice $recurringInvoice, InvoiceService $service)
    {
        $this->authorize('update', $recurringInvoice);

        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'frequency' => 'required|in:daily,weekly,bi-weekly,monthly,quarterly,semi-annually,yearly',
            'status' => 'required|in:active,paused',
            'items' => 'required|array|min:1',
            'items.*.name' => 'required|string',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        $totals = $service->calculateTotals(
            $request->items, 
            (float) $request->input('tax_rate', 0), 
            (float) $request->input('discount_amount', 0)
        );

        $recurringInvoice->update([
            'client_id' => $request->client_id,
            'frequency' => $request->frequency,
            'status' => $request->status,
            'subtotal' => $totals['subtotal'],
            'tax' => $totals['tax'],
            'tax_rate' => $request->input('tax_rate', 0),
            'discount_amount' => $request->input('discount_amount', 0),
            'total' => $totals['total'],
            'notes' => $request->notes,
        ]);

        $recurringInvoice->items()->delete();
        foreach ($request->items as $item) {
            $recurringInvoice->items()->create([
                'item_name' => $item['name'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'total_price' => $item['quantity'] * $item['unit_price']
            ]);
        }

        return redirect()->route('user.recurring-invoices.index')->with('success', 'Template updated.');
    }

    public function toggle(RecurringInvoice $recurringInvoice)
    {
        $this->authorize('update', $recurringInvoice);
        $recurringInvoice->status = $recurringInvoice->status == 'active' ? 'paused' : 'active';
        $recurringInvoice->save();
        return back()->with('success', 'Status updated.');
    }

    public function destroy(RecurringInvoice $recurringInvoice)
    {
        $this->authorize('delete', $recurringInvoice);
        $recurringInvoice->delete();
        return redirect()->route('user.recurring-invoices.index')->with('success', 'Template deleted.');
    }
}

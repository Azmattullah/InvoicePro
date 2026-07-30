<?php

namespace App\Http\Controllers\MobileApp;

use App\Http\Controllers\Controller;
use App\Models\RecurringInvoice;
use App\Services\InvoiceService;
use App\Services\SystemDiagnosticService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RecurringInvoiceController extends Controller
{
    protected $diagnosticService;
    protected $invoiceService;

    public function __construct(SystemDiagnosticService $diagnosticService, InvoiceService $invoiceService)
    {
        $this->diagnosticService = $diagnosticService;
        $this->invoiceService = $invoiceService;
    }

    public function index()
    {
        $recurring = auth()->user()->recurringInvoices()->with('client')->latest()->get();
        return response()->json(['success' => true, 'data' => $recurring]);
    }

    public function store(Request $request)
    {
        if ($this->diagnosticService->isRestricted()) {
            return response()->json(['success' => false, 'message' => 'Module suspended.'], 403);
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

        $totals = $this->invoiceService->calculateTotals(
            $request->items, 
            (float) $request->input('tax_rate', 0), 
            (float) $request->input('discount_amount', 0)
        );

        return DB::transaction(function() use ($request, $totals) {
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

            return response()->json(['success' => true, 'data' => $recurring], 201);
        });
    }

    public function show($id)
    {
        $recurring = auth()->user()->recurringInvoices()->with(['client', 'items'])->findOrFail($id);
        return response()->json(['success' => true, 'data' => $recurring]);
    }

    public function toggle($id)
    {
        $recurring = auth()->user()->recurringInvoices()->findOrFail($id);
        $recurring->status = $recurring->status == 'active' ? 'paused' : 'active';
        $recurring->save();
        
        return response()->json(['success' => true, 'data' => $recurring]);
    }

    public function destroy($id)
    {
        $recurring = auth()->user()->recurringInvoices()->findOrFail($id);
        $recurring->delete();
        return response()->json(['success' => true, 'message' => 'Recurring template deleted']);
    }
}

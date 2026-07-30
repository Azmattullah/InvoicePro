<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Client;
use App\Traits\WebhookTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class InvoiceApiController extends Controller
{
    use WebhookTrait;

    public function index()
    {
        $invoices = auth()->user()->invoices()->with('client')->latest()->get();
        return response()->json([
            'success' => true,
            'data' => $invoices
        ]);
    }

    public function show($id)
    {
        $invoice = auth()->user()->invoices()->with(['client', 'items', 'paymentLogs'])->find($id);

        if (!$invoice) {
            return response()->json(['success' => false, 'message' => 'Invoice not found'], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $invoice
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'client_id' => 'required|exists:clients,id',
            'invoice_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:invoice_date',
            'tax_rate' => 'nullable|numeric|min:0|max:100',
            'discount_amount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.name' => 'required|string',
            'items.*.quantity' => 'required|numeric|min:0.1',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        // Verify client belongs to user
        $client = auth()->user()->clients()->find($request->client_id);
        if (!$client) {
            return response()->json(['success' => false, 'message' => 'Invalid client selected'], 403);
        }

        $subtotal = 0;
        foreach ($request->items as $item) {
            $subtotal += ($item['quantity'] * $item['unit_price']);
        }

        $taxRate = $request->tax_rate ?? 0;
        $taxAmount = ($subtotal * $taxRate) / 100;
        $discountAmount = $request->discount_amount ?? 0;
        $total = ($subtotal + $taxAmount) - $discountAmount;

        $invoice = auth()->user()->invoices()->create([
            'client_id' => $request->client_id,
            'invoice_number' => 'INV-' . strtoupper(Str::random(10)),
            'invoice_date' => $request->invoice_date,
            'due_date' => $request->due_date,
            'subtotal' => $subtotal,
            'tax' => $taxAmount,
            'tax_rate' => $taxRate,
            'total' => max(0, $total),
            'discount_amount' => $discountAmount,
            'notes' => $request->notes,
            'status' => 'pending',
            'currency_code' => 'USD',
            'currency_symbol' => '$',
        ]);

        foreach ($request->items as $item) {
            $invoice->items()->create([
                'item_name' => $item['name'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'total_price' => $item['quantity'] * $item['unit_price'],
            ]);
        }

        $invoice = $invoice->load('items');
        $this->notifyWebhook('invoice.created', $invoice);

        return response()->json([
            'success' => true,
            'message' => 'Invoice created successfully',
            'data' => $invoice
        ], 201);
    }

    public function updateStatus(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:pending,paid,overdue,canceled',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $invoice = auth()->user()->invoices()->find($id);

        if (!$invoice) {
            return response()->json(['success' => false, 'message' => 'Invoice not found'], 404);
        }

        $invoice->update(['status' => $request->status]);
        
        if ($request->status === 'paid') {
            $invoice->update(['paid_at' => now()]);
        }

        $this->notifyWebhook('invoice.updated', $invoice);

        return response()->json([
            'success' => true,
            'message' => 'Invoice status updated',
            'data' => $invoice
        ]);
    }
    public function destroy($id)
    {
        $invoice = auth()->user()->invoices()->findOrFail($id);
        $invoice->delete();

        return response()->json([
            'success' => true,
            'message' => 'Invoice deleted successfully'
        ]);
    }
}

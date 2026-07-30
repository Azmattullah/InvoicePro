<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\InvoicePaymentLog;
use App\Traits\WebhookTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PaymentApiController extends Controller
{
    use WebhookTrait;

    public function index()
    {
        $payments = auth()->user()->invoices()
            ->with(['paymentLogs' => function($query) {
                $query->latest();
            }])
            ->get()
            ->pluck('paymentLogs')
            ->flatten()
            ->sortByDesc('created_at')
            ->values();

        return response()->json([
            'success' => true,
            'data' => $payments
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'invoice_id' => 'required|exists:invoices,id',
            'amount' => 'required|numeric|min:0.01',
            'gateway_type' => 'required|string|max:100',
            'reference' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $invoice = auth()->user()->invoices()->find($request->invoice_id);

        if (!$invoice) {
            return response()->json(['success' => false, 'message' => 'Invoice not found or unauthorized'], 404);
        }

        $payment = $invoice->paymentLogs()->create([
            'gateway_type' => $request->gateway_type,
            'amount' => $request->amount,
            'reference' => $request->reference,
            'status' => 'completed', // Default for API recorded payments
            'notes' => $request->notes,
        ]);

        // Automatically mark invoice as paid if amount matches or exceeds total
        $totalPaid = $invoice->paymentLogs()->where('status', 'completed')->sum('amount');
        if ($totalPaid >= $invoice->total) {
            $invoice->update(['status' => 'paid']);
            $this->notifyWebhook('invoice.updated', $invoice->fresh());
        }

        $this->notifyWebhook('payment.received', $payment->load('invoice'));

        return response()->json([
            'success' => true,
            'message' => 'Payment recorded successfully',
            'data' => $payment
        ], 201);
    }
}

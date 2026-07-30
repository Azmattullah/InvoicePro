@extends('admin.layout')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.invoices.index') }}" class="text-decoration-none small fw-bold text-secondary">
        <i class="fas fa-arrow-left me-1"></i> Back to Invoices
    </a>
    <h4 class="fw-bold mt-2">Invoice Audit: #{{ $invoice->invoice_number }}</h4>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold mb-0">Payment Activity Logs</h5>
                    <span class="badge {{ $invoice->status === 'paid' ? 'bg-success' : 'bg-warning' }} px-3 py-2 rounded-pill">
                        {{ ucfirst($invoice->status) }}
                    </span>
                </div>

                <div class="list-group list-group-flush">
                    @forelse($invoice->paymentLogs as $log)
                        <div class="list-group-item px-0 py-3 border-light">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-bold text-dark">{{ ucfirst($log->gateway_type) }} Payment Attempt</div>
                                    <div class="small text-muted">{{ format_date($log->created_at) }}</div>
                                    @if($log->reference)
                                        <div class="small text-primary mt-1">Ref: {{ $log->reference }}</div>
                                    @endif
                                </div>
                                <div class="text-end">
                                    <div class="badge bg-light text-dark mb-2 border">{{ strtoupper($log->status) }}</div>
                                    @if($log->proof_file)
                                        <div class="mt-1">
                                            <a href="{{ asset('storage/' . $log->proof_file) }}" target="_blank" class="btn btn-sm btn-outline-info rounded-pill">
                                                <i class="fas fa-eye me-1"></i> View Proof
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-5">
                            <i class="fas fa-history text-light mb-3" style="font-size: 3rem;"></i>
                            <p class="text-muted">No payment activity logs found for this invoice.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4">
                <h6 class="fw-bold text-secondary text-uppercase small mb-4 tracking-wider">Invoice Details</h6>
                <div class="mb-3 border-bottom pb-2">
                    <div class="small text-muted mb-0 uppercase tracking-widest" style="font-size: 9px;">Subtotal</div>
                    <div class="fw-bold text-dark">{{ format_amount($invoice->subtotal) }}</div>
                </div>
                @if($invoice->tax_rate > 0)
                <div class="mb-3 border-bottom pb-2">
                    <div class="small text-muted mb-0 uppercase tracking-widest" style="font-size: 9px;">Tax ({{ $invoice->tax_rate }}%)</div>
                    <div class="fw-bold text-dark">{{ format_amount($invoice->tax) }}</div>
                </div>
                @endif
                @if($invoice->discount_amount > 0)
                <div class="mb-3 border-bottom pb-2">
                    <div class="small text-muted mb-1 uppercase tracking-widest" style="font-size: 9px;">Discount @if($invoice->promo_code)({{ $invoice->promo_code }})@endif</div>
                    <div class="fw-bold text-danger">-{{ format_amount($invoice->discount_amount) }}</div>
                </div>
                @endif
                <div class="mb-3">
                    <div class="small text-muted mb-1">Total Amount</div>
                    <div class="h4 fw-black text-primary">{{ format_amount($invoice->total) }}</div>
                </div>
                <div class="mb-3">
                    <div class="small text-muted mb-1">Vendor (User)</div>
                    <div class="fw-bold text-dark">{{ $invoice->user->name }}</div>
                    <div class="small text-muted">{{ $invoice->user->email }}</div>
                </div>
                <div class="mb-0">
                    <div class="small text-muted mb-1">Client</div>
                    <div class="fw-bold text-dark">{{ $invoice->client->name }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

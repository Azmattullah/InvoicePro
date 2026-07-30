@extends('user.layout')

@section('content')
<div class="max-w-5xl mx-auto space-y-8">
    <!-- Breadcrumbs -->
    <nav class="flex" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3 capitalize">
            <li class="inline-flex items-center">
                <a href="{{ route('user.invoices.index') }}" class="text-sm font-bold text-slate-400 hover:text-primary-600 transition-colors">Invoices</a>
            </li>
            <li>
                <div class="flex items-center">
                    <svg class="w-3 h-3 text-slate-300 mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/></svg>
                    <span class="ml-1 text-sm font-black text-slate-900 md:ml-2">#{{ $invoice->invoice_number }}</span>
                </div>
            </li>
        </ol>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-8">
            <!-- Invoice Header Card -->
            <div class="bg-white rounded-[2.5rem] border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-8 md:p-12">
                    <div class="flex flex-col md:flex-row justify-between gap-6 mb-12">
                        <div>
                            <h1 class="text-4xl font-black text-slate-900 tracking-tight">Invoice</h1>
                            <p class="text-slate-400 font-bold uppercase tracking-widest text-xs mt-1">#{{ $invoice->invoice_number }}</p>
                        </div>
                        <div class="text-left md:text-right">
                            @if($invoice->status === 'paid')
                                <span class="inline-flex items-center px-6 py-2 rounded-full bg-emerald-50 text-emerald-700 text-xs font-black uppercase tracking-widest border border-emerald-100 shadow-sm">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500 mr-2 animate-pulse"></span>
                                    Confirmed Paid
                                </span>
                            @elseif($invoice->status === 'rejected')
                                <span class="inline-flex items-center px-6 py-2 rounded-full bg-rose-50 text-rose-700 text-xs font-black uppercase tracking-widest border border-rose-100 shadow-sm">
                                    <span class="w-2 h-2 rounded-full bg-rose-500 mr-2"></span>
                                    Rejected
                                </span>
                            @else
                                <span class="inline-flex items-center px-6 py-2 rounded-full bg-amber-50 text-amber-700 text-xs font-black uppercase tracking-widest border border-amber-100 shadow-sm">
                                    <span class="w-2 h-2 rounded-full bg-amber-500 mr-2"></span>
                                    Pending Payment
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-12">
                        <div>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3">Billed To</p>
                            <p class="font-black text-slate-900 text-lg">{{ $invoice->client->name }}</p>
                            <p class="text-sm text-slate-500 font-medium leading-relaxed">{{ $invoice->client->email }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3">Due Date</p>
                            <p class="font-black text-slate-900 text-lg">{{ $invoice->due_date->format('M d, Y') }}</p>
                            <p class="text-sm {{ $invoice->due_date->isPast() && $invoice->status !== 'paid' ? 'text-red-500' : 'text-slate-500' }} font-bold">
                                {{ $invoice->due_date->isPast() && $invoice->status !== 'paid' ? 'Overdue by ' . $invoice->due_date->diffInDays() . ' days' : 'Created ' . $invoice->invoice_date->format('M d, Y') }}
                            </p>
                        </div>
                    </div>

                    <div class="mt-12 pt-12 border-t border-slate-50 space-y-4">
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-slate-400 font-bold uppercase tracking-widest">{{ __('Subtotal') }}</span>
                            <span class="text-slate-900 font-black">{{ $invoice->currency_symbol ?? '$' }}{{ number_format($invoice->subtotal, 2) }}</span>
                        </div>
                        @if($invoice->tax_rate > 0)
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-slate-400 font-bold uppercase tracking-widest">{{ __('Tax') }} ({{ $invoice->tax_rate }}%)</span>
                            <span class="text-slate-900 font-black">{{ $invoice->currency_symbol ?? '$' }}{{ number_format($invoice->tax, 2) }}</span>
                        </div>
                        @endif
                        @if($invoice->discount_amount > 0)
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-slate-400 font-bold uppercase tracking-widest">{{ __('Discount') }} @if($invoice->promo_code)({{ $invoice->promo_code }})@endif</span>
                            <span class="text-rose-600 font-black">-{{ $invoice->currency_symbol ?? '$' }}{{ number_format($invoice->discount_amount, 2) }}</span>
                        </div>
                        @endif
                        <div class="flex items-center justify-between pt-4 border-t border-slate-50">
                            <span class="text-slate-500 font-bold text-lg">{{ __('Total Amount Due') }}</span>
                            <span class="text-4xl font-black text-slate-900 tracking-tighter">{{ $invoice->currency_symbol ?? '$' }}{{ number_format($invoice->total, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Logs / Attempts -->
            <div class="space-y-4">
                <h3 class="text-xl font-black text-slate-900 px-4 flex items-center">
                    <svg class="w-5 h-5 mr-3 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Payment Activity
                </h3>
                
                <div class="space-y-3">
                    @forelse($invoice->paymentLogs as $log)
                        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4 group hover:border-primary-200 transition-colors">
                            <div class="flex items-center">
                                <div class="w-12 h-12 rounded-2xl bg-slate-50 flex items-center justify-center mr-4 group-hover:bg-primary-50 transition-colors text-slate-400 group-hover:text-primary-600">
                                    <i class="fas fa-file-invoice text-lg"></i>
                                </div>
                                <div>
                                    <div class="flex items-center gap-2">
                                        <p class="text-sm font-black text-slate-900 capitalize">{{ $log->gateway_type }} Payment Attempt</p>
                                        <span class="px-2 py-0.5 rounded-md bg-blue-50 text-[10px] font-black text-blue-600 uppercase tracking-widest border border-blue-100">{{ $log->status }}</span>
                                    </div>
                                    <p class="text-xs text-slate-500 font-bold mt-1 tracking-tight">{{ $log->created_at->format('M d, Y \a\t h:i A') }} @if($log->reference) • Ref: {{ $log->reference }} @endif</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                @if($log->proof_file)
                                    <a href="{{ asset('storage/' . $log->proof_file) }}" target="_blank" class="px-4 py-2 bg-slate-50 hover:bg-slate-100 text-slate-900 text-xs font-black uppercase tracking-widest rounded-xl border border-slate-200 transition-all flex items-center">
                                        <svg class="w-3 h-3 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                                        View Proof
                                    </a>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="p-12 text-center bg-slate-100/50 rounded-[2rem] border-2 border-dashed border-slate-200">
                            <svg class="w-12 h-12 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <p class="text-slate-500 font-bold text-sm tracking-tight">No payment activity recorded yet.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Sidebar / Actions -->
        <div class="space-y-6">
            @if($invoice->payment_hash)
                <!-- Sharing Card -->
                <div class="bg-primary-600 p-8 rounded-[2.5rem] shadow-xl shadow-primary-900/20 text-white space-y-6">
                    <div>
                        <h3 class="text-lg font-black tracking-tight mb-1">Invoice Payment Link</h3>
                        <p class="text-primary-100 text-xs font-medium leading-relaxed">Share this unique link with your client to collect payment securely.</p>
                    </div>
                    <div class="bg-primary-700/50 p-4 rounded-2xl border border-primary-500/50">
                        <p class="text-[10px] font-black uppercase tracking-widest opacity-60 mb-2 leading-none">Public Secure URL</p>
                        <p class="text-xs font-bold break-all mb-4">{{ route('public.invoice.pay', $invoice->payment_hash) }}</p>
                        <button onclick="copyToClipboard('{{ route('public.invoice.pay', $invoice->payment_hash) }}')" class="w-full py-3 bg-white text-primary-700 text-[10px] font-black uppercase tracking-[0.2em] rounded-xl hover:bg-slate-50 transition-all shadow-md active:scale-95 leading-none">
                            Copy Link
                        </button>
                    </div>
                </div>
            @endif

            <!-- Management Actions -->
            <div class="bg-white p-8 rounded-[2.5rem] border border-slate-200 shadow-sm space-y-4">
                <h3 class="text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-4">Management</h3>
                
                @if($invoice->status !== 'paid' && $invoice->status !== 'rejected')
                    <div class="flex flex-col gap-3">
                        <form action="{{ route('user.invoices.mark-as-paid', $invoice) }}" method="POST" onsubmit="return confirm('Ensure you have received the payment before confirming.')">
                            @csrf
                            <button type="submit" class="w-full py-4 bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-black uppercase tracking-widest rounded-2xl shadow-lg shadow-emerald-900/10 transition-all transform active:scale-95 flex items-center justify-center leading-none">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                Confirm Paid
                            </button>
                        </form>

                        <form action="{{ route('user.invoices.mark-as-rejected', $invoice) }}" method="POST" onsubmit="return confirm('Rejecting this invoice will restore item stocks. Are you sure?')">
                            @csrf
                            <button type="submit" class="w-full py-4 bg-rose-600 hover:bg-rose-500 text-white text-xs font-black uppercase tracking-widest rounded-2xl shadow-lg shadow-rose-900/10 transition-all transform active:scale-95 flex items-center justify-center leading-none">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                Reject Invoice
                            </button>
                        </form>
                    </div>
                @endif
                
                <a href="{{ route('user.invoices.download', $invoice) }}" class="w-full py-4 bg-slate-900 hover:bg-slate-800 text-white text-xs font-black uppercase tracking-widest rounded-2xl shadow-lg transition-all flex items-center justify-center leading-none">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    Download PDF
                </a>

                <a href="{{ route('user.invoices.edit', $invoice) }}" class="w-full py-4 bg-slate-50 hover:bg-slate-100 text-slate-800 text-xs font-black uppercase tracking-widest rounded-2xl border border-slate-200 transition-all flex items-center justify-center leading-none">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                    Edit Invoice
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    function copyToClipboard(text) {
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(text).then(() => {
                alert("{{ __('Payment link copied to clipboard!') }}");
            }).catch(err => {
                console.error('Failed to copy: ', err);
                fallbackCopyTextToClipboard(text);
            });
        } else {
            fallbackCopyTextToClipboard(text);
        }
    }

    function fallbackCopyTextToClipboard(text) {
        const textArea = document.createElement("textarea");
        textArea.value = text;
        textArea.style.position = "fixed";
        textArea.style.left = "-9999px";
        textArea.style.top = "0";
        document.body.appendChild(textArea);
        textArea.focus();
        textArea.select();

        try {
            const successful = document.execCommand('copy');
            if (successful) {
                alert("{{ __('Payment link copied to clipboard!') }}");
            } else {
                alert("{{ __('Unable to copy link. Please copy it manually.') }}");
            }
        } catch (err) {
            console.error('Fallback: Oops, unable to copy', err);
            alert("{{ __('Unable to copy link. Please copy it manually.') }}");
        }

        document.body.removeChild(textArea);
    }
</script>
@endsection

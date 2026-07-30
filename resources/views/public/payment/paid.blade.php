@extends('public.layout')

@section('title', __('Payment Successful'))

@section('content')
<div class="max-w-xl mx-auto py-20 px-4 text-center">
    <div class="w-24 h-24 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mx-auto mb-8 shadow-xl shadow-emerald-500/20">
        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
    </div>
    
    <h1 class="text-4xl font-black text-slate-900 tracking-tight mb-4">{{ __('Payment Successful!') }}</h1>
    <p class="text-slate-500 font-bold mb-12">{{ __('Thank you for your payment. Invoice #:number has been successfully paid and updated.', ['number' => $invoice->invoice_number]) }}</p>
    
    <div class="bg-white rounded-[2.5rem] border border-slate-200 shadow-sm overflow-hidden mb-12">
        <div class="p-8 border-b border-slate-50">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">{{ __('Receipt for') }}</p>
            <p class="text-lg font-black text-slate-900">{{ $invoice->client->name }}</p>
        </div>
        <div class="p-8 flex justify-between items-center bg-slate-50/50">
            <div class="text-left">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">{{ __('Amount Paid') }}</p>
                <p class="text-3xl font-black text-slate-900 tracking-tighter">{{ $invoice->currency_symbol ?? '$' }}{{ number_format($invoice->total, 2) }}</p>
            </div>
            <div class="text-right">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">{{ __('Date') }}</p>
                <p class="text-sm font-bold text-slate-900">{{ now()->format('M d, Y') }}</p>
            </div>
        </div>
    </div>

    <div class="space-y-4">
        <button onclick="window.print()" class="w-full py-4 bg-slate-900 hover:bg-slate-800 text-white text-xs font-black uppercase tracking-widest rounded-2xl shadow-lg transition-all flex items-center justify-center leading-none">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 00-2 2h2m2 4h10a2 2 0 002-2v-3a2 2 0 01-2-2H7a2 2 0 01-2 2v3a2 2 0 002 2zm3-11V4a1 1 0 011-1h4a1 1 0 011 1v3M9 7h6"></path></svg>
            {{ __('Print Receipt') }}
        </button>
        <a href="/" class="w-full py-4 bg-white border border-slate-200 hover:bg-slate-50 text-slate-900 text-xs font-black uppercase tracking-widest rounded-2xl transition-all flex items-center justify-center leading-none">
            {{ __('Return to Homepage') }}
        </a>
        <p class="text-xs text-slate-400 font-medium italic">{{ __('A confirmation email has been sent to your inbox.') }}</p>
    </div>
</div>
@endsection

@extends('client.layout')

@section('title', __('Order Details'))

@section('content')
<div class="max-w-2xl space-y-6">
    <div>
        <a href="{{ route('client.orders.index') }}" class="inline-flex items-center text-xs font-black text-slate-400 uppercase tracking-widest hover:text-primary-600 transition-colors group">
            <svg class="w-3 h-3 mr-2 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 19l-7-7 7-7"></path></svg>
            {{ __('Back to Orders') }}
        </a>
    </div>

    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-8 space-y-8">
        <div class="flex items-start gap-6">
            <div class="w-20 h-20 rounded-2xl overflow-hidden bg-slate-100 dark:bg-slate-800 flex-shrink-0">
                @if($order->product->preview_image)
                    <img src="{{ asset('storage/' . $order->product->preview_image) }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center text-slate-300"><i class="fas fa-box text-2xl"></i></div>
                @endif
            </div>
            <div class="flex-1">
                <h1 class="text-xl font-black text-slate-900 dark:text-white">{{ $order->product->title }}</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">{{ $order->product->short_desc }}</p>
                <div class="mt-3 flex items-center gap-3">
                    @if($order->status === 'paid')
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider bg-emerald-50 dark:bg-emerald-900/20 text-emerald-600 dark:text-emerald-400"><i class="fas fa-check mr-1"></i> {{ __('Paid') }}</span>
                    @else
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider bg-amber-50 dark:bg-amber-900/20 text-amber-600 dark:text-amber-400"><i class="fas fa-clock mr-1"></i> {{ __('Pending Payment') }}</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4 pt-6 border-t border-slate-100 dark:border-slate-800">
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('Order ID') }}</p>
                <p class="font-black text-slate-900 dark:text-white mt-1 font-mono text-sm">#{{ strtoupper(substr($order->order_hash, 0, 8)) }}</p>
            </div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('Amount') }}</p>
                <p class="font-black text-slate-900 dark:text-white mt-1 text-xl">${{ number_format($order->amount, 2) }}</p>
            </div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('Date') }}</p>
                <p class="font-bold text-slate-700 dark:text-slate-300 mt-1 text-sm">{{ $order->created_at->format('M d, Y H:i') }}</p>
            </div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('Vendor') }}</p>
                <p class="font-bold text-slate-700 dark:text-slate-300 mt-1 text-sm">{{ $order->vendor->name }}</p>
            </div>
        </div>

        @if($order->status !== 'paid')
        <div class="pt-4">
            <a href="{{ route('public.store.payment', $order->order_hash) }}"
               class="inline-flex items-center justify-center w-full py-4 bg-primary-600 hover:bg-primary-700 text-white font-black uppercase tracking-[0.2em] text-xs rounded-2xl transition-all shadow-xl shadow-primary-600/20 active:scale-[0.98] gap-2">
                <i class="fas fa-credit-card"></i>
                {{ __('Pay Now') }}
            </a>
        </div>
        @endif
    </div>
</div>
@endsection

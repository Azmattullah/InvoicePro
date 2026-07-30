@extends('public.layout')

@section('title', __('Purchase Successful'))

@section('content')
<div class="min-h-full flex flex-col items-center py-20 px-4">
    <div class="max-w-2xl w-full text-center space-y-8">
        <div class="inline-flex items-center justify-center w-24 h-24 bg-emerald-50 dark:bg-emerald-900/20 rounded-[2rem] text-emerald-600 dark:text-emerald-400 mb-8 border border-emerald-100 dark:border-emerald-800">
            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
        </div>
        
        <h1 class="text-4xl font-black text-slate-900 dark:text-white tracking-tight uppercase">{{ __('Payment Successful!') }}</h1>
        <p class="text-lg font-medium text-slate-500 dark:text-slate-400">{{ __('Thank you for your purchase. Your digital product is ready for download.') }}</p>

        <div class="bg-white dark:bg-slate-800 p-10 rounded-[3rem] border border-slate-200 dark:border-slate-700 shadow-2xl space-y-8">
            <div class="flex items-center gap-6 text-left">
                <div class="w-20 h-20 rounded-2xl overflow-hidden bg-slate-50 dark:bg-slate-900 border border-slate-100 dark:border-slate-700">
                    @if($order->product->preview_image)
                        <img src="{{ asset('storage/' . $order->product->preview_image) }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-slate-300">
                            <i class="fas fa-box text-2xl"></i>
                        </div>
                    @endif
                </div>
                <div>
                    <h3 class="text-xl font-black text-slate-900 dark:text-white leading-tight">{{ $order->product->title }}</h3>
                    <p class="text-sm font-bold text-slate-400 uppercase tracking-widest mt-1">{{ __('Order ID:') }} #{{ strtoupper(substr($order->order_hash, 0, 8)) }}</p>
                </div>
            </div>

            <div class="pt-8 border-t border-slate-50 dark:border-slate-700">
                @if($order->product->file_path)
                    <a href="{{ route('public.store.download', $order->order_hash) }}" class="inline-flex items-center justify-center w-full py-6 bg-primary-600 hover:bg-primary-700 text-white font-black uppercase tracking-[0.2em] rounded-[2rem] transition-all shadow-xl shadow-primary-600/20 active:scale-95 gap-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                        {{ __('Download Product') }}
                    </a>
                @else
                    <div class="p-6 bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-[2rem] text-center">
                        <p class="text-sm font-bold text-amber-700 dark:text-amber-400">{{ __('Your purchase was successful! The vendor will provide the download link shortly.') }}</p>
                    </div>
                @endif
                <p class="mt-4 text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em]">{{ __('A copy of this was also sent to your email.') }}</p>
            </div>
        </div>

        <div class="pt-8">
            <a href="{{ route('public.store.index', $order->user_id) }}" class="text-sm font-black text-primary-600 dark:text-primary-400 uppercase tracking-widest hover:underline">
                {{ __('Continue Shopping at') }} {{ $order->vendor->name }}
            </a>
        </div>
    </div>
</div>
@endsection

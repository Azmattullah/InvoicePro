@extends('public.layout')

@section('title', $product->title)

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-start">
        <!-- Product Image -->
        <div class="relative">
            <div class="aspect-square rounded-[3rem] overflow-hidden bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-2xl">
                @if($product->preview_image)
                    <img src="{{ asset('storage/' . $product->preview_image) }}" class="w-full h-full object-cover" alt="{{ $product->title }}">
                @else
                    <div class="w-full h-full flex items-center justify-center text-slate-200 dark:text-slate-700">
                        <i class="fas fa-box text-[8rem]"></i>
                    </div>
                @endif
            </div>
            <div class="absolute -bottom-8 -right-8 w-32 h-32 bg-primary-600/10 rounded-full blur-3xl -z-10"></div>
            <div class="absolute -top-8 -left-8 w-32 h-32 bg-blue-600/10 rounded-full blur-3xl -z-10"></div>
        </div>

        <!-- Product Details -->
        <div class="space-y-10">
            <div>
                <a href="{{ route('public.store.index', $vendor->id) }}" class="inline-flex items-center gap-2 text-[10px] font-black text-slate-400 uppercase tracking-widest hover:text-primary-600 transition-colors mb-6 group">
                    <svg class="w-3 h-3 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 19l-7-7 7-7"></path></svg>
                    {{ __('Back to Store') }}
                </a>
                <h1 class="text-4xl lg:text-5xl font-black text-slate-900 dark:text-white tracking-tight leading-tight">{{ $product->title }}</h1>
                <p class="mt-4 text-xl font-medium text-slate-500 dark:text-slate-400">{{ $product->short_description }}</p>
            </div>

            <div class="flex items-end gap-3">
                <span class="text-5xl font-black text-slate-900 dark:text-white leading-none">${{ number_format($product->price - $product->discount_amount, 2) }}</span>
                @if($product->discount_amount > 0)
                    <span class="text-xl font-bold text-slate-400 line-through mb-1">${{ number_format($product->price, 2) }}</span>
                @endif
            </div>

            <div class="prose prose-slate dark:prose-invert max-w-none">
                <p class="text-slate-600 dark:text-slate-400 leading-relaxed text-lg">
                    {!! nl2br(e($product->description)) !!}
                </p>
            </div>

            <div class="pt-10 border-t border-slate-100 dark:border-slate-800">
                <h3 class="text-xs font-black text-slate-900 dark:text-white uppercase tracking-widest mb-6">{{ __('Purchase Now') }}</h3>
                <form action="{{ route('public.store.checkout', ['user_id' => $vendor->id, 'slug' => $product->slug]) }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <input type="text" name="customer_name" placeholder="{{ __('Your Name') }}" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl p-4 text-sm font-bold focus:ring-primary-500" required>
                        <input type="email" name="customer_email" placeholder="{{ __('Email Address') }}" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl p-4 text-sm font-bold focus:ring-primary-500" required>
                    </div>
                    <button type="submit" class="w-full py-6 bg-slate-900 dark:bg-white text-white dark:text-slate-900 font-black uppercase tracking-[0.2em] rounded-[2rem] hover:bg-slate-800 dark:hover:bg-slate-100 transition-all shadow-2xl active:scale-[0.98] flex items-center justify-center gap-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        {{ __('Get Instant Access') }}
                    </button>
                    <p class="text-center text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-4">
                        <i class="fas fa-shield-alt mr-1"></i> {{ __('Secure checkout powered by') }} {{ $vendor->name }}
                    </p>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

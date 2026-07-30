@extends('client.layout')

@section('title', __('Shop Products'))

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900 dark:text-white">{{ $vendor->name }}'s {{ __('Products') }}</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">{{ __('Click "Buy Now" to go directly to payment.') }}</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($products as $product)
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 overflow-hidden group hover:shadow-xl hover:shadow-slate-200/50 dark:hover:shadow-slate-900/50 transition-all">
            <!-- Image -->
            <div class="aspect-video bg-slate-50 dark:bg-slate-800 overflow-hidden">
                @if($product->preview_image)
                    <img src="{{ asset('storage/' . $product->preview_image) }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                @else
                    <div class="w-full h-full flex items-center justify-center text-slate-300 dark:text-slate-700">
                        <i class="fas fa-box-open text-4xl"></i>
                    </div>
                @endif
            </div>

            <!-- Details -->
            <div class="p-5 space-y-3">
                <h3 class="font-black text-slate-900 dark:text-white text-sm leading-snug">{{ $product->title }}</h3>
                <p class="text-xs text-slate-500 dark:text-slate-400 line-clamp-2">{{ $product->short_desc }}</p>

                <div class="flex items-center justify-between pt-3 border-t border-slate-100 dark:border-slate-800">
                    <div>
                        <span class="text-xl font-black text-primary-600 dark:text-primary-400">${{ number_format($product->price, 2) }}</span>
                        @if($product->discount_amount > 0)
                            <span class="ml-1 text-xs text-emerald-500 font-bold">- ${{ number_format($product->discount_amount, 2) }} off</span>
                        @endif
                    </div>

                    <!-- Direct checkout form -->
                    <form method="POST" action="{{ route('public.store.checkout', [$vendor->id, $product->slug]) }}">
                        @csrf
                        <input type="hidden" name="customer_name" value="{{ $client->name }}">
                        <input type="hidden" name="customer_email" value="{{ $client->email }}">
                        <button type="submit"
                           class="inline-flex items-center gap-1.5 px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white text-xs font-black rounded-xl transition-all active:scale-95 shadow-md shadow-primary-600/20">
                            <i class="fas fa-bolt text-[10px]"></i>
                            {{ __('Buy Now') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-3 py-16 text-center">
            <div class="text-slate-300 dark:text-slate-700 text-4xl mb-4"><i class="fas fa-store-slash"></i></div>
            <p class="text-sm font-bold text-slate-500 dark:text-slate-400">{{ __('No products available yet.') }}</p>
        </div>
        @endforelse
    </div>
</div>
@endsection

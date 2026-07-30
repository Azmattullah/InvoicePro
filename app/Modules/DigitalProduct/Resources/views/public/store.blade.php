@extends('public.layout')

@section('title', $vendor->name . ' - Store')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="text-center mb-16">
        <h1 class="text-4xl font-black text-slate-900 dark:text-white tracking-tight uppercase">{{ $vendor->name }}</h1>
        <p class="mt-4 text-slate-500 dark:text-slate-400 font-medium tracking-widest uppercase text-xs">{{ __('Digital Storefront') }}</p>
        <div class="mt-6 w-20 h-1 bg-primary-600 mx-auto rounded-full"></div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
        @forelse($products as $product)
            <a href="{{ route('public.store.product', ['user_id' => $vendor->id, 'slug' => $product->slug]) }}" class="group bg-white dark:bg-slate-800 rounded-[2.5rem] border border-slate-200 dark:border-slate-700 overflow-hidden shadow-sm hover:shadow-2xl hover:-translate-y-2 transition-all duration-300">
                <div class="aspect-square relative overflow-hidden bg-slate-100 dark:bg-slate-900">
                    @if($product->preview_image)
                        <img src="{{ asset('storage/' . $product->preview_image) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" alt="{{ $product->title }}">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-slate-300 dark:text-slate-700">
                            <i class="fas fa-box text-6xl"></i>
                        </div>
                    @endif
                    <div class="absolute top-4 right-4">
                        <span class="px-4 py-2 bg-white/90 dark:bg-slate-900/90 backdrop-blur-md rounded-2xl text-slate-900 dark:text-white font-black text-sm shadow-xl border border-white/20">
                            ${{ number_format($product->price, 2) }}
                        </span>
                    </div>
                </div>
                <div class="p-8">
                    <h3 class="text-lg font-black text-slate-900 dark:text-white mb-2 leading-tight group-hover:text-primary-600 transition-colors">{{ $product->title }}</h3>
                    <p class="text-sm text-slate-500 dark:text-slate-400 line-clamp-2 font-medium leading-relaxed">{{ $product->short_description }}</p>
                    <div class="mt-6 flex items-center justify-between">
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('Digital Download') }}</span>
                        <div class="w-10 h-10 rounded-xl bg-slate-50 dark:bg-slate-900 flex items-center justify-center text-slate-400 group-hover:text-primary-600 group-hover:bg-primary-50 dark:group-hover:bg-primary-900/20 transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </div>
                    </div>
                </div>
            </a>
        @empty
            <div class="col-span-full py-20 text-center">
                <div class="w-20 h-20 bg-slate-100 dark:bg-slate-900 rounded-3xl flex items-center justify-center text-slate-300 dark:text-slate-700 mx-auto mb-6">
                    <i class="fas fa-store-slash text-4xl"></i>
                </div>
                <h3 class="text-xl font-black text-slate-900 dark:text-white">{{ __('Store is empty') }}</h3>
                <p class="text-slate-500 dark:text-slate-400 font-medium mt-2">{{ __('Check back later for new digital products.') }}</p>
            </div>
        @endforelse
    </div>

    @if($products->hasPages())
        <div class="mt-16">
            {{ $products->links() }}
        </div>
    @endif
</div>
@endsection

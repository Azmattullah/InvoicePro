@extends('user.layout')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex items-center space-x-4">
        <a href="{{ route('user.products.index') }}" class="p-2 bg-white border border-slate-200 rounded-xl text-slate-400 hover:text-primary-600 hover:border-primary-100 transition-all shadow-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-900">{{ __('Edit Item') }}</h1>
            <p class="text-slate-500 text-sm mt-1">{{ __('Update product details and stock settings.') }}</p>
        </div>
    </div>

    <form action="{{ route('user.products.update', $product) }}" method="POST" class="bg-white rounded-2xl border border-slate-200 shadow-sm p-8 space-y-6">
        @csrf @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="md:col-span-2">
                <label class="block text-sm font-bold text-slate-700 mb-2">{{ __('Item Name') }}</label>
                <input type="text" name="name" value="{{ $product->name }}" required class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-primary-100 focus:border-primary-500 transition-all">
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">{{ __('Unit Price') }}</label>
                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 font-bold">$</span>
                    <input type="number" step="0.01" name="price" value="{{ $product->price }}" required class="w-full pl-8 pr-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-primary-100 focus:border-primary-500 transition-all">
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">{{ __('Initial Stock') }}</label>
                <input type="number" name="stock" value="{{ $product->stock }}" required class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-primary-100 focus:border-primary-500 transition-all">
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">{{ __('Stock Alert Threshold') }}</label>
                <input type="number" name="stock_alert" value="{{ $product->stock_alert }}" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-primary-100 focus:border-primary-500 transition-all">
            </div>
            
            <div class="md:col-span-2">
                <label class="block text-sm font-bold text-slate-700 mb-2">{{ __('Current New Stock (Read Only)') }}</label>
                <div class="px-4 py-3 rounded-xl border border-slate-100 bg-slate-50 text-slate-500 font-bold">
                    {{ $product->new_stock }}
                </div>
                <p class="text-[10px] text-slate-400 mt-1">{{ __('This value is automatically calculated based on invoice usage.') }}</p>
            </div>
        </div>

        <div class="pt-4 border-t border-slate-100 flex justify-end">
            <button type="submit" class="px-8 py-3 bg-primary-600 hover:bg-primary-500 text-white font-bold rounded-xl transition-all shadow-lg shadow-primary-200">
                {{ __('Update Item') }}
            </button>
        </div>
    </form>
</div>
@endsection

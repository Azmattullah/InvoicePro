@extends('user.layout')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight">{{ __('Digital Products') }}</h1>
            <p class="text-slate-500 dark:text-slate-400 font-medium text-sm">{{ __('Manage your digital goods and storefront.') }}</p>
        </div>
        <div>
            <a href="{{ route('user.digital-products.create') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-primary-600 hover:bg-primary-700 text-white text-xs font-black uppercase tracking-widest rounded-xl transition-all shadow-lg shadow-primary-600/20 active:scale-95">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                {{ __('Add Product') }}
            </a>
        </div>
    </div>

    <div class="bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-3xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-slate-500 dark:text-slate-400">
                <thead class="text-[10px] text-slate-400 dark:text-slate-500 uppercase tracking-widest bg-slate-50 dark:bg-slate-900/50 font-black">
                    <tr>
                        <th scope="col" class="px-6 py-4">{{ __('Product') }}</th>
                        <th scope="col" class="px-6 py-4">{{ __('Price') }}</th>
                        <th scope="col" class="px-6 py-4">{{ __('Status') }}</th>
                        <th scope="col" class="px-6 py-4">{{ __('Created') }}</th>
                        <th scope="col" class="px-6 py-4 text-right">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                    @forelse($products as $product)
                    <tr class="bg-white dark:bg-slate-800 hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors group">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-xl bg-slate-100 dark:bg-slate-700 overflow-hidden flex-shrink-0 border border-slate-200 dark:border-slate-600">
                                    @if($product->preview_image)
                                        <img src="{{ asset('storage/' . $product->preview_image) }}" class="w-full h-full object-cover" alt="">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-slate-400">
                                            <i class="fas fa-box text-xl"></i>
                                        </div>
                                    @endif
                                </div>
                                <div>
                                    <p class="font-black text-slate-900 dark:text-white">{{ $product->title }}</p>
                                    <p class="text-xs text-slate-400 font-medium truncate max-w-[200px]">{{ $product->short_description }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="font-black text-slate-900 dark:text-white text-lg">${{ number_format($product->price, 2) }}</span>
                        </td>
                        <td class="px-6 py-4">
                            @if($product->is_active)
                                <span class="px-2.5 py-1 bg-emerald-50 dark:bg-emerald-900/20 text-emerald-600 dark:text-emerald-400 text-[10px] font-black uppercase tracking-widest rounded-lg border border-emerald-100 dark:border-emerald-800">{{ __('Active') }}</span>
                            @else
                                <span class="px-2.5 py-1 bg-slate-100 dark:bg-slate-700 text-slate-500 dark:text-slate-400 text-[10px] font-black uppercase tracking-widest rounded-lg border border-slate-200 dark:border-slate-600">{{ __('Draft') }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-xs font-bold text-slate-400 uppercase">
                            {{ $product->created_at->format('M d, Y') }}
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('user.digital-products.edit', $product->id) }}" class="p-2 text-slate-400 hover:text-primary-600 dark:hover:text-primary-400 transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 022 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </a>
                                <form action="{{ route('user.digital-products.destroy', $product->id) }}" method="POST" class="inline" onsubmit="return confirm('{{ __('Delete this product?') }}')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-slate-400 hover:text-rose-600 dark:hover:text-rose-400 transition-colors">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-20 text-center">
                            <div class="flex flex-col items-center">
                                <div class="w-20 h-20 bg-slate-50 dark:bg-slate-900 rounded-3xl flex items-center justify-center text-slate-200 dark:text-slate-800 mb-4">
                                    <i class="fas fa-box-open text-4xl"></i>
                                </div>
                                <h3 class="text-lg font-black text-slate-900 dark:text-white">{{ __('No products yet') }}</h3>
                                <p class="text-sm text-slate-500 dark:text-slate-400 font-medium mt-1">{{ __('Start selling your digital products by adding your first item.') }}</p>
                                <a href="{{ route('user.digital-products.create') }}" class="mt-6 text-primary-600 dark:text-primary-400 font-black text-xs uppercase tracking-widest hover:underline">{{ __('Create Product') }}</a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($products->hasPages())
        <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/50">
            {{ $products->links() }}
        </div>
        @endif
    </div>
</div>
@endsection

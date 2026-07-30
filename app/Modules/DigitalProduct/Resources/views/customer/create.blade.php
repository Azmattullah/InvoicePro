@extends('user.layout')

@section('content')
<div class="max-w-3xl">
    <div class="mb-8">
        <a href="{{ route('user.digital-products.index') }}" class="inline-flex items-center gap-2 text-[10px] font-black text-slate-400 uppercase tracking-widest hover:text-primary-600 transition-colors mb-4 group">
            <svg class="w-3 h-3 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 19l-7-7 7-7"></path></svg>
            {{ __('Back to Products') }}
        </a>
        <h1 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight">{{ __('Create Digital Product') }}</h1>
        <p class="text-slate-500 dark:text-slate-400 font-medium text-sm">{{ __('List a new digital good for sale in your storefront.') }}</p>
    </div>

    <form action="{{ route('user.digital-products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        <div class="p-8 rounded-[2rem] bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-sm space-y-8">
            <div class="grid grid-cols-1 gap-6">
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">{{ __('Product Title') }}</label>
                    <input type="text" name="title" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white text-sm rounded-2xl focus:ring-primary-500 focus:border-primary-500 block p-4 transition-colors font-bold" placeholder="{{ __('e.g. Premium Icon Pack') }}" required>
                </div>

                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">{{ __('Short Description') }}</label>
                    <input type="text" name="short_description" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white text-sm rounded-2xl focus:ring-primary-500 focus:border-primary-500 block p-4 transition-colors font-medium" placeholder="{{ __('A catchy one-liner for your product.') }}">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">{{ __('Base Price (USD)') }}</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 font-bold">$</span>
                            <input type="number" step="0.01" name="price" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white text-sm rounded-2xl focus:ring-primary-500 focus:border-primary-500 block p-4 pl-8 transition-colors font-bold" value="0.00" required>
                        </div>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">{{ __('Discount Amount') }}</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 font-bold">$</span>
                            <input type="number" step="0.01" name="discount_amount" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white text-sm rounded-2xl focus:ring-primary-500 focus:border-primary-500 block p-4 pl-8 transition-colors font-bold" value="0.00">
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">{{ __('Full Description') }}</label>
                    <textarea name="description" rows="6" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white text-sm rounded-2xl focus:ring-primary-500 focus:border-primary-500 block p-4 transition-colors font-medium" placeholder="{{ __('Describe what the buyer gets in detail...') }}"></textarea>
                </div>

                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-4">{{ __('Preview Image') }}</label>
                    <div class="flex items-center justify-center w-full">
                        <label for="preview_image" class="flex flex-col items-center justify-center w-full h-40 border-2 border-slate-200 dark:border-slate-700 border-dashed rounded-[2rem] cursor-pointer bg-slate-50 dark:bg-slate-900 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all">
                            <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                <svg class="w-8 h-8 mb-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                                <p class="mb-2 text-sm text-slate-500 dark:text-slate-400"><span class="font-black">{{ __('Click to upload') }}</span> {{ __('or drag and drop') }}</p>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">PNG, JPG or WebP (Max 2MB)</p>
                            </div>
                            <input id="preview_image" name="preview_image" type="file" class="hidden" accept="image/*" />
                        </label>
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">{{ __('Product File (Downloadable)') }}</label>
                    <p class="text-xs text-slate-400 mb-3">{{ __('The file buyers will download after payment. ZIP, PDF, MP4, etc. (Max 50MB)') }}</p>
                    <div class="flex items-center justify-center w-full">
                        <label for="product_file" class="flex flex-col items-center justify-center w-full h-32 border-2 border-primary-200 dark:border-primary-900 border-dashed rounded-[2rem] cursor-pointer bg-primary-50 dark:bg-primary-900/10 hover:bg-primary-100 dark:hover:bg-primary-900/20 transition-all">
                            <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                <svg class="w-8 h-8 mb-3 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                                <p class="text-sm text-primary-500 font-black">{{ __('Upload Product File') }}</p>
                                <p class="text-[10px] font-bold text-primary-400 uppercase tracking-widest mt-1">ZIP, PDF, PSD, MP4... (Max 50MB)</p>
                            </div>
                            <input id="product_file" name="product_file" type="file" class="hidden" />
                        </label>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end pt-4">
                <button type="submit" class="w-full md:w-auto px-12 py-5 bg-primary-600 hover:bg-primary-700 text-white text-xs font-black uppercase tracking-[0.2em] rounded-2xl transition-all shadow-xl shadow-primary-600/20 active:scale-95 leading-none">
                    {{ __('Save Product') }}
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

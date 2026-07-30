@extends('admin.layout')

@section('title', __('Edit Subscription Plan'))

@section('content')
<div class="max-w-2xl mx-auto lg:mx-0">
    <div class="mb-8">
        <a href="{{ route('admin.plans.index') }}" class="inline-flex items-center gap-2 text-xs font-black text-slate-400 uppercase tracking-widest hover:text-primary-600 transition-colors mb-4 group">
            <svg class="w-3 h-3 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 19l-7-7 7-7"></path></svg>
            {{ __('Back to Plans') }}
        </a>
        <div class="flex items-center gap-4">
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">{{ __('Edit Plan:') }} {{ $plan->name }}</h1>
            @if($plan->is_active)
                <span class="px-3 py-1 bg-emerald-50 text-emerald-600 text-[10px] font-black uppercase tracking-widest rounded-full border border-emerald-100">{{ __('Active') }}</span>
            @else
                <span class="px-3 py-1 bg-slate-100 text-slate-500 text-[10px] font-black uppercase tracking-widest rounded-full border border-slate-200">{{ __('Disabled') }}</span>
@endif
        </div>
        <p class="text-slate-500 font-medium text-sm mt-1">{{ __('Modify pricing, limits and status for this subscription level.') }}</p>
    </div>

    <form action="{{ route('admin.plans.update', $plan->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="space-y-6">
            <!-- Basic Details -->
            <div class="p-8 rounded-3xl bg-white border border-slate-200 shadow-sm">
                <div class="grid grid-cols-1 gap-6">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Plan Name</label>
                        <input type="text" name="name" value="{{ $plan->name }}" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-2xl focus:ring-primary-500 focus:border-primary-500 block p-4 transition-colors font-bold" required>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Price (USD)</label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 font-bold">$</span>
                                <input type="number" step="0.01" name="price" value="{{ $plan->price }}" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-2xl focus:ring-primary-500 focus:border-primary-500 block p-4 pl-8 transition-colors font-bold" required>
                            </div>
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Billing Duration</label>
                            <select name="duration" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-2xl focus:ring-primary-500 focus:border-primary-500 block p-4 appearance-none shadow-sm transition-colors font-bold" required>
                                <option value="monthly" {{ $plan->duration == 'monthly' ? 'selected' : '' }}>{{ __('Monthly Billing') }}</option>
                                <option value="yearly" {{ $plan->duration == 'yearly' ? 'selected' : '' }}>{{ __('Yearly Billing') }}</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Description / Features</label>
                        <textarea name="description" rows="4" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-2xl focus:ring-primary-500 focus:border-primary-500 block p-4 transition-colors font-medium">{{ $plan->description }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Limits & Controls -->
            <div class="p-8 rounded-3xl bg-white border border-slate-200 shadow-sm">
                <div class="flex items-center mb-8">
                    <div class="w-10 h-10 rounded-2xl bg-amber-50 flex items-center justify-center text-amber-600 mr-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    </div>
                    <h2 class="text-sm font-black text-slate-900 uppercase tracking-tight">{{ __('Usage & Availability') }}</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">{{ __('Monthly Invoice Limit') }}</label>
                        <input type="number" name="invoice_limit" value="{{ $plan->invoice_limit }}" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-2xl focus:ring-primary-500 focus:border-primary-500 block p-4 transition-colors font-bold" placeholder="{{ __('Unlimited') }}">
                        <p class="mt-2 text-[10px] font-bold text-slate-400 italic text-center md:text-left">{{ __('Set to 0 for unlimited generation.') }}</p>
                    </div>

                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">{{ __('Publication Status') }}</label>
                        <select name="is_active" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-2xl focus:ring-primary-500 focus:border-primary-500 block p-4 appearance-none shadow-sm transition-colors font-bold" required>
                            <option value="1" {{ $plan->is_active ? 'selected' : '' }}>🟢 {{ __('Public / Active') }}</option>
                            <option value="0" {{ !$plan->is_active ? 'selected' : '' }}>🔴 {{ __('Private / Hidden') }}</option>
                        </select>
                        <p class="mt-2 text-[10px] font-bold text-slate-400 italic text-center md:text-left">{{ __('Hidden plans cannot be purchased by customers.') }}</p>
                    </div>
                </div>

                <div class="mt-8 pt-8 border-t border-slate-100">
                    <label class="inline-flex items-center cursor-pointer">
                        <input type="hidden" name="has_digital_products" value="0">
                        <input type="checkbox" name="has_digital_products" value="1" class="sr-only peer" {{ $plan->has_digital_products ? 'checked' : '' }}>
                        <div class="relative w-11 h-6 bg-slate-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-300 dark:peer-focus:ring-primary-800 rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-slate-600 peer-checked:bg-primary-600"></div>
                        <span class="ms-3 text-sm font-black text-slate-900 uppercase tracking-tight">{{ __('Enable Digital Products') }}</span>
                    </label>
                    <p class="mt-1 text-[10px] font-bold text-slate-400 italic">{{ __('Allow customers on this plan to create and sell digital products.') }}</p>
                </div>
            </div>

            <div class="flex items-center justify-end pt-4">
                <button type="submit" class="flex items-center gap-2 px-10 py-5 bg-primary-600 hover:bg-primary-700 text-white text-xs font-black uppercase tracking-[0.2em] rounded-3xl transition-all shadow-xl shadow-primary-600/20 active:scale-95 leading-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                    {{ __('Apply Changes') }}
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

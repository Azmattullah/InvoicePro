@extends('admin.layout')

@section('title', __('Subscription Plans'))

@section('content')
<div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
    <div>
        <h1 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight">{{ __('SaaS Subscription Plans') }}</h1>
        <p class="text-slate-500 dark:text-slate-400 font-medium text-sm">{{ __('Create and manage billing tiers for your customers.') }}</p>
    </div>
    <a href="{{ route('admin.plans.create') }}" class="flex items-center justify-center gap-2 px-6 py-3 bg-primary-600 hover:bg-primary-700 text-white text-xs font-black uppercase tracking-widest rounded-2xl transition-all shadow-lg shadow-primary-600/20 active:scale-95 leading-none">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
        {{ __('Add New Plan') }}
    </a>
</div>

<div class="bg-white dark:bg-slate-800 rounded-3xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden text-slate-500 dark:text-slate-400">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-slate-100 dark:border-slate-700">
                    <th class="px-4 py-4 text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest">{{ __('Plan Details') }}</th>
                    <th class="px-4 py-4 text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest text-center">{{ __('Pricing') }}</th>
                    <th class="px-4 py-4 text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest text-center">{{ __('Limits') }}</th>
                    <th class="px-4 py-4 text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest text-center">{{ __('Status') }}</th>
                    <th class="px-4 py-4 text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest text-right">{{ __('Actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50 dark:divide-slate-700">
                @foreach($plans as $plan)
                <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-900/30 transition-colors">
                    <td class="px-4 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-2xl bg-primary-50 dark:bg-primary-900/20 flex items-center justify-center text-primary-600 dark:text-primary-400 text-xs font-black">
                                {{ substr($plan->name, 0, 2) }}
                            </div>
                            <div>
                                <p class="text-sm font-black text-slate-900 dark:text-white tracking-tight leading-none mb-1">{{ __($plan->name) }}</p>
                                <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest">{{ __(':duration billing', ['duration' => ucfirst($plan->duration)]) }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-4 text-center">
                        <p class="text-sm font-black text-primary-600 dark:text-primary-400 tracking-tight leading-none mb-1">{{ format_amount($plan->price) }}</p>
                        <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest italic">{{ __('Per period') }}</p>
                    </td>
                    <td class="px-4 py-4 text-center">
                        <span class="px-3 py-1 rounded-full bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 text-[9px] font-black uppercase tracking-widest">
                            {{ __(':count Invoices', ['count' => $plan->invoice_limit ?? __('Unlimited')]) }}
                        </span>
                    </td>
                    <td class="px-4 py-4 text-center">
                        @if($plan->is_active)
                            <span class="px-3 py-1 rounded-full bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 text-[9px] font-black uppercase tracking-widest">{{ __('Active') }}</span>
                        @else
                            <span class="px-3 py-1 rounded-full bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400 text-[9px] font-black uppercase tracking-widest">{{ __('Hidden') }}</span>
                        @endif
                    </td>
                    <td class="px-4 py-4">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('admin.plans.edit', $plan->id) }}" class="p-2 rounded-xl bg-slate-50 dark:bg-slate-700 text-slate-600 dark:text-slate-400 hover:bg-primary-600 hover:text-white transition-all shadow-sm" title="{{ __('Edit') }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 00-2 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            </a>
                            <form action="{{ route('admin.plans.destroy', $plan->id) }}" method="POST" onsubmit="return confirm('{{ __('Delete this plan? Some users may be affected.') }}')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 rounded-xl bg-slate-50 dark:bg-slate-700 text-red-500 dark:text-red-400 hover:bg-red-600 hover:text-white transition-all shadow-sm" title="{{ __('Delete') }}">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

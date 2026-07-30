@extends('admin.layout')

@section('title', __('Invoice Management'))

@section('content')
<div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
    <div>
        <h1 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight">{{ __('System-Wide Invoices') }}</h1>
        <p class="text-slate-500 dark:text-slate-400 font-medium text-sm">{{ __('Monitor and manage all billing documents across the platform.') }}</p>
    </div>
    <div class="flex items-center gap-2 px-4 py-2 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl shadow-sm">
        <span class="text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest">{{ __('Global Count') }}</span>
        <span class="text-sm font-black text-primary-600 dark:text-primary-400">{{ $invoices->count() }}</span>
    </div>
</div>

<div class="p-6 rounded-3xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden text-slate-500 dark:text-slate-400">
    <div class="overflow-x-auto custom-scrollbar">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-slate-100 dark:border-slate-700">
                    <th class="px-4 py-4 text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest">{{ __('Invoice Details') }}</th>
                    <th class="px-4 py-4 text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest">{{ __('Stakeholders') }}</th>
                    <th class="px-4 py-4 text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest text-center">{{ __('Amount') }}</th>
                    <th class="px-4 py-4 text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest text-center">{{ __('Status') }}</th>
                    <th class="px-4 py-4 text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest text-right">{{ __('Actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50 dark:divide-slate-700">
                @foreach($invoices as $invoice)
                    <tr class="group hover:bg-slate-50/50 dark:hover:bg-slate-900/30 transition-colors">
                        <td class="px-4 py-4">
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-xl bg-slate-100 dark:bg-slate-700 flex items-center justify-center text-slate-600 dark:text-slate-400 mr-4 group-hover:bg-primary-600 group-hover:text-white transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                </div>
                                <div>
                                    <p class="text-sm font-black text-slate-900 dark:text-white tracking-tight leading-none mb-1">#{{ $invoice->invoice_number }}</p>
                                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest">{{ format_date($invoice->invoice_date) }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-4">
                            <div class="space-y-1">
                                <div class="flex items-center gap-2">
                                    <span class="text-[9px] font-black bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 px-1.5 py-0.5 rounded-md uppercase tracking-tight">{{ __('Vendor') }}</span>
                                    <span class="text-xs font-bold text-slate-700 dark:text-slate-300">{{ $invoice->user->name }}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="text-[9px] font-black bg-slate-100 dark:bg-slate-700 text-slate-500 dark:text-slate-400 px-1.5 py-0.5 rounded-md uppercase tracking-tight">{{ __('Client') }}</span>
                                    <span class="text-xs font-bold text-slate-500 dark:text-slate-400">{{ $invoice->client->name }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-4 text-center">
                            <p class="text-sm font-black text-slate-900 dark:text-white tracking-tight">{{ format_amount($invoice->total) }}</p>
                        </td>
                        <td class="px-4 py-4 text-center">
                            @php
                                $statusDot = [
                                    'paid' => 'bg-emerald-500 shadow-[0_0_8px_rgba(16,185,129,0.5)]',
                                    'pending' => 'bg-amber-500 shadow-[0_0_8px_rgba(245,158,11,0.5)]',
                                    'overdue' => 'bg-red-500 shadow-[0_0_8px_rgba(239,68,68,0.5)]'
                                ][$invoice->status] ?? 'bg-slate-500';
                            @endphp
                            <div class="flex items-center justify-center gap-2">
                                <div class="w-1.5 h-1.5 rounded-full {{ $statusDot }}"></div>
                                <span class="text-[10px] font-black text-slate-700 dark:text-slate-400 uppercase tracking-widest">{{ __($invoice->status) }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-4">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.invoices.show', $invoice) }}" class="p-2 rounded-xl bg-slate-50 dark:bg-slate-700 text-slate-600 dark:text-slate-400 hover:bg-primary-600 hover:text-white transition-all shadow-sm" title="{{ __('View') }}">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                </a>
                                <a href="{{ route('user.invoices.download', $invoice) }}" class="p-2 rounded-xl bg-slate-50 dark:bg-slate-700 text-slate-600 dark:text-slate-400 hover:bg-emerald-600 hover:text-white transition-all shadow-sm" title="{{ __('Download') }}">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                </a>
                                <form action="{{ route('admin.invoices.destroy', $invoice->id) }}" method="POST" onsubmit="return confirm('{{ __('Delete this invoice permanently?') }}')">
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

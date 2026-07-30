@extends('user.layout')

@section('content')
<div class="space-y-8 max-w-6xl mx-auto">
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-black text-slate-900 dark:text-white tracking-tight">{{ __('Financial History') }}</h1>
            <p class="text-slate-500 dark:text-slate-400 font-medium">{{ __('Detailed log of all subscription renewals and invoice settlement transactions.') }}</p>
        </div>
        <div class="flex items-center gap-2 px-4 py-2 bg-slate-50 dark:bg-slate-800 rounded-2xl border border-slate-100 dark:border-slate-700">
            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
            <span class="text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest">{{ __('Real-time Sync Active') }}</span>
        </div>
    </div>

    <!-- Payments Table -->
    <div class="bg-white dark:bg-slate-800 rounded-[2.5rem] border border-slate-200 dark:border-slate-700 shadow-xl shadow-slate-200/50 dark:shadow-none overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-[0.25em] bg-slate-50/50 dark:bg-slate-900/50 border-b border-slate-100 dark:border-slate-700">
                    <tr>
                        <th class="px-8 py-6">{{ __('Transaction Ref') }}</th>
                        <th class="px-8 py-6">{{ __('Amount') }}</th>
                        <th class="px-8 py-6">{{ __('Method / Gateway') }}</th>
                        <th class="px-8 py-6">{{ __('Date') }}</th>
                        <th class="px-8 py-6 text-center">{{ __('Outcome') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                    @forelse($payments as $payment)
                    <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-900/30 transition-all duration-300">
                        <td class="px-8 py-6">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-xl bg-slate-100 dark:bg-slate-700 flex items-center justify-center text-slate-400 dark:text-slate-500 group-hover:bg-white dark:group-hover:bg-slate-600 group-hover:shadow-sm transition-all">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                </div>
                                <span class="font-mono text-xs font-bold text-slate-600 dark:text-slate-400 tracking-tight">{{ $payment->reference ?? 'SYSTEM_AUTO' }}</span>
                            </div>
                        </td>
                        <td class="px-8 py-6">
                            <span class="text-base font-black text-slate-900 dark:text-white tracking-tighter">${{ number_format($payment->amount, 2) }}</span>
                        </td>
                        <td class="px-8 py-6 text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest">
                            <div class="flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-slate-300 dark:bg-slate-600"></span>
                                {{ $payment->method }}
                            </div>
                        </td>
                        <td class="px-8 py-6 text-slate-500 dark:text-slate-400 font-medium">
                            {{ $payment->created_at->format('M d, Y') }}
                        </td>
                        <td class="px-8 py-6 text-center">
                            @if($payment->status === 'approved' || $payment->status === 'paid')
                                <span class="px-3.5 py-1.5 rounded-full text-[9px] font-black uppercase tracking-widest bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 border border-emerald-100 dark:border-emerald-800">
                                    {{ __('Approved') }}
                                </span>
                            @elseif($payment->status === 'pending')
                                <span class="px-3.5 py-1.5 rounded-full text-[9px] font-black uppercase tracking-widest bg-amber-50 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 border border-amber-100 dark:border-amber-800 inline-flex items-center gap-1.5">
                                    <span class="w-1 h-1 rounded-full bg-amber-500 animate-ping"></span>
                                    {{ __('Pending') }}
                                </span>
                            @else
                                <span class="px-3.5 py-1.5 rounded-full text-[9px] font-black uppercase tracking-widest bg-red-50 dark:bg-red-900/30 text-red-600 dark:text-red-400 border border-red-100 dark:border-red-800">
                                    {{ __('Rejected') }}
                                </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-8 py-24 text-center">
                            <div class="flex flex-col items-center justify-center space-y-4">
                                <div class="w-20 h-20 bg-slate-50 dark:bg-slate-700 rounded-[2rem] flex items-center justify-center text-slate-200 dark:text-slate-600">
                                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                                </div>
                                <div>
                                    <p class="text-slate-900 dark:text-white font-black uppercase tracking-widest text-sm">{{ __('Quiet Financials') }}</p>
                                    <p class="text-xs text-slate-400 dark:text-slate-500 font-medium mt-1">{{ __('No transaction records detected for your account yet.') }}</p>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($payments->hasPages())
        <div class="px-8 py-6 bg-slate-50/50 dark:bg-slate-900/50 border-t border-slate-100 dark:border-slate-700">
            {{ $payments->links() }}
        </div>
        @endif
    </div>
</div>
@endsection

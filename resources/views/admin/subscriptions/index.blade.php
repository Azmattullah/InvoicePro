@extends('admin.layout')

@section('title', __('Subscription Requests'))

@section('content')
<div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-4">
    <div>
        <h1 class="text-3xl font-black text-slate-900 dark:text-white tracking-tight">{{ __('SaaS Subscription Requests') }}</h1>
        <p class="text-slate-500 dark:text-slate-400 font-medium text-sm">{{ __('Manage plan upgrades, manual proof verifications, and transaction history.') }}</p>
    </div>
    
    <div class="flex items-center p-1 bg-slate-100 dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700">
        <a href="{{ route('admin.subscriptions.index', ['status' => 'all']) }}" class="px-4 py-2 text-[10px] font-black uppercase tracking-widest rounded-xl transition-all {{ $status === 'all' ? 'bg-white dark:bg-slate-700 text-slate-900 dark:text-white shadow-sm' : 'text-slate-400 hover:text-slate-600' }}">{{ __('All') }}</a>
        <a href="{{ route('admin.subscriptions.index', ['status' => 'pending']) }}" class="px-4 py-2 text-[10px] font-black uppercase tracking-widest rounded-xl transition-all {{ $status === 'pending' ? 'bg-white dark:bg-slate-700 text-slate-900 dark:text-white shadow-sm' : 'text-slate-400 hover:text-slate-600' }}">{{ __('Pending') }}</a>
        <a href="{{ route('admin.subscriptions.index', ['status' => 'approved']) }}" class="px-4 py-2 text-[10px] font-black uppercase tracking-widest rounded-xl transition-all {{ $status === 'approved' ? 'bg-white dark:bg-slate-700 text-slate-900 dark:text-white shadow-sm' : 'text-slate-400 hover:text-slate-600' }}">{{ __('Approved') }}</a>
        <a href="{{ route('admin.subscriptions.index', ['status' => 'rejected']) }}" class="px-4 py-2 text-[10px] font-black uppercase tracking-widest rounded-xl transition-all {{ $status === 'rejected' ? 'bg-white dark:bg-slate-700 text-slate-900 dark:text-white shadow-sm' : 'text-slate-400 hover:text-slate-600' }}">{{ __('Rejected') }}</a>
    </div>
</div>

<div class="bg-white dark:bg-slate-800 rounded-[2.5rem] border border-slate-200 dark:border-slate-700 shadow-xl shadow-slate-200/50 dark:shadow-none overflow-hidden text-slate-500 dark:text-slate-400">
    <div class="overflow-x-auto custom-scrollbar">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/50 dark:bg-slate-900/30 border-b border-slate-100 dark:border-slate-700">
                    <th class="px-8 py-6 text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-[0.2em]">{{ __('Transaction Ref') }}</th>
                    <th class="px-8 py-6 text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-[0.2em]">{{ __('User & Details') }}</th>
                    <th class="px-8 py-6 text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-[0.2em]">{{ __('Plan Info') }}</th>
                    <th class="px-8 py-6 text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-[0.2em] text-center">{{ __('Amount') }}</th>
                    <th class="px-8 py-6 text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-[0.2em] text-center">{{ __('Outcome') }}</th>
                    <th class="px-8 py-6 text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-[0.2em] text-right">{{ __('Actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50 dark:divide-slate-700">
                @forelse($payments as $payment)
                    <tr class="group hover:bg-slate-50/50 dark:hover:bg-slate-900/30 transition-all duration-300">
                        <td class="px-8 py-6">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-xl bg-slate-100 dark:bg-slate-700 flex items-center justify-center text-slate-400 dark:text-slate-500 group-hover:bg-white dark:group-hover:bg-slate-600 group-hover:shadow-sm transition-all">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                </div>
                                <code class="text-[11px] font-bold text-slate-600 dark:text-slate-300 bg-slate-50 dark:bg-slate-900/30 px-2.5 py-1 rounded-lg border border-slate-100 dark:border-slate-700 tracking-tight">
                                    {{ $payment->reference ?? 'AUTO_GEN' }}
                                </code>
                            </div>
                            <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 mt-2 ml-11 uppercase tabular-nums">{{ format_date($payment->created_at) }}</p>
                        </td>
                        <td class="px-8 py-6">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-2xl bg-primary-600 flex items-center justify-center text-white font-black text-sm shadow-lg shadow-primary-600/20">
                                    {{ substr($payment->user->name, 0, 1) }}
                                </div>
                                <div>
                                    <p class="text-sm font-black text-slate-900 dark:text-white tracking-tight">{{ $payment->user->name }}</p>
                                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest">{{ $payment->user->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-6">
                            <div class="flex items-center gap-2">
                                <span class="px-2.5 py-1 bg-indigo-50 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-400 text-[10px] font-black uppercase tracking-widest rounded-lg border border-indigo-100 dark:border-indigo-800">
                                    {{ __('Plan Info') }} {{ $payment->subscription->plan->name ?? __('Unknown Plan') }}
                                </span>
                                <span class="text-[9px] font-black text-slate-300 dark:text-slate-600 uppercase tracking-widest">{{ __('via') }} {{ $payment->method }}</span>
                            </div>
                        </td>
                        <td class="px-8 py-6 text-center">
                            <p class="text-base font-black text-slate-900 dark:text-white tracking-tighter">{{ format_amount($payment->amount) }}</p>
                        </td>
                        <td class="px-8 py-6">
                            <div class="flex items-center justify-center">
                                @if($payment->status === 'approved' || $payment->status === 'paid')
                                    <span class="px-3 py-1 bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 text-[9px] font-black uppercase tracking-widest rounded-full border border-emerald-100 dark:border-emerald-800">{{ __('Approved') }}</span>
                                @elseif($payment->status === 'pending')
                                    <span class="px-3 py-1 bg-amber-50 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 text-[9px] font-black uppercase tracking-widest rounded-full border border-amber-100 dark:border-amber-800 flex items-center gap-1.5 leading-none">
                                        <span class="w-1 h-1 rounded-full bg-amber-500 animate-ping"></span>
                                        {{ __('Pending') }}
                                    </span>
                                @else
                                    <span class="px-3 py-1 bg-red-50 dark:bg-red-900/30 text-red-600 dark:text-red-400 text-[9px] font-black uppercase tracking-widest rounded-full border border-red-100 dark:border-red-800">{{ __('Rejected') }}</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-8 py-6">
                            <div class="flex items-center justify-end gap-2">
                                @if($payment->status === 'pending')
                                    <form method="POST" action="{{ route('admin.subscriptions.approve', $payment) }}">
                                        @csrf
                                        <button type="submit" class="p-2 bg-emerald-500 hover:bg-emerald-600 text-white rounded-xl transition-all group/btn shadow-lg shadow-emerald-500/20 active:scale-95">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.subscriptions.reject', $payment) }}">
                                        @csrf
                                        <button type="submit" class="p-2 bg-red-500 hover:bg-red-600 text-white rounded-xl transition-all group/btn shadow-lg shadow-red-500/20 active:scale-95">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path></svg>
                                        </button>
                                    </form>
                                @else
                                    <span class="text-[9px] font-black text-slate-300 dark:text-slate-600 uppercase tracking-widest italic">{{ __('Archived') }}</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-8 py-20 text-center">
                            <div class="flex flex-col items-center">
                                <div class="w-20 h-20 rounded-[2rem] bg-slate-50 dark:bg-slate-700/50 flex items-center justify-center text-slate-200 dark:text-slate-600 mb-6">
                                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                                </div>
                                <h3 class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-widest">{{ __('No entries found') }}</h3>
                                <p class="text-[11px] text-slate-400 dark:text-slate-500 font-medium mt-1">{{ __('There are no plan-related transactions matching this criteria.') }}</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($payments->hasPages())
        <div class="px-8 py-6 bg-slate-50/50 dark:bg-slate-900/30 border-t border-slate-100 dark:border-slate-700">
            {{ $payments->links() }}
        </div>
    @endif
</div>
@endsection

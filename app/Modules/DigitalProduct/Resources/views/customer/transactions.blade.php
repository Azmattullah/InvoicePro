@extends('user.layout')

@section('content')
<div class="space-y-6 max-w-5xl">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight">{{ __('Transactions') }}</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">{{ __('All completed payments for your digital products.') }}</p>
        </div>
        <a href="{{ route('user.digital-products.orders') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-400 text-xs font-black rounded-xl hover:bg-slate-50 dark:hover:bg-slate-800 transition-all">
            <i class="fas fa-shopping-bag text-xs"></i> {{ __('All Orders') }}
        </a>
    </div>

    {{-- Revenue Summary --}}
    <div class="bg-gradient-to-br from-primary-600 to-primary-800 rounded-2xl p-6 shadow-xl shadow-primary-600/20 flex items-center gap-6">
        <div class="w-14 h-14 rounded-2xl bg-white/20 flex items-center justify-center flex-shrink-0">
            <i class="fas fa-coins text-white text-2xl"></i>
        </div>
        <div>
            <p class="text-white/70 text-xs font-black uppercase tracking-widest">{{ __('Total Revenue') }}</p>
            <p class="text-4xl font-black text-white">${{ number_format($totalRevenue, 2) }}</p>
            <p class="text-white/60 text-xs mt-1">{{ __('From') }} {{ $transactions->total() }} {{ __('paid orders') }}</p>
        </div>
    </div>

    {{-- Transactions Table --}}
    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm overflow-hidden">
        @if($transactions->isEmpty())
        <div class="py-20 text-center">
            <div class="w-16 h-16 rounded-2xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-receipt text-slate-400 text-2xl"></i>
            </div>
            <p class="text-sm font-bold text-slate-500 dark:text-slate-400">{{ __('No transactions yet.') }}</p>
        </div>
        @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/30">
                        <th class="text-left text-[10px] font-black text-slate-400 uppercase tracking-widest px-6 py-3.5">{{ __('Transaction ID') }}</th>
                        <th class="text-left text-[10px] font-black text-slate-400 uppercase tracking-widest px-4 py-3.5">{{ __('Product') }}</th>
                        <th class="text-left text-[10px] font-black text-slate-400 uppercase tracking-widest px-4 py-3.5 hidden md:table-cell">{{ __('Customer') }}</th>
                        <th class="text-left text-[10px] font-black text-slate-400 uppercase tracking-widest px-4 py-3.5">{{ __('Amount') }}</th>
                        <th class="text-left text-[10px] font-black text-slate-400 uppercase tracking-widest px-4 py-3.5 hidden md:table-cell">{{ __('Gateway') }}</th>
                        <th class="text-left text-[10px] font-black text-slate-400 uppercase tracking-widest px-4 py-3.5 hidden md:table-cell">{{ __('Date') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 dark:divide-slate-800/60">
                    @foreach($transactions as $tx)
                    <tr class="hover:bg-slate-50/60 dark:hover:bg-slate-800/30 transition-colors">
                        <td class="px-6 py-4">
                            <div>
                                <span class="font-mono text-xs font-black text-slate-700 dark:text-slate-300">#{{ strtoupper(substr($tx->order_hash, 0, 8)) }}</span>
                                @if($tx->payment_id)
                                <p class="text-[10px] text-slate-400 mt-0.5 truncate max-w-[120px]">{{ $tx->payment_id }}</p>
                                @endif
                            </div>
                        </td>
                        <td class="px-4 py-4">
                            <p class="font-bold text-slate-900 dark:text-white">{{ $tx->product->title }}</p>
                        </td>
                        <td class="px-4 py-4 hidden md:table-cell">
                            <p class="font-bold text-slate-900 dark:text-white text-sm">{{ $tx->customer_name }}</p>
                            <p class="text-xs text-slate-400">{{ $tx->customer_email }}</p>
                        </td>
                        <td class="px-4 py-4">
                            <span class="font-black text-emerald-600 dark:text-emerald-400">${{ number_format($tx->amount, 2) }}</span>
                        </td>
                        <td class="px-4 py-4 hidden md:table-cell">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 text-[10px] font-black uppercase tracking-wider">
                                {{ $tx->payment_method ?? '—' }}
                            </span>
                        </td>
                        <td class="px-4 py-4 text-slate-500 dark:text-slate-400 text-xs font-medium hidden md:table-cell">{{ $tx->created_at->format('M d, Y H:i') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800">
            {{ $transactions->links() }}
        </div>
        @endif
    </div>
</div>
@endsection

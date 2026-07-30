@extends('client.layout')

@section('title', __('My Invoices'))
@section('page_title', __('My Invoices'))

@section('content')
@php
    $all       = \App\Models\Invoice::where('client_id', $client->id)->get();
    $countAll  = $all->count();
    $countPaid = $all->where('status','paid')->count();
    $countPend = $all->where('status','pending')->count();
    $countOver = $all->where('status','overdue')->count();
@endphp

<div class="space-y-6">
    {{-- Stats --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach([
            ['label'=>__('Total Invoices'),  'count'=>$countAll,  'icon'=>'fa-file-invoice',        'color'=>'slate',   'bg'=>'bg-slate-100 dark:bg-slate-800', 'text'=>'text-slate-600 dark:text-slate-400'],
            ['label'=>__('Paid'),            'count'=>$countPaid, 'icon'=>'fa-check-circle',         'color'=>'emerald', 'bg'=>'bg-emerald-50 dark:bg-emerald-900/30', 'text'=>'text-emerald-600 dark:text-emerald-400'],
            ['label'=>__('Pending'),         'count'=>$countPend, 'icon'=>'fa-clock',                'color'=>'amber',   'bg'=>'bg-amber-50 dark:bg-amber-900/30', 'text'=>'text-amber-600 dark:text-amber-400'],
            ['label'=>__('Overdue'),         'count'=>$countOver, 'icon'=>'fa-exclamation-triangle',  'color'=>'red',     'bg'=>'bg-red-50 dark:bg-red-900/30', 'text'=>'text-red-600 dark:text-red-400'],
        ] as $s)
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-100 dark:border-slate-800 p-5 flex items-center gap-4 shadow-sm">
            <div class="w-12 h-12 rounded-2xl {{ $s['bg'] }} flex items-center justify-center flex-shrink-0">
                <i class="fas {{ $s['icon'] }} {{ $s['text'] }} text-lg"></i>
            </div>
            <div>
                <p class="text-2xl font-black text-slate-900 dark:text-white">{{ $s['count'] }}</p>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-0.5">{{ $s['label'] }}</p>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Filter Tabs --}}
    <div class="flex items-center gap-2 flex-wrap">
        @foreach(['all'=>__('All'), 'pending'=>__('Pending'), 'paid'=>__('Paid'), 'overdue'=>__('Overdue')] as $key=>$label)
        @php $isTab = request('status','all') === $key; @endphp
        <a href="{{ route('client.invoices.index', $key !== 'all' ? ['status'=>$key] : []) }}"
            class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-black uppercase tracking-wider transition-all
            {{ $isTab ? 'bg-primary-600 text-white shadow-md shadow-primary-600/25' : 'bg-white dark:bg-slate-900 text-slate-500 dark:text-slate-400 border border-slate-200 dark:border-slate-800 hover:border-primary-300 hover:text-primary-600 dark:hover:text-primary-400' }}">
            {{ $label }}
        </a>
        @endforeach
    </div>

    {{-- Table Card --}}
    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm overflow-hidden">
        @if($invoices->isEmpty())
        <div class="py-20 text-center">
            <div class="w-16 h-16 rounded-2xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-file-invoice text-slate-400 text-2xl"></i>
            </div>
            <p class="text-sm font-bold text-slate-500 dark:text-slate-400">{{ __('No invoices found.') }}</p>
        </div>
        @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/30">
                        <th class="text-left text-[10px] font-black text-slate-400 uppercase tracking-widest px-6 py-3.5">{{ __('Invoice #') }}</th>
                        <th class="text-left text-[10px] font-black text-slate-400 uppercase tracking-widest px-4 py-3.5 hidden md:table-cell">{{ __('Date') }}</th>
                        <th class="text-left text-[10px] font-black text-slate-400 uppercase tracking-widest px-4 py-3.5 hidden md:table-cell">{{ __('Due') }}</th>
                        <th class="text-left text-[10px] font-black text-slate-400 uppercase tracking-widest px-4 py-3.5">{{ __('Amount') }}</th>
                        <th class="text-left text-[10px] font-black text-slate-400 uppercase tracking-widest px-4 py-3.5">{{ __('Status') }}</th>
                        <th class="px-6 py-3.5"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 dark:divide-slate-800/60">
                    @foreach($invoices as $invoice)
                    @php
                        $badge = ['paid'=>['class'=>'bg-emerald-50 dark:bg-emerald-900/20 text-emerald-700 dark:text-emerald-400','icon'=>'fa-check'],
                                  'pending'=>['class'=>'bg-amber-50 dark:bg-amber-900/20 text-amber-700 dark:text-amber-400','icon'=>'fa-clock'],
                                  'overdue'=>['class'=>'bg-red-50 dark:bg-red-900/20 text-red-700 dark:text-red-400','icon'=>'fa-exclamation-circle'],
                                  'draft'=>['class'=>'bg-slate-50 dark:bg-slate-800 text-slate-600 dark:text-slate-400','icon'=>'fa-pen'],
                                 ][$invoice->status] ?? ['class'=>'bg-slate-50 dark:bg-slate-800 text-slate-600','icon'=>'fa-circle'];
                    @endphp
                    <tr class="hover:bg-slate-50/60 dark:hover:bg-slate-800/30 transition-colors">
                        <td class="px-6 py-4">
                            <span class="font-black text-slate-900 dark:text-white">{{ $invoice->invoice_number }}</span>
                        </td>
                        <td class="px-4 py-4 text-slate-500 dark:text-slate-400 font-medium hidden md:table-cell">{{ $invoice->invoice_date?->format('M d, Y') ?? '—' }}</td>
                        <td class="px-4 py-4 text-slate-500 dark:text-slate-400 font-medium hidden md:table-cell">{{ $invoice->due_date?->format('M d, Y') ?? '—' }}</td>
                        <td class="px-4 py-4 font-black text-slate-900 dark:text-white">{{ $invoice->currency_symbol ?? '$' }}{{ number_format($invoice->total, 2) }}</td>
                        <td class="px-4 py-4">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider {{ $badge['class'] }}">
                                <i class="fas {{ $badge['icon'] }} text-[8px]"></i>
                                {{ __(ucfirst($invoice->status)) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            @if($invoice->status !== 'paid')
                                <a href="{{ route('public.invoice.pay', $invoice->payment_hash) }}"
                                    class="inline-flex items-center gap-1.5 px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white text-xs font-black rounded-xl transition-all shadow-sm shadow-primary-600/20 active:scale-95">
                                    <i class="fas fa-credit-card text-[10px]"></i> {{ __('Pay Now') }}
                                </a>
                            @else
                                <a href="{{ route('public.invoice.pay', $invoice->payment_hash) }}"
                                    class="inline-flex items-center gap-1.5 px-4 py-2 bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 text-xs font-black rounded-xl hover:bg-slate-200 dark:hover:bg-slate-700 transition-all">
                                    <i class="fas fa-receipt text-[10px]"></i> {{ __('View') }}
                                </a>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($invoices->hasPages())
        <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800">
            {{ $invoices->withQueryString()->links() }}
        </div>
        @endif
        @endif
    </div>
</div>
@endsection

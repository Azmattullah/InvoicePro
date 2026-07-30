@extends('user.layout')

@section('content')
<div class="space-y-6 max-w-5xl">
    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight">{{ __('Digital Product Orders') }}</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">{{ __('Track all orders placed for your digital products.') }}</p>
        </div>
        <a href="{{ route('user.digital-products.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-400 text-xs font-black rounded-xl hover:bg-slate-50 dark:hover:bg-slate-800 transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
            {{ __('My Products') }}
        </a>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-6 gap-4">
        @foreach([
            ['label'=>__('Total'),            'value'=>$stats['total'],              'icon'=>'fa-shopping-bag',         'bg'=>'bg-slate-100 dark:bg-slate-800',        'text'=>'text-slate-600'],
            ['label'=>__('Paid'),             'value'=>$stats['paid'],               'icon'=>'fa-check-circle',          'bg'=>'bg-emerald-50 dark:bg-emerald-900/20',  'text'=>'text-emerald-600'],
            ['label'=>__('Pending'),          'value'=>$stats['pending'],            'icon'=>'fa-clock',                 'bg'=>'bg-amber-50 dark:bg-amber-900/20',      'text'=>'text-amber-600'],
            ['label'=>__('Refund Requests'),  'value'=>$stats['refund_requested'],   'icon'=>'fa-hourglass-half',        'bg'=>'bg-orange-50 dark:bg-orange-900/20',    'text'=>'text-orange-600'],
            ['label'=>__('Refunded'),         'value'=>$stats['refunded'],           'icon'=>'fa-undo',                  'bg'=>'bg-red-50 dark:bg-red-900/20',          'text'=>'text-red-600'],
            ['label'=>__('Revenue'),          'value'=>'$'.number_format($stats['revenue'],2), 'icon'=>'fa-coins', 'bg'=>'bg-violet-50 dark:bg-violet-900/20', 'text'=>'text-violet-600'],
        ] as $s)
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-100 dark:border-slate-800 p-4 flex items-center gap-3 shadow-sm">
            <div class="w-10 h-10 rounded-xl {{ $s['bg'] }} flex items-center justify-center flex-shrink-0">
                <i class="fas {{ $s['icon'] }} {{ $s['text'] }}"></i>
            </div>
            <div class="min-w-0">
                <p class="font-black text-slate-900 dark:text-white text-sm truncate">{{ $s['value'] }}</p>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-0.5">{{ $s['label'] }}</p>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Filters --}}
    <div class="flex items-center gap-2 flex-wrap">
        @foreach([
            ''                 => __('All'),
            'pending'          => __('Pending'),
            'paid'             => __('Paid'),
            'refund_requested' => __('Refund Requested'),
            'refunded'         => __('Refunded'),
        ] as $key => $label)
        @php $isTab = (request('status', '') === $key); @endphp
        <a href="{{ route('user.digital-products.orders', $key ? ['status'=>$key] : []) }}"
            class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-black uppercase tracking-wider transition-all
            {{ $isTab ? 'bg-primary-600 text-white shadow-md shadow-primary-600/20' : 'bg-white dark:bg-slate-900 text-slate-500 dark:text-slate-400 border border-slate-200 dark:border-slate-700 hover:border-primary-300 hover:text-primary-600' }}">
            {{ $label }}
            @if($key === 'refund_requested' && $stats['refund_requested'] > 0)
                <span class="ml-1.5 px-1.5 py-0.5 rounded-full bg-orange-100 dark:bg-orange-900/30 text-orange-700 dark:text-orange-400 text-[9px]">{{ $stats['refund_requested'] }}</span>
            @endif
        </a>
        @endforeach
    </div>

    {{-- Orders Table --}}
    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm overflow-hidden">
        @if($orders->isEmpty())
        <div class="py-20 text-center">
            <div class="w-16 h-16 rounded-2xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-shopping-bag text-slate-400 text-2xl"></i>
            </div>
            <p class="text-sm font-bold text-slate-500 dark:text-slate-400">{{ __('No orders found.') }}</p>
        </div>
        @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/30">
                        <th class="text-left text-[10px] font-black text-slate-400 uppercase tracking-widest px-6 py-3.5">{{ __('Order ID') }}</th>
                        <th class="text-left text-[10px] font-black text-slate-400 uppercase tracking-widest px-4 py-3.5">{{ __('Product') }}</th>
                        <th class="text-left text-[10px] font-black text-slate-400 uppercase tracking-widest px-4 py-3.5 hidden md:table-cell">{{ __('Customer') }}</th>
                        <th class="text-left text-[10px] font-black text-slate-400 uppercase tracking-widest px-4 py-3.5">{{ __('Amount') }}</th>
                        <th class="text-left text-[10px] font-black text-slate-400 uppercase tracking-widest px-4 py-3.5">{{ __('Status') }}</th>
                        <th class="text-left text-[10px] font-black text-slate-400 uppercase tracking-widest px-4 py-3.5 hidden md:table-cell">{{ __('Date') }}</th>
                        <th class="px-6 py-3.5"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 dark:divide-slate-800/60">
                    @foreach($orders as $order)
                    @php
                        $badgeCls = match($order->status) {
                            'paid'             => 'bg-emerald-50 dark:bg-emerald-900/20 text-emerald-700 dark:text-emerald-400',
                            'pending'          => 'bg-amber-50 dark:bg-amber-900/20 text-amber-700 dark:text-amber-400',
                            'refund_requested' => 'bg-orange-50 dark:bg-orange-900/20 text-orange-700 dark:text-orange-400',
                            'refunded'         => 'bg-red-50 dark:bg-red-900/20 text-red-700 dark:text-red-400',
                            default            => 'bg-slate-100 dark:bg-slate-800 text-slate-600',
                        };
                        $badgeLabel = ['paid'=>__('Paid'),'pending'=>__('Pending'),'refund_requested'=>__('Refund Req.'),'refunded'=>__('Refunded')][$order->status] ?? ucfirst($order->status);
                    @endphp
                    <tr class="hover:bg-slate-50/60 dark:hover:bg-slate-800/30 transition-colors{{ $order->status === 'refund_requested' ? ' bg-orange-50/30 dark:bg-orange-900/5' : '' }}">
                        <td class="px-6 py-4">
                            <span class="font-mono text-xs font-black text-slate-700 dark:text-slate-300">#{{ strtoupper(substr($order->order_hash, 0, 8)) }}</span>
                        </td>
                        <td class="px-4 py-4">
                            <p class="font-bold text-slate-900 dark:text-white text-sm">{{ $order->product->title }}</p>
                        </td>
                        <td class="px-4 py-4 hidden md:table-cell">
                            <p class="font-bold text-slate-900 dark:text-white text-sm">{{ $order->customer_name }}</p>
                            <p class="text-xs text-slate-400">{{ $order->customer_email }}</p>
                        </td>
                        <td class="px-4 py-4 font-black text-slate-900 dark:text-white">${{ number_format($order->amount, 2) }}</td>
                        <td class="px-4 py-4">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider {{ $badgeCls }}">
                                {{ $badgeLabel }}
                            </span>
                        </td>
                        <td class="px-4 py-4 text-slate-500 dark:text-slate-400 text-xs font-medium hidden md:table-cell">{{ $order->created_at->format('M d, Y') }}</td>
                        <td class="px-6 py-4 text-right">
                            @if($order->status === 'refund_requested')
                            <div class="flex items-center justify-end gap-2">
                                <form method="POST" action="{{ route('user.digital-products.orders.accept-refund', $order->id) }}"
                                    onsubmit="return confirm('{{ __('Accept this refund request? Order will be marked refunded.') }}')">
                                    @csrf
                                    <button type="submit" class="inline-flex items-center px-3 py-1.5 bg-emerald-50 dark:bg-emerald-900/20 text-emerald-700 dark:text-emerald-400 text-xs font-black rounded-xl hover:bg-emerald-100 transition-all">
                                        <i class="fas fa-check text-[10px] mr-1.5"></i> {{ __('Accept') }}
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('user.digital-products.orders.deny-refund', $order->id) }}"
                                    onsubmit="return confirm('{{ __('Deny this refund? Order will remain paid.') }}')">
                                    @csrf
                                    <button type="submit" class="inline-flex items-center px-3 py-1.5 bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400 text-xs font-black rounded-xl hover:bg-red-100 transition-all">
                                        <i class="fas fa-times text-[10px] mr-1.5"></i> {{ __('Deny') }}
                                    </button>
                                </form>
                            </div>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800">
            {{ $orders->withQueryString()->links() }}
        </div>
        @endif
    </div>
</div>
@endsection

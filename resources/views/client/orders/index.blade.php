@extends('client.layout')

@section('title', __('My Orders'))
@section('page_title', __('My Orders'))

@section('content')
<div class="space-y-6">

    {{-- Summary Cards --}}
    @php
        $allOrders  = $orders;
        $paidCount  = $allOrders->where('status','paid')->count();
        $pendCount  = $allOrders->where('status','pending')->count();
        $totalSpent = $allOrders->where('status','paid')->sum('amount');
    @endphp
    <div class="grid grid-cols-2 lg:grid-cols-3 gap-4">
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-primary-50 dark:bg-primary-900/20 flex items-center justify-center flex-shrink-0">
                <i class="fas fa-shopping-bag text-primary-600 dark:text-primary-400 text-lg"></i>
            </div>
            <div>
                <p class="text-2xl font-black text-slate-900 dark:text-white">{{ $allOrders->count() }}</p>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-0.5">{{ __('Total Orders') }}</p>
            </div>
        </div>
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 dark:bg-emerald-900/20 flex items-center justify-center flex-shrink-0">
                <i class="fas fa-check-circle text-emerald-600 dark:text-emerald-400 text-lg"></i>
            </div>
            <div>
                <p class="text-2xl font-black text-slate-900 dark:text-white">{{ $paidCount }}</p>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-0.5">{{ __('Completed') }}</p>
            </div>
        </div>
        <div class="col-span-2 lg:col-span-1 bg-white dark:bg-slate-900 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-violet-50 dark:bg-violet-900/20 flex items-center justify-center flex-shrink-0">
                <i class="fas fa-coins text-violet-600 dark:text-violet-400 text-lg"></i>
            </div>
            <div>
                <p class="text-2xl font-black text-slate-900 dark:text-white">${{ number_format($totalSpent, 2) }}</p>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-0.5">{{ __('Total Spent') }}</p>
            </div>
        </div>
    </div>

    {{-- Orders List --}}
    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm overflow-hidden">
        @if($orders->isEmpty())
        <div class="py-20 text-center">
            <div class="w-16 h-16 rounded-2xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-shopping-bag text-slate-400 text-2xl"></i>
            </div>
            <p class="text-sm font-bold text-slate-500 dark:text-slate-400">{{ __('No orders yet.') }}</p>
            @php
                $dpActive = \App\Models\Addon::where('name', 'DigitalProduct')->where('is_active', true)->exists();
                $clientVendor = auth()->guard('client')->user()->user ?? null;
                $hasDP = $dpActive && optional(optional(optional($clientVendor)->currentSubscription())->plan)->has_digital_products;
            @endphp
            @if($hasDP)
            <a href="{{ route('client.products.index') }}" class="mt-4 inline-flex items-center gap-2 px-5 py-2.5 bg-primary-600 hover:bg-primary-700 text-white text-xs font-black rounded-xl transition-all shadow-sm">
                <i class="fas fa-store text-[10px]"></i> {{ __('Browse Products') }}
            </a>
            @endif
        </div>
        @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/30">
                        <th class="text-left text-[10px] font-black text-slate-400 uppercase tracking-widest px-6 py-3.5">{{ __('Product') }}</th>
                        <th class="text-left text-[10px] font-black text-slate-400 uppercase tracking-widest px-4 py-3.5 hidden md:table-cell">{{ __('Date') }}</th>
                        <th class="text-left text-[10px] font-black text-slate-400 uppercase tracking-widest px-4 py-3.5">{{ __('Amount') }}</th>
                        <th class="text-left text-[10px] font-black text-slate-400 uppercase tracking-widest px-4 py-3.5">{{ __('Status') }}</th>
                        <th class="px-6 py-3.5"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 dark:divide-slate-800/60">
                    @foreach($orders as $order)
                    <tr class="hover:bg-slate-50/60 dark:hover:bg-slate-800/30 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                @if($order->product->preview_image)
                                    <img src="{{ asset('storage/'.$order->product->preview_image) }}" class="w-10 h-10 rounded-xl object-cover border border-slate-100 dark:border-slate-700 flex-shrink-0">
                                @else
                                    <div class="w-10 h-10 rounded-xl bg-primary-50 dark:bg-primary-900/20 flex items-center justify-center flex-shrink-0">
                                        <i class="fas fa-box text-primary-400 text-sm"></i>
                                    </div>
                                @endif
                                <div>
                                    <p class="font-black text-slate-900 dark:text-white leading-tight">{{ $order->product->title }}</p>
                                    <p class="text-[10px] text-slate-400 font-medium mt-0.5">#{{ strtoupper(substr($order->order_hash, 0, 8)) }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-4 text-slate-500 dark:text-slate-400 font-medium hidden md:table-cell">{{ $order->created_at->format('M d, Y') }}</td>
                        <td class="px-4 py-4 font-black text-slate-900 dark:text-white">${{ number_format($order->amount, 2) }}</td>
                        <td class="px-4 py-4">
                            @php
                                $statusMap = [
                                    'paid'             => 'bg-emerald-50 dark:bg-emerald-900/20 text-emerald-700 dark:text-emerald-400',
                                    'pending'          => 'bg-amber-50 dark:bg-amber-900/20 text-amber-700 dark:text-amber-400',
                                    'refund_requested' => 'bg-orange-50 dark:bg-orange-900/20 text-orange-700 dark:text-orange-400',
                                    'refunded'         => 'bg-red-50 dark:bg-red-900/20 text-red-700 dark:text-red-400',
                                ];
                                $iconMap = [
                                    'paid'             => 'fa-check',
                                    'pending'          => 'fa-clock',
                                    'refund_requested' => 'fa-hourglass-half',
                                    'refunded'         => 'fa-undo',
                                ];
                                $labelMap = [
                                    'paid'             => __('Paid'),
                                    'pending'          => __('Pending'),
                                    'refund_requested' => __('Refund Requested'),
                                    'refunded'         => __('Refunded'),
                                ];
                                $sc = $statusMap[$order->status] ?? 'bg-slate-100 dark:bg-slate-800 text-slate-600';
                                $si = $iconMap[$order->status] ?? 'fa-circle';
                                $sl = $labelMap[$order->status] ?? ucfirst($order->status);
                            @endphp
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider {{ $sc }}">
                                <i class="fas {{ $si }} text-[8px]"></i> {{ $sl }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2 flex-wrap">
                                @if($order->status === 'pending')
                                    <a href="{{ route('public.store.payment', $order->order_hash) }}"
                                        class="inline-flex items-center gap-1.5 px-3 py-2 bg-primary-600 hover:bg-primary-700 text-white text-xs font-black rounded-xl transition-all shadow-sm shadow-primary-600/20 active:scale-95">
                                        <i class="fas fa-credit-card text-[10px]"></i> {{ __('Pay Now') }}
                                    </a>
                                @endif
                                @if($order->status === 'paid')
                                    <form method="POST" action="{{ route('client.orders.refund-request', $order->order_hash) }}"
                                        onsubmit="return confirm('{{ __('Are you sure you want to request a refund for this order?') }}')">
                                        @csrf
                                        <button type="submit"
                                            class="inline-flex items-center gap-1.5 px-3 py-2 bg-orange-50 dark:bg-orange-900/20 hover:bg-orange-100 dark:hover:bg-orange-900/40 text-orange-600 dark:text-orange-400 text-xs font-black rounded-xl transition-all">
                                            <i class="fas fa-undo text-[10px]"></i> {{ __('Request Refund') }}
                                        </button>
                                    </form>
                                @endif
                                @if($order->status === 'refund_requested')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-2 bg-orange-50/50 dark:bg-orange-900/10 text-orange-500 text-xs font-bold rounded-xl border border-orange-200 dark:border-orange-800">
                                        <i class="fas fa-hourglass-half text-[10px]"></i> {{ __('Awaiting Review') }}
                                    </span>
                                @endif
                                <a href="{{ route('client.orders.show', $order->order_hash) }}"
                                    class="inline-flex items-center gap-1.5 px-3 py-2 bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 text-xs font-black rounded-xl hover:bg-slate-200 dark:hover:bg-slate-700 transition-all">
                                    <i class="fas fa-eye text-[10px]"></i> {{ __('Details') }}
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
</div>
@endsection

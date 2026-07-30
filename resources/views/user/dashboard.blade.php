@extends('user.layout')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between space-y-4 md:space-y-0">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">{{ __('Dashboard Overview') }}</h1>
            <p class="text-slate-500 dark:text-slate-400 text-sm mt-1">{{ __('Welcome back') }}, {{ auth()->user()->name }}! {{ __("Here's what's happening with your account.") }}</p>
        </div>
        <div>
            <a href="{{ route('user.invoices.create') }}" class="inline-flex items-center px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white text-sm font-semibold rounded-lg shadow-sm transition-all duration-200">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-0h6m-6 0H6"></path></svg>
                {{ __('New Invoice') }}
            </a>
        </div>
    </div>

    @php
        $subscription = auth()->user()->currentSubscription();
    @endphp

    <!-- Subscription Banner -->
    <div class="p-4 mb-4 rounded-xl {{ $subscription && $subscription->status === 'active' ? 'bg-primary-50 dark:bg-primary-900/20 border border-primary-100 dark:border-primary-800' : 'bg-amber-50 dark:bg-amber-900/20 border border-amber-100 dark:border-amber-800' }}">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <svg class="w-5 h-5 {{ $subscription && $subscription->status === 'active' ? 'text-primary-600' : 'text-amber-600' }}" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                </svg>
            </div>
            <div class="ml-3">
                <p class="text-sm font-medium {{ $subscription && $subscription->status === 'active' ? 'text-primary-800 dark:text-primary-300' : 'text-amber-800 dark:text-amber-300' }}">
                    @if($subscription && $subscription->status === 'active')
                        {{ __('Your') }} <span class="font-bold">{{ $subscription->plan->name }}</span> {{ __('plan is active until') }} {{ $subscription->end_date->format('M d, Y') }}.
                    @else
                        {{ __("You don't have an active subscription.") }} <a href="{{ route('user.subscription.purchase') }}" class="underline font-bold">{{ __('Upgrade now') }}</a> {{ __('to unlock all features.') }}
                    @endif
                </p>
            </div>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Total Invoices -->
        <div class="bg-white dark:bg-slate-800 p-6 rounded-xl border border-slate-200 dark:border-slate-700 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div class="p-2 bg-slate-100 dark:bg-slate-700 rounded-lg">
                    <svg class="w-6 h-6 text-slate-600 dark:text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </div>
                <span class="text-emerald-500 text-xs font-bold bg-emerald-50 dark:bg-emerald-900/30 px-2 py-1 rounded-full">+12%</span>
            </div>
            <h3 class="text-slate-500 dark:text-slate-400 text-sm font-medium">{{ __('Total Invoices') }}</h3>
            <p class="text-2xl font-bold text-slate-900 dark:text-white mt-1">{{ $invoiceCount }}</p>
        </div>

        <!-- Total Revenue / Paid -->
        <div class="bg-white dark:bg-slate-800 p-6 rounded-xl border border-slate-200 dark:border-slate-700 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div class="p-2 bg-emerald-50 dark:bg-emerald-900/30 rounded-lg">
                    <svg class="w-6 h-6 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <span class="text-emerald-500 text-xs font-bold bg-emerald-50 dark:bg-emerald-900/30 px-2 py-1 rounded-full">+8%</span>
            </div>
            <h3 class="text-slate-500 dark:text-slate-400 text-sm font-medium">{{ __('Total Paid') }}</h3>
            <p class="text-2xl font-bold text-slate-900 dark:text-white mt-1">{{ setting('currency_symbol', '$') }}{{ number_format($totalSpent, 2) }}</p>
        </div>

        <!-- Active Subscription -->
        <div class="bg-white dark:bg-slate-800 p-6 rounded-xl border border-slate-200 dark:border-slate-700 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div class="p-2 bg-primary-50 dark:bg-primary-900/30 rounded-lg">
                    <svg class="w-6 h-6 text-primary-600 dark:text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
                </div>
                <span class="text-primary-500 text-xs font-bold bg-primary-50 dark:bg-primary-900/30 px-2 py-1 rounded-full">{{ __('Active') }}</span>
            </div>
            <h3 class="text-slate-500 dark:text-slate-400 text-sm font-medium">{{ __('Monthly Limit') }}</h3>
            <p class="text-2xl font-bold text-slate-900 dark:text-white mt-1">
                @if($subscription)
                    {{ $subscription->plan->invoice_limit }} <span class="text-slate-400 text-sm font-normal">/ {{ __('month') }}</span>
                @else
                    5 <span class="text-slate-400 text-sm font-normal">({{ __('Free') }})</span>
                @endif
            </p>
        </div>
    </div>

    <!-- Recent Invoices -->
    <div class="bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-700 flex items-center justify-between">
            <h3 class="font-bold text-slate-900 dark:text-white">{{ __('Recent Invoices') }}</h3>
            <a href="{{ route('user.invoices.index') }}" class="text-primary-600 dark:text-primary-400 text-xs font-bold hover:underline">{{ __('View All') }}</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-slate-500 dark:text-slate-400">
                <thead class="text-xs text-slate-700 dark:text-slate-300 uppercase bg-slate-50 dark:bg-slate-900/50">
                    <tr>
                        <th scope="col" class="px-6 py-3">{{ __('Invoice #') }}</th>
                        <th scope="col" class="px-6 py-3">{{ __('Client') }}</th>
                        <th scope="col" class="px-6 py-3">{{ __('Date') }}</th>
                        <th scope="col" class="px-6 py-3">{{ __('Amount') }}</th>
                        <th scope="col" class="px-6 py-3">{{ __('Status') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                    @forelse(auth()->user()->invoices()->latest()->take(5)->get() as $invoice)
                    <tr class="bg-white dark:bg-slate-800 hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors">
                        <td class="px-6 py-4 font-bold text-primary-600 dark:text-primary-400">
                            {{ $invoice->invoice_number }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $invoice->client->name }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $invoice->invoice_date->format('M d, Y') }}
                        </td>
                        <td class="px-6 py-4 font-semibold text-slate-900 dark:text-white">
                            {{ setting('currency_symbol', '$') }}{{ number_format($invoice->total, 2) }}
                        </td>
                        <td class="px-6 py-4">
                            @if($invoice->status === 'paid')
                                <span class="bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 text-xs font-medium px-2.5 py-0.5 rounded-full border border-emerald-100 dark:border-emerald-800">{{ __('Paid') }}</span>
                            @elseif($invoice->status === 'pending')
                                <span class="bg-amber-50 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400 text-xs font-medium px-2.5 py-0.5 rounded-full border border-amber-100 dark:border-amber-800">{{ __('Pending') }}</span>
                            @else
                                <span class="bg-red-50 dark:bg-red-900/30 text-red-700 dark:text-red-400 text-xs font-medium px-2.5 py-0.5 rounded-full border border-red-100 dark:border-red-800">{{ __('Overdue') }}</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-slate-400">
                            <svg class="w-12 h-12 mx-auto mb-3 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24 text-center"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            {{ __('No invoices found. Create your first one!') }}
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

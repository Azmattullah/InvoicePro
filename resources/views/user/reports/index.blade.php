@extends('user.layout')

@section('title', 'Reports & Analytics')

@push('styles')
<style>
    @keyframes fade-in { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    .animate-in { animation: fade-in 0.5s ease-out forwards; }
    .chart-container-empty { background: repeating-linear-gradient(45deg, transparent, transparent 10px, rgba(0,0,0,0.02) 10px, rgba(0,0,0,0.02) 20px); }
</style>
@endpush

@section('content')
<div class="space-y-6 animate-in lg:px-2">
    <!-- Header & Filters -->
    <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between space-y-4 xl:space-y-0 bg-white dark:bg-slate-800 p-4 rounded-xl border border-slate-200 dark:border-slate-700 shadow-sm">
        <div>
            <h1 class="text-xl font-bold text-slate-900 dark:text-white">{{ __('Reports & Analytics') }}</h1>
            <p class="text-slate-500 dark:text-slate-400 text-[10px] font-bold uppercase tracking-widest mt-1">{{ __('Financial Performance Insights') }}</p>
        </div>
        
        <form action="{{ route('user.reports.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
            <div class="flex items-center gap-2 px-3 py-1.5 bg-slate-50 dark:bg-slate-900/50 rounded-lg border border-slate-100 dark:border-slate-700">
                <input type="date" name="date_from" value="{{ $filters['date_from'] }}" class="bg-transparent text-[11px] font-bold text-slate-600 dark:text-slate-300 border-none focus:ring-0 p-0 cursor-pointer">
                <span class="text-slate-300 group-hover:text-primary-500 transition-colors">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </span>
                <input type="date" name="date_to" value="{{ $filters['date_to'] }}" class="bg-transparent text-[11px] font-bold text-slate-600 dark:text-slate-300 border-none focus:ring-0 p-0 cursor-pointer">
            </div>
            
            <div class="flex items-center gap-2">
                <select name="client_id" class="bg-slate-50 dark:bg-slate-900/50 text-[11px] font-bold text-slate-600 dark:text-slate-300 border border-slate-100 dark:border-slate-700 rounded-lg focus:ring-primary-500 py-1.5 pl-3 pr-8 cursor-pointer">
                    <option value="">{{ __('All Clients') }}</option>
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}" {{ ($filters['client_id'] ?? '') == $client->id ? 'selected' : '' }}>{{ $client->name }}</option>
                    @endforeach
                </select>

                <select name="period" class="bg-slate-50 dark:bg-slate-900/50 text-[11px] font-bold text-slate-600 dark:text-slate-300 border border-slate-100 dark:border-slate-700 rounded-lg focus:ring-primary-500 py-1.5 pl-3 pr-8 cursor-pointer">
                    <option value="daily" {{ ($filters['period'] ?? '') == 'daily' ? 'selected' : '' }}>{{ __('Daily') }}</option>
                    <option value="weekly" {{ ($filters['period'] ?? '') == 'weekly' ? 'selected' : '' }}>{{ __('Weekly') }}</option>
                    <option value="monthly" {{ ($filters['period'] ?? 'monthly') == 'monthly' ? 'selected' : '' }}>{{ __('Monthly') }}</option>
                    <option value="yearly" {{ ($filters['period'] ?? '') == 'yearly' ? 'selected' : '' }}>{{ __('Yearly') }}</option>
                </select>
                
                <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-lg text-[10px] font-black uppercase tracking-widest transition-all shadow-lg shadow-primary-600/20 active:scale-95 leading-none">
                    {{ __('Filter') }}
                </button>
            </div>
        </form>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">
        <!-- Revenue Card -->
        <div class="bg-white dark:bg-slate-800 rounded-xl p-5 border border-slate-200 dark:border-slate-700 shadow-sm relative overflow-hidden group">
            <div class="flex items-center justify-between mb-4">
                <div class="p-2 bg-emerald-50 dark:bg-emerald-900/30 rounded-lg">
                    <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <span class="{{ $metrics['revenue_growth'] >= 0 ? 'text-emerald-600 bg-emerald-50' : 'text-red-600 bg-red-50' }} text-[9px] font-black px-2 py-0.5 rounded-full uppercase">
                    {{ $metrics['revenue_growth'] >= 0 ? '+' : '' }}{{ round($metrics['revenue_growth'], 1) }}%
                </span>
            </div>
            <h3 class="text-slate-400 dark:text-slate-500 text-[10px] font-bold uppercase tracking-widest">{{ __('Total Revenue') }}</h3>
            <p class="text-xl font-black text-slate-900 dark:text-white mt-1">{{ $metrics['currency_symbol'] }}{{ number_format($metrics['total_revenue'], 2) }}</p>
        </div>

        <!-- Invoices Card -->
        <div class="bg-white dark:bg-slate-800 rounded-xl p-5 border border-slate-200 dark:border-slate-700 shadow-sm relative overflow-hidden group">
            <div class="flex items-center justify-between mb-4">
                <div class="p-2 bg-primary-50 dark:bg-primary-900/30 rounded-lg">
                    <svg class="w-5 h-5 text-primary-600 dark:text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </div>
                <span class="text-slate-400 text-[9px] font-black uppercase">{{ $metrics['paid_invoices'] }} Paid</span>
            </div>
            <h3 class="text-slate-400 dark:text-slate-500 text-[10px] font-bold uppercase tracking-widest">{{ __('Total Invoices') }}</h3>
            <p class="text-xl font-black text-slate-900 dark:text-white mt-1">{{ number_format($metrics['total_invoices']) }}</p>
        </div>

        <!-- Overdue Card -->
        <div class="bg-white dark:bg-slate-800 rounded-xl p-5 border border-slate-200 dark:border-slate-700 shadow-sm relative overflow-hidden group">
            <div class="flex items-center justify-between mb-4">
                <div class="p-2 bg-red-50 dark:bg-red-900/30 rounded-lg">
                    <svg class="w-5 h-5 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                @if($metrics['overdue_invoices'] > 0)
                    <span class="flex h-2 w-2 rounded-full bg-red-500 animate-ping"></span>
                @endif
            </div>
            <h3 class="text-slate-400 dark:text-slate-500 text-[10px] font-bold uppercase tracking-widest">{{ __('Overdue Invoices') }}</h3>
            <p class="text-xl font-black {{ $metrics['overdue_invoices'] > 0 ? 'text-red-600' : 'text-slate-900 dark:text-white' }} mt-1">{{ number_format($metrics['overdue_invoices']) }}</p>
        </div>

        <!-- Avg Payment Card -->
        <div class="bg-white dark:bg-slate-800 rounded-xl p-5 border border-slate-200 dark:border-slate-700 shadow-sm relative overflow-hidden group">
            <div class="flex items-center justify-between mb-4">
                <div class="p-2 bg-violet-50 dark:bg-violet-900/30 rounded-lg">
                    <svg class="w-5 h-5 text-violet-600 dark:text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
            </div>
            <h3 class="text-slate-400 dark:text-slate-500 text-[10px] font-bold uppercase tracking-widest">{{ __('Avg. Payment Time') }}</h3>
            <p class="text-xl font-black text-slate-900 dark:text-white mt-1">{{ $invoiceStats['avg_payment_days'] }} <span class="text-xs text-slate-400 font-normal">days</span></p>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <!-- Revenue Line Chart -->
        <div class="xl:col-span-2 bg-white dark:bg-slate-800 rounded-xl p-6 border border-slate-200 dark:border-slate-700 shadow-sm">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">{{ __('Revenue Trend') }}</h2>
                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-1">{{ __('Paid Revenue Over Time') }}</p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 bg-primary-500 rounded-full"></span>
                    <span class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">{{ __('Total Paid') }}</span>
                </div>
            </div>
            
            <div class="h-[320px] w-full relative">
                @if($revenueData->count() > 0 && $revenueData->sum('total') > 0)
                    <canvas id="revenueChart"></canvas>
                @else
                    <div class="absolute inset-0 flex flex-col items-center justify-center bg-slate-50 dark:bg-slate-900/30 rounded-xl border-2 border-dashed border-slate-100 dark:border-slate-700 chart-container-empty">
                        <svg class="w-12 h-12 text-slate-200 dark:text-slate-700 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 002 2h2a2 2 0 002-2"></path></svg>
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">{{ __('No revenue data for this filter') }}</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Distribution Chart -->
        <div class="bg-white dark:bg-slate-800 rounded-xl p-6 border border-slate-200 dark:border-slate-700 shadow-sm flex flex-col">
            <h2 class="text-sm font-bold text-slate-900 dark:text-white uppercase tracking-widest mb-6">{{ __('Invoice Distribution') }}</h2>
            <div class="flex-grow flex items-center justify-center min-h-[220px]">
                @if($metrics['total_invoices'] > 0)
                    <canvas id="statusChart"></canvas>
                @else
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">{{ __('No Invoices Found') }}</p>
                @endif
            </div>
            
            <!-- Net Performance Mini-Box -->
            <div class="mt-6 p-4 bg-slate-900 dark:bg-slate-950 rounded-xl relative overflow-hidden group">
                <div class="absolute -right-10 -bottom-10 w-24 h-24 bg-primary-600/10 rounded-full blur-2xl"></div>
                <div class="relative z-10">
                    <p class="text-[9px] font-black text-slate-500 uppercase tracking-widest mb-3">{{ __('Net Performance') }}</p>
                    <div class="flex justify-between items-end">
                        <div>
                            <p class="text-[9px] text-slate-600 uppercase font-bold">{{ __('Gross') }}</p>
                            <p class="text-sm font-black text-white">{{ $metrics['currency_symbol'] }}{{ number_format($financialSummary->gross_revenue ?? 0, 2) }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-[9px] text-slate-600 uppercase font-bold">{{ __('Discounts') }}</p>
                            <p class="text-xs font-bold text-red-400">-{{ number_format($financialSummary->total_discounts ?? 0, 2) }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tables Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Top Products -->
        <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-700 flex items-center justify-between">
                <h3 class="font-bold text-slate-900 dark:text-white tracking-tight text-sm uppercase">{{ __('Top Performing Products') }}</h3>
                <span class="px-2 py-0.5 bg-slate-100 dark:bg-slate-700 rounded-lg text-[10px] font-black text-slate-500 uppercase tracking-wider">{{ __('Revenue') }}</span>
            </div>
            <div class="p-4">
                <div class="space-y-2">
                    @forelse($productInsights['top_products'] as $item)
                        <div class="flex items-center justify-between p-2 rounded-lg hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors group">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-primary-50 dark:bg-primary-900/30 rounded-lg flex items-center justify-center text-primary-600 dark:text-primary-400 font-bold text-xs">
                                    {{ $loop->iteration }}
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-slate-800 dark:text-slate-100 truncate max-w-[200px]">{{ $item->item_name }}</p>
                                    <p class="text-[10px] text-slate-500 dark:text-slate-400 font-bold uppercase tracking-widest">{{ $item->qty }} {{ __('units sold') }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-bold text-slate-900 dark:text-white">{{ $metrics['currency_symbol'] }}{{ number_format($item->revenue, 2) }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-center py-8 text-slate-400 text-sm">{{ __('No product data available.') }}</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Low Stock Alerts -->
        <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-700 flex items-center justify-between">
                <h3 class="font-bold text-slate-900 dark:text-white tracking-tight text-sm uppercase text-red-500">{{ __('Inventory Alerts') }}</h3>
                <span class="px-2 py-0.5 bg-red-50 dark:bg-red-900/30 rounded-lg text-[10px] font-black text-red-600 uppercase tracking-wider">{{ $productInsights['low_stock']->count() }} {{ __('Low Stock') }}</span>
            </div>
            <div class="p-4">
                <div class="space-y-2">
                    @forelse($productInsights['low_stock'] as $product)
                        <div class="flex items-center justify-between p-3 bg-red-50/50 dark:bg-red-900/10 rounded-xl border border-red-100 dark:border-red-900/30">
                            <div>
                                <p class="text-sm font-bold text-slate-800 dark:text-slate-100">{{ $product->name }}</p>
                                <p class="text-[10px] text-red-600 dark:text-red-400 font-bold uppercase tracking-widest mt-0.5">{{ __('Stock') }}: {{ $product->new_stock }}</p>
                            </div>
                            <a href="{{ route('user.products.edit', $product->id) }}" class="p-1.5 bg-white dark:bg-slate-800 text-red-600 rounded-lg shadow-sm hover:scale-110 transition-transform">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            </a>
                        </div>
                    @empty
                        <div class="flex flex-col items-center justify-center py-10">
                            <svg class="w-10 h-10 text-emerald-500/20 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">{{ __('Healthy Inventory') }}</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Shared Chart Configuration
        const isDark = document.documentElement.classList.contains('dark');
        const textColor = isDark ? '#94a3b8' : '#64748b';
        const gridColor = isDark ? 'rgba(255, 255, 255, 0.05)' : 'rgba(0, 0, 0, 0.05)';

        // Revenue Line Chart
        const revenueCtx = document.getElementById('revenueChart');
        if (revenueCtx) {
            const revenueLabels = {!! json_encode($revenueData->pluck('date')) !!};
            const revenueValues = {!! json_encode($revenueData->pluck('total')) !!};
            const gradient = revenueCtx.getContext('2d').createLinearGradient(0, 0, 0, 400);
            gradient.addColorStop(0, 'rgba(37, 99, 235, 0.2)');
            gradient.addColorStop(1, 'rgba(37, 99, 235, 0)');

            new Chart(revenueCtx, {
                type: 'line',
                data: {
                    labels: revenueLabels,
                    datasets: [{
                        label: '{{ __('Revenue') }}',
                        data: revenueValues,
                        borderColor: '#2563eb',
                        borderWidth: 3,
                        backgroundColor: gradient,
                        fill: true,
                        tension: 0.4,
                        pointRadius: 2,
                        pointHoverRadius: 5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { grid: { display: false }, ticks: { color: textColor, font: { size: 10 } } },
                        y: { grid: { color: gridColor }, ticks: { color: textColor, font: { size: 10 } } }
                    }
                }
            });
        }

        // Status Doughnut Chart
        const statusCtx = document.getElementById('statusChart');
        if (statusCtx) {
            const statusStats = {!! json_encode($invoiceStats['statuses']) !!};
            new Chart(statusCtx, {
                type: 'doughnut',
                data: {
                    labels: ['{{ __('Paid') }}', '{{ __('Pending') }}', '{{ __('Rejected') }}'],
                    datasets: [{
                        data: [
                            statusStats['paid'] || 0,
                            statusStats['pending'] || 0,
                            statusStats['rejected'] || 0
                        ],
                        backgroundColor: ['#10b981', '#f59e0b', '#ef4444'],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '75%',
                    plugins: {
                        legend: { position: 'bottom', labels: { color: textColor, font: { size: 10 }, usePointStyle: true } }
                    }
                }
            });
        }
    });
</script>
@endpush

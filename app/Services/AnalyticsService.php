<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Client;
use App\Models\InvoiceItem;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class AnalyticsService
{
    /**
     * Get high-level metrics for the dashboard.
     */
    public function getDashboardMetrics(User $user, array $filters = [])
    {
        $query = $user->invoices();
        $this->applyFilters($query, $filters); // Filter by invoice_date for counts

        $revenueQuery = $user->invoices()->where('status', 'paid');
        $this->applyFilters($revenueQuery, $filters, 'paid_at'); // Filter by paid_at for money

        $totalRevenue = $revenueQuery->sum('total');
        $totalInvoices = (clone $query)->count();
        $paidInvoices = (clone $query)->where('status', 'paid')->count();
        $pendingInvoices = (clone $query)->where('status', 'pending')->count();
        $overdueInvoices = (clone $query)->where('status', '!=', 'paid')
            ->where('due_date', '<', now()->toDateString())
            ->count();
        
        $totalCustomers = $user->clients()->count();

        // Calculate growth (Month-over-Month)
        $lastMonthRevenue = $user->invoices()
            ->where('status', 'paid')
            ->whereBetween('paid_at', [
                now()->subMonth()->startOfMonth(), 
                now()->subMonth()->endOfMonth()
            ])
            ->sum('total');

        $currentMonthRevenue = $user->invoices()
            ->where('status', 'paid')
            ->whereBetween('paid_at', [
                now()->startOfMonth(), 
                now()
            ])
            ->sum('total');

        $revenueGrowth = $this->calculateGrowth($lastMonthRevenue, $currentMonthRevenue);

        return [
            'total_revenue' => $totalRevenue,
            'total_invoices' => $totalInvoices,
            'paid_invoices' => $paidInvoices,
            'pending_invoices' => $pendingInvoices,
            'overdue_invoices' => $overdueInvoices,
            'total_customers' => $totalCustomers,
            'revenue_growth' => $revenueGrowth,
            'currency_symbol' => $user->invoices()->first()->currency_symbol ?? '$',
        ];
    }

    /**
     * Get revenue data for charts based on frequency.
     */
    public function getRevenueData(User $user, array $filters = [])
    {
        $query = $user->invoices()->where('status', 'paid');
        $this->applyFilters($query, $filters, 'paid_at');

        $period = $filters['period'] ?? 'monthly';

        if ($period === 'daily') {
            $data = $query->select(
                DB::raw('DATE(paid_at) as date'),
                DB::raw('SUM(total) as total')
            )
            ->groupBy('date')
            ->orderBy('date', 'ASC')
            ->get()
            ->map(function($item) {
                $item->date = Carbon::parse($item->date)->format('M d');
                return $item;
            });
        } elseif ($period === 'weekly') {
            $data = $query->select(
                DB::raw('YEARWEEK(paid_at) as week'),
                DB::raw('MIN(paid_at) as date'),
                DB::raw('SUM(total) as total')
            )
            ->groupBy('week')
            ->orderBy('week', 'ASC')
            ->get()
            ->map(function($item) {
                $item->date = 'Week ' . substr($item->week, 4) . ', ' . substr($item->week, 0, 4);
                return $item;
            });
        } elseif ($period === 'yearly') {
            $data = $query->select(
                DB::raw('YEAR(paid_at) as year'),
                DB::raw('SUM(total) as total')
            )
            ->groupBy('year')
            ->orderBy('year', 'ASC')
            ->get()
            ->map(function($item) {
                $item->date = $item->year;
                return $item;
            });
        } else { // default monthly
            $data = $query->select(
                DB::raw('YEAR(paid_at) as year'),
                DB::raw('MONTH(paid_at) as month'),
                DB::raw('SUM(total) as total')
            )
            ->groupBy('year', 'month')
            ->orderBy('year', 'ASC')
            ->orderBy('month', 'ASC')
            ->get()
            ->map(function($item) {
                $item->date = Carbon::create($item->year, $item->month, 1)->format('M Y');
                return $item;
            });
        }

        return $data;
    }

    /**
     * Get Invoice Status Distribution.
     */
    public function getInvoiceStats(User $user, array $filters = [])
    {
        $query = $user->invoices();
        $this->applyFilters($query, $filters);

        $counts = (clone $query)->select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get()
            ->pluck('count', 'status');

        $overdueCount = (clone $query)->where('status', '!=', 'paid')
            ->where('due_date', '<', now()->toDateString())
            ->count();

        // Avg Payment Time (Days)
        $avgPaymentTime = $user->invoices()
            ->where('status', 'paid')
            ->whereNotNull('paid_at')
            ->select(DB::raw('AVG(DATEDIFF(paid_at, invoice_date)) as avg_days'))
            ->first()
            ->avg_days ?? 0;

        return [
            'statuses' => $counts,
            'overdue' => $overdueCount,
            'avg_payment_days' => round($avgPaymentTime, 1),
        ];
    }

    /**
     * Get top customers by revenue.
     */
    public function getCustomerInsights(User $user, array $filters = [])
    {
        $query = Client::where('user_id', $user->id);
        
        $topCustomers = (clone $query)
            ->withSum(['invoices as revenue' => function($q) use ($filters) {
                $q->where('status', 'paid');
                if (!empty($filters['date_from'])) $q->where('paid_at', '>=', $filters['date_from']);
                if (!empty($filters['date_to'])) $q->where('paid_at', '<=', $filters['date_to']);
            }], 'total')
            ->orderBy('revenue', 'DESC')
            ->limit(5)
            ->get();

        $totalCustomers = (clone $query)->count();
        $activeCustomers = (clone $query)->whereHas('invoices', function($q) {
                $q->where('invoice_date', '>=', now()->subMonths(3));
            })->count();

        return [
            'top_customers' => $topCustomers,
            'total' => $totalCustomers,
            'active' => $activeCustomers,
            'inactive' => $totalCustomers - $activeCustomers,
        ];
    }

    /**
     * Get top products and stock movement.
     */
    public function getProductInsights(User $user, array $filters = [])
    {
        $itemsQuery = InvoiceItem::whereHas('product', function($q) use ($user) {
                $q->where('user_id', $user->id);
            });
        
        if (!empty($filters['date_from'])) {
            $itemsQuery->whereHas('invoice', function($q) use ($filters) {
                $q->where('invoice_date', '>=', $filters['date_from']);
            });
        }
        if (!empty($filters['date_to'])) {
            $itemsQuery->whereHas('invoice', function($q) use ($filters) {
                $q->where('invoice_date', '<=', $filters['date_to']);
            });
        }

        $topProducts = $itemsQuery
            ->select('product_id', 'item_name', DB::raw('SUM(quantity) as qty'), DB::raw('SUM(total_price) as revenue'))
            ->groupBy('product_id', 'item_name')
            ->orderBy('qty', 'DESC')
            ->limit(5)
            ->get();

        $lowStockItems = Product::where('user_id', $user->id)
            ->whereRaw('new_stock <= stock_alert')
            ->get();

        return [
            'top_products' => $topProducts,
            'low_stock' => $lowStockItems,
        ];
    }

    /**
     * Financial summary breakdown.
     */
    public function getFinancialSummary(User $user, array $filters = [])
    {
        $query = $user->invoices()->where('status', 'paid');
        $this->applyFilters($query, $filters, 'paid_at');

        $summary = $query->select(
            DB::raw('SUM(subtotal) as gross_revenue'),
            DB::raw('SUM(tax) as total_tax'),
            DB::raw('SUM(discount_amount) as total_discounts'),
            DB::raw('SUM(total) as net_revenue')
        )->first();

        return $summary;
    }

    private function applyFilters($query, array $filters, $dateColumn = 'invoice_date')
    {
        if (!empty($filters['date_from'])) {
            $query->where($dateColumn, '>=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $query->where($dateColumn, '<=', $filters['date_to']);
        }
        if (!empty($filters['client_id'])) {
            $query->where('client_id', $filters['client_id']);
        }
        if (!empty($filters['status']) && $filters['status'] !== 'all') {
            $query->where('status', $filters['status']);
        }
    }

    private function calculateGrowth($oldValue, $newValue)
    {
        if ($oldValue <= 0) {
            return $newValue > 0 ? 100 : 0;
        }
        return (($newValue - $oldValue) / $oldValue) * 100;
    }
}

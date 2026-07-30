<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Services\AnalyticsService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AnalyticsController extends Controller
{
    protected $analytics;

    public function __construct(AnalyticsService $analytics)
    {
        $this->analytics = $analytics;
    }

    /**
     * Display the main reports dashboard.
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $filters = array_merge([
            'date_from' => Carbon::now()->subDays(30)->toDateString(),
            'date_to' => Carbon::now()->toDateString(),
            'client_id' => null,
            'status' => 'all',
            'period' => 'monthly'
        ], $request->only(['date_from', 'date_to', 'client_id', 'status', 'period']));

        $metrics = $this->analytics->getDashboardMetrics($user, $filters);
        $revenueData = $this->analytics->getRevenueData($user, $filters);
        $invoiceStats = $this->analytics->getInvoiceStats($user, $filters);
        $customerInsights = $this->analytics->getCustomerInsights($user, $filters);
        $productInsights = $this->analytics->getProductInsights($user, $filters);
        $financialSummary = $this->analytics->getFinancialSummary($user, $filters);

        $clients = $user->clients()->orderBy('name')->get();

        return view('user.reports.index', compact(
            'metrics', 'revenueData', 'invoiceStats', 
            'customerInsights', 'productInsights', 'financialSummary',
            'clients', 'filters'
        ));
    }

    /**
     * API for fetching filtered analytics data (AJAX update).
     */
    public function apiData(Request $request)
    {
        $user = auth()->user();
        $filters = $request->all();

        $revenue = $this->analytics->getRevenueData($user, $filters);
        $invoiceStats = $this->analytics->getInvoiceStats($user, $filters);
        $metrics = $this->analytics->getDashboardMetrics($user, $filters);

        return response()->json([
            'metrics' => $metrics,
            'revenue' => $revenue,
            'invoiceStats' => $invoiceStats,
        ]);
    }
}

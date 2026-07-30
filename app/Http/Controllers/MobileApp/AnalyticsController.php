<?php

namespace App\Http\Controllers\MobileApp;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use App\Services\AnalyticsService;

class AnalyticsController extends Controller
{
    protected $analytics;

    public function __construct(AnalyticsService $analytics)
    {
        $this->analytics = $analytics;
    }
    /**
     * Get analytics reports for mobile.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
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
        
        return response()->json([
            'success' => true,
            'data' => [
                'metrics' => $metrics,
                'revenue_trend' => $revenueData,
                'invoice_stats' => $invoiceStats,
                'customer_insights' => $customerInsights,
                'product_insights' => $productInsights,
                'financial_summary' => $financialSummary,
                'filters' => $filters
            ]
        ]);
    }
}

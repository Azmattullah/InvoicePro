<?php

namespace App\Modules\DigitalProduct\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\DigitalProductOrder;
use App\Models\UserNotification;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Vendor-side: list all orders for this vendor's digital products.
     */
    public function index(Request $request)
    {
        $query = DigitalProductOrder::with('product')
            ->where('user_id', auth()->id())
            ->latest();

        $allowedStatuses = ['pending', 'paid', 'refunded', 'refund_requested'];
        if ($request->filled('status') && in_array($request->status, $allowedStatuses)) {
            $query->where('status', $request->status);
        }

        $orders = $query->paginate(20);
        $stats = [
            'total'             => DigitalProductOrder::where('user_id', auth()->id())->count(),
            'paid'              => DigitalProductOrder::where('user_id', auth()->id())->where('status', 'paid')->count(),
            'pending'           => DigitalProductOrder::where('user_id', auth()->id())->where('status', 'pending')->count(),
            'refunded'          => DigitalProductOrder::where('user_id', auth()->id())->where('status', 'refunded')->count(),
            'refund_requested'  => DigitalProductOrder::where('user_id', auth()->id())->where('status', 'refund_requested')->count(),
            'revenue'           => DigitalProductOrder::where('user_id', auth()->id())->where('status', 'paid')->sum('amount'),
        ];

        return view('DigitalProduct::customer.orders', compact('orders', 'stats'));
    }

    /**
     * Vendor-side: transactions view (paid orders only).
     */
    public function transactions()
    {
        $transactions = DigitalProductOrder::with('product')
            ->where('user_id', auth()->id())
            ->where('status', 'paid')
            ->latest()
            ->paginate(20);

        $totalRevenue = DigitalProductOrder::where('user_id', auth()->id())
            ->where('status', 'paid')
            ->sum('amount');

        return view('DigitalProduct::customer.transactions', compact('transactions', 'totalRevenue'));
    }

    /**
     * Vendor accepts a refund request → marks order as refunded.
     */
    public function acceptRefund(DigitalProductOrder $order)
    {
        if ($order->user_id != auth()->id()) abort(403);
        if ($order->status !== 'refund_requested') abort(422);

        $order->update(['status' => 'refunded']);

        return back()->with('success', __('Refund accepted. Order marked as refunded.'));
    }

    /**
     * Vendor denies a refund request → reverts order to paid.
     */
    public function denyRefund(DigitalProductOrder $order)
    {
        if ($order->user_id != auth()->id()) abort(403);
        if ($order->status !== 'refund_requested') abort(422);

        $order->update(['status' => 'paid']);

        return back()->with('success', __('Refund request denied. Order remains paid.'));
    }
}

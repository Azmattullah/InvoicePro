<?php

namespace App\Http\Controllers\MobileApp;

use App\Http\Controllers\Controller;
use App\Models\DigitalProductOrder;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $userId = auth()->id();
        $orders = DigitalProductOrder::with('product')
            ->where('user_id', $userId)
            ->latest()
            ->get();
            
        $stats = [
            'total' => $orders->count(),
            'paid' => $orders->where('status', 'paid')->count(),
            'pending' => $orders->where('status', 'pending')->count(),
            'refund_requests' => $orders->where('status', 'refund_requested')->count(),
            'refunded' => $orders->where('status', 'refunded')->count(),
            'revenue' => $orders->where('status', 'paid')->sum('amount'),
        ];
            
        return response()->json([
            'success' => true, 
            'data' => $orders,
            'stats' => $stats
        ]);
    }


    public function show($id)
    {
        $order = DigitalProductOrder::with(['product', 'vendor'])
            ->where('user_id', auth()->id())
            ->findOrFail($id);
            
        return response()->json(['success' => true, 'data' => $order]);
    }

    public function updateStatus(Request $request, $id)
    {
        $order = DigitalProductOrder::where('user_id', auth()->id())->findOrFail($id);
        $request->validate(['status' => 'required|string']);
        
        $order->update(['status' => $request->status]);
        
        return response()->json(['success' => true, 'data' => $order]);
    }
}

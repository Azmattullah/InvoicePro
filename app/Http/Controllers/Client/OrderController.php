<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Addon;
use App\Models\DigitalProductOrder;
use App\Models\UserNotification;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    private function addonActive(): bool
    {
        return Addon::where('name', 'DigitalProduct')->where('is_active', true)->exists();
    }

    public function index()
    {
        abort_unless($this->addonActive(), 404);

        $client = Auth::guard('client')->user();
        $orders = DigitalProductOrder::with('product')
            ->where('customer_email', $client->email)
            ->latest()
            ->paginate(10);

        return view('client.orders.index', compact('client', 'orders'));
    }

    public function show($hash)
    {
        abort_unless($this->addonActive(), 404);

        $client = Auth::guard('client')->user();
        $order = DigitalProductOrder::with(['product', 'vendor'])
            ->where('order_hash', $hash)
            ->where('customer_email', $client->email)
            ->firstOrFail();

        return view('client.orders.show', compact('client', 'order'));
    }

    /**
     * Client requests a refund on a paid order.
     */
    public function requestRefund($hash)
    {
        abort_unless($this->addonActive(), 404);
        $client = Auth::guard('client')->user();
        $order = DigitalProductOrder::with('product', 'vendor')
            ->where('order_hash', $hash)
            ->where('customer_email', $client->email)
            ->where('status', 'paid')
            ->firstOrFail();

        $order->update(['status' => 'refund_requested']);

        // Notify the vendor of the refund request
        UserNotification::create([
            'user_id' => $order->user_id,
            'title'   => __('Refund Request Received'),
            'message' => __(':name requested a refund for ":product" ($:amount)', [
                'name'    => $client->name,
                'product' => $order->product->title,
                'amount'  => number_format($order->amount, 2),
            ]),
            'type'    => 'refund',
            'link'    => route('user.digital-products.orders'),
            'is_read' => false,
        ]);

        return back()->with('success', __('Refund request submitted. The vendor will review it shortly.'));
    }
}

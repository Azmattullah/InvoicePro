<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\DigitalProduct;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function index()
    {
        $client = Auth::guard('client')->user();
        $vendor = $client->user;

        // Check if digital products enabled for vendor's plan
        $sub = $vendor->currentSubscription();
        if (!$sub || !$sub->plan->has_digital_products) {
            return redirect()->route('client.invoices.index')->with('error', __('Digital products are not available.'));
        }

        $products = DigitalProduct::where('user_id', $vendor->id)
            ->where('is_active', true)
            ->latest()
            ->get();

        return view('client.products.index', compact('client', 'vendor', 'products'));
    }
}

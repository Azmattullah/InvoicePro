<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\UserGateway;
use Illuminate\Http\Request;

class UserGatewayController extends Controller
{
    public function index()
    {
        return view('user.gateways.index', [
            'gateways' => auth()->user()->userGateways()->latest()->get()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:stripe,paypal,razorpay,sslcommerz,bank,paystack,flutterwave,mollie,instamojo,paddle,bkash,nagad,binance,crypto',
            'credentials' => 'required|array',
            'min_amount' => 'nullable|numeric|min:0',
            'max_amount' => 'nullable|numeric|min:0',
            'currency' => 'required|string|max:10',
        ]);

        auth()->user()->userGateways()->create($request->all());

        return back()->with('success', 'Payment gateway added successfully.');
    }

    public function update(Request $request, UserGateway $gateway)
    {
        if ($gateway->user_id != auth()->id()) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'credentials' => 'required|array',
            'min_amount' => 'nullable|numeric|min:0',
            'max_amount' => 'nullable|numeric|min:0',
            'currency' => 'required|string|max:10',
            'is_active' => 'required|boolean',
        ]);

        $gateway->update($request->all());

        return back()->with('success', 'Payment gateway updated successfully.');
    }

    public function destroy(UserGateway $gateway)
    {
        if ($gateway->user_id != auth()->id()) {
            abort(403);
        }

        $gateway->delete();

        return back()->with('success', 'Payment gateway deleted successfully.');
    }

    public function toggle(UserGateway $gateway)
    {
        if ($gateway->user_id != auth()->id()) {
            abort(403);
        }

        $gateway->update(['is_active' => !$gateway->is_active]);

        return back()->with('success', 'Gateway status updated.');
    }
}

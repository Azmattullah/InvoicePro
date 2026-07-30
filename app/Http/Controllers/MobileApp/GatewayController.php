<?php

namespace App\Http\Controllers\MobileApp;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\UserGateway;

class GatewayController extends Controller
{
    public function index()
    {
        $gateways = UserGateway::where('user_id', auth()->id())->get();
        return response()->json(['success' => true, 'data' => $gateways]);
    }

    public function toggle($id)
    {
        $gateway = UserGateway::where('user_id', auth()->id())->findOrFail($id);
        $gateway->status = !$gateway->status;
        $gateway->save();
        
        return response()->json(['success' => true, 'data' => $gateway]);
    }

    public function destroy($id)
    {
        $gateway = UserGateway::where('user_id', auth()->id())->findOrFail($id);
        $gateway->delete();
        return response()->json(['success' => true, 'message' => 'Gateway removed']);
    }
}

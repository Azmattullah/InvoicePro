<?php

namespace App\Http\Controllers\MobileApp;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ApiController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        return response()->json([
            'success' => true,
            'data' => [
                'api_key' => $user->api_key,
                'ip_whitelist' => $user->ip_whitelist,
                'webhook_url' => $user->webhook_url
            ]
        ]);
    }

    public function updateKey(Request $request)
    {
        $user = auth()->user();
        $user->update(['api_key' => Str::random(60)]);
        
        return response()->json([
            'success' => true,
            'message' => 'API key regenerated',
            'api_key' => $user->api_key
        ]);
    }

    public function updateSettings(Request $request)
    {
        $user = auth()->user();
        $user->update($request->only(['ip_whitelist', 'webhook_url']));
        
        return response()->json([
            'success' => true,
            'message' => 'API settings updated'
        ]);
    }
}

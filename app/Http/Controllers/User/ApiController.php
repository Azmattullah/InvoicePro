<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ApiController extends Controller
{
    public function index()
    {
        return view('user.api.index', [
            'user' => auth()->user()
        ]);
    }

    public function updateKey(Request $request)
    {
        $user = auth()->user();
        $user->update([
            'api_key' => Str::random(64)
        ]);

        return back()->with('success', __('API Key regenerated successfully.'));
    }

    public function updateSettings(Request $request)
    {
        $request->validate([
            'webhook_urls' => 'nullable|array',
            'webhook_urls.*' => 'nullable|url',
            'ip_whitelist' => 'nullable|array',
            'ip_whitelist.*' => 'nullable|string|max:45',
        ]);

        $data = [];

        if ($request->has('webhook_urls')) {
            $data['webhook_urls'] = array_values(array_unique(array_filter($request->webhook_urls ?? [])));
        }

        if ($request->has('ip_whitelist')) {
            $data['ip_whitelist'] = array_values(array_unique(array_filter($request->ip_whitelist ?? [])));
        }

        if (!empty($data)) {
            auth()->user()->update($data);
        }

        return back()->with('success', __('API security settings updated successfully.'));
    }
}

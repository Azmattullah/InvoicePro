<?php

namespace App\Http\Controllers\MobileApp;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Client;
use Illuminate\Support\Facades\Hash;

class ClientController extends Controller
{
    public function index()
    {
        $clients = auth()->user()->clients()->latest()->get();
        return response()->json(['success' => true, 'data' => $clients]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'nullable|email|max:150',
            'phone' => 'nullable|string|max:50',
            'company' => 'nullable|string|max:150',
            'address' => 'nullable|string'
        ]);

        $client = auth()->user()->clients()->create($request->all());

        if ($client->email) {
            try {
                event(new \App\Events\SendDynamicEmail($client->email, 'client_congrats', [
                    'client_name' => $client->name,
                    'user_name' => auth()->user()->name,
                ]));
            } catch (\Exception $e) {
                // Silently fail email on mobile if needed
            }
        }

        return response()->json(['success' => true, 'data' => $client], 201);
    }

    public function show($id)
    {
        $client = auth()->user()->clients()->findOrFail($id);
        return response()->json(['success' => true, 'data' => $client]);
    }

    public function update(Request $request, $id)
    {
        $client = auth()->user()->clients()->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'nullable|email|max:150',
            'phone' => 'nullable|string|max:50',
            'company' => 'nullable|string|max:150',
            'address' => 'nullable|string',
            'password' => 'nullable|string|min:8'
        ]);

        $data = $request->except('password');
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $client->update($data);
        return response()->json(['success' => true, 'data' => $client]);
    }

    public function destroy($id)
    {
        $client = auth()->user()->clients()->findOrFail($id);
        $client->delete();
        return response()->json(['success' => true, 'message' => 'Client deleted successfully']);
    }
}

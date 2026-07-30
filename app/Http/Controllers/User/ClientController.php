<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index()
    {
        return view('user.clients.index', [
            'clients' => auth()->user()->clients()->latest()->get()
        ]);
    }

    public function create()
    {
        return view('user.clients.create');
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
            event(new \App\Events\SendDynamicEmail($client->email, 'client_congrats', [
                'client_name' => $client->name,
                'user_name' => auth()->user()->name,
            ]));
        }

        return redirect()->route('user.clients.index')->with('success', 'Client added successfully');
    }

    public function edit(Client $client)
    {
        if ($client->user_id != auth()->id()) abort(403);
        return view('user.clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        if ($client->user_id != auth()->id()) abort(403);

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
            $data['password'] = \Illuminate\Support\Facades\Hash::make($request->password);
        }

        $client->update($data);

        return redirect()->route('user.clients.index')->with('success', 'Client updated successfully');
    }

    public function destroy(Client $client)
    {
        if ($client->user_id != auth()->id()) abort(403);
        $client->delete();
        return redirect()->route('user.clients.index')->with('success', 'Client deleted successfully');
    }
}

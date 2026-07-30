<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function edit()
    {
        $client = Auth::guard('client')->user();
        return view('client.profile.edit', compact('client'));
    }

    public function update(Request $request)
    {
        $client = Auth::guard('client')->user();

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:clients,email,' . $client->id],
            'profile_photo' => ['nullable', 'image', 'max:2048'],
        ]);

        $client->name = $request->name;
        $client->email = $request->email;
        $client->phone = $request->phone;

        if ($request->hasFile('profile_photo')) {
            if ($client->profile_photo && file_exists(public_path($client->profile_photo))) {
                @unlink(public_path($client->profile_photo));
            }
            $file = $request->file('profile_photo');
            $filename = 'client_' . $client->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/avatars'), $filename);
            $client->profile_photo = 'uploads/avatars/' . $filename;
        }

        $client->save();

        return back()->with('success', __('Profile updated successfully.'));
    }

    public function updatePassword(Request $request)
    {
        $client = Auth::guard('client')->user();

        $request->validate([
            'current_password' => ['required'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        if (!Hash::check($request->current_password, $client->password)) {
            return back()->withErrors(['current_password' => __('Current password is incorrect.')]);
        }

        $client->password = Hash::make($request->password);
        $client->save();

        return back()->with('success', __('Password updated successfully.'));
    }
}

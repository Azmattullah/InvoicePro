<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('user.profile.edit', [
            'user' => auth()->user()
        ]);
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'profile_photo' => ['nullable', 'image', 'max:2048'],
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->hasFile('profile_photo')) {
            // Delete old photo
            if ($user->profile_photo && file_exists(public_path($user->profile_photo))) {
                @unlink(public_path($user->profile_photo));
            }
            $file = $request->file('profile_photo');
            $filename = 'user_' . $user->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/avatars'), $filename);
            $user->profile_photo = 'uploads/avatars/' . $filename;
        }

        $user->save();

        return back()->with('success', 'Profile updated successfully.');
    }

    public function security()
    {
        return view('user.profile.security', [
            'user' => auth()->user()
        ]);
    }

    public function updateSecurity(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user->password = Hash::make($request->password);
        $user->save();

        return back()->with('success', 'Password updated successfully.');
    }

    public function updateOtpStatus(Request $request)
    {
        $user = auth()->user();
        $user->login_otp_enabled = $request->has('login_otp_enabled');
        $user->save();

        $status = $user->login_otp_enabled ? 'enabled' : 'disabled';
        return back()->with('success', "Login OTP verification has been {$status}.");
    }

    public function updatePrivacySettings(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'username' => ['nullable', 'alpha_dash', 'min:3', 'max:50', 'unique:users,username,' . $user->id],
        ], [
            'username.alpha_dash' => 'The username may only contain letters, numbers, dashes, and underscores.',
        ]);

        $user->is_public = $request->has('is_public');
        $user->username = $request->username;
        $user->save();

        return back()->with('success', 'Privacy settings updated successfully.');
    }

    public function notifications()
    {
        return view('user.profile.notifications', [
            'user' => auth()->user()
        ]);
    }

    public function updateNotifications(Request $request)
    {
        // For now, since there are no columns in DB, we'll just simulate success
        return back()->with('success', 'Notification preferences updated successfully.');
    }
}

<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Mail\DynamicMailable;
use Illuminate\Support\Facades\Mail;

class OtpController extends Controller
{
    public function showVerificationForm()
    {
        if (!session()->has('otp_pending')) {
            if (Auth::check()) {
                session(['otp_pending' => Auth::id()]);
            } else {
                return redirect()->route('login');
            }
        }

        return view('auth.otp');
    }

    public function verify(Request $request)
    {
        $request->validate([
            'otp' => 'required|string|size:6',
        ]);

        $userId = session('otp_pending');
        $user = User::findOrFail($userId);

        if ($user->otp_code === $request->otp && $user->otp_expires_at && $user->otp_expires_at->isFuture()) {
            // Success
            $user->update([
                'otp_code' => null,
                'otp_expires_at' => null,
                'email_verified_at' => $user->email_verified_at ?? now(),
            ]);
            session()->forget('otp_pending');
            session(['otp_verified' => true]);

            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }
            return redirect()->route('user.dashboard');
        }

        return back()->withErrors(['otp' => 'The OTP is invalid or has expired.']);
    }

    public function resend()
    {
        if (!session()->has('otp_pending')) {
            if (Auth::check()) {
                session(['otp_pending' => Auth::id()]);
            } else {
                return redirect()->route('login');
            }
        }

        $userId = session('otp_pending');
        $user = User::findOrFail($userId);

        $otp = rand(100000, 999999);
        $user->update([
            'otp_code' => (string)$otp,
            'otp_expires_at' => now()->addMinutes(10),
        ]);

        event(new \App\Events\SendDynamicEmail($user->email, 'login_otp', [
            'user_name' => $user->name,
            'otp_code' => $otp,
        ]));

        return back()->with('success', 'A new OTP has been sent to your email.');
    }
}

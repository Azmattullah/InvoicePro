<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            return $this->authenticated();
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return $this->authenticated();
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    protected function authenticated()
    {
        $user = Auth::user();
        
        if ($user->login_otp_enabled) {
            // Generate and send OTP
            $otp = rand(100000, 999999);
            $user->update([
                'otp_code' => (string)$otp,
                'otp_expires_at' => now()->addMinutes(10),
            ]);

            event(new \App\Events\SendDynamicEmail($user->email, 'login_otp', [
                'user_name' => $user->name,
                'otp_code' => $otp,
            ]));

            // Set session flag
            session(['otp_pending' => $user->id]);
            
            return redirect()->route('auth.otp.form');
        }

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('user.dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}

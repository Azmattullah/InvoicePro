<?php

namespace App\Http\Controllers\MobileApp;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Addon;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid credentials'
            ], 401);
        }

        if ($user->role !== 'user') {
            return response()->json([
                'success' => false,
                'message' => 'Access denied. Only merchants can login.'
            ], 403);
        }

        // Generate or get API Key (using your system's existing pattern)
        $apiKey = $user->api_key;
        if (!$apiKey) {
            $apiKey = bin2hex(random_bytes(32));
            $user->api_key = $apiKey;
            $user->save();
        }

        $photoExists = $user->profile_photo && file_exists(public_path('uploads/avatars/' . $user->profile_photo));
        
        $user->profile_photo_url = $photoExists 
            ? asset('uploads/avatars/' . $user->profile_photo) 
            : asset('assets/images/default-profile.png');
            
        $base64Image = null;
        if ($photoExists) {
            $photoPath = public_path('uploads/avatars/' . $user->profile_photo);
            $type = strtolower(pathinfo($photoPath, PATHINFO_EXTENSION));
            if ($type === 'jpg') $type = 'jpeg';
            $data = file_get_contents($photoPath);
            $base64Image = 'data:image/' . $type . ';base64,' . base64_encode($data);
        } else {
            $user->profile_photo_url = asset('assets/images/default-profile.png');
        }

        return response()->json([
            'success' => true,
            'api_key' => $apiKey,
            'email_verified' => $user->hasVerifiedEmail(),
            'digital_product_active' => Addon::where('name', 'DigitalProduct')->where('is_active', true)->exists(),
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'profile_photo_url' => $user->profile_photo_url,
                'base64_image' => $base64Image,
            ]
        ]);
    }

    public function resendVerificationEmail(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        
        $user = User::where('email', $request->email)->first();
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found'
            ], 404);
        }

        if ($user->hasVerifiedEmail()) {
            return response()->json([
                'success' => false,
                'message' => 'Email already verified'
            ], 400);
        }

        $user->sendEmailVerificationNotification();

        return response()->json([
            'success' => true,
            'message' => 'Verification link sent to your email'
        ]);
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user',
            'api_key' => bin2hex(random_bytes(32)),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Account created successfully',
            'api_key' => $user->api_key,
            'user' => $user
        ], 201);
    }

    public function forgotPassword(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        
        $status = \Illuminate\Support\Facades\Password::sendResetLink(
            $request->only('email')
        );

        return $status === \Illuminate\Support\Facades\Password::RESET_LINK_SENT
            ? response()->json(['success' => true, 'message' => __($status)])
            : response()->json(['success' => false, 'message' => __($status)], 422);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|confirmed|min:8',
        ]);

        $status = \Illuminate\Support\Facades\Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => \Illuminate\Support\Facades\Hash::make($password)
                ])->setRememberToken(\Illuminate\Support\Str::random(60));

                $user->save();

                event(new \Illuminate\Auth\Events\PasswordReset($user));
            }
        );

        return $status === \Illuminate\Support\Facades\Password::PASSWORD_RESET
            ? response()->json(['success' => true, 'message' => __($status)])
            : response()->json(['success' => false, 'message' => __($status)], 422);
    }

    public function logout(Request $request)
    {
        return response()->json([
            'success' => true,
            'message' => 'Logged out successfully'
        ]);
    }
}

<?php

namespace App\Http\Controllers\MobileApp;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Log;

class ProfileController extends Controller
{
    public function show()
    {
        $user = auth()->user();
        
        // Handle path robustly: check if it already contains the prefix
        $photoName = $user->profile_photo;
        if (strpos($photoName, 'uploads/avatars/') === 0) {
            $photoName = str_replace('uploads/avatars/', '', $photoName);
        }
        
        $photoPath = public_path('uploads/avatars/' . $photoName);
        $photoExists = !empty($photoName) && file_exists($photoPath);
        
        if ($photoExists) {
            $user->profile_photo_url = asset('uploads/avatars/' . $photoName) . '?t=' . time();
            $type = strtolower(pathinfo($photoPath, PATHINFO_EXTENSION));
            if ($type === 'jpg') $type = 'jpeg';
            $data = file_get_contents($photoPath);
            $user->base64_image = 'data:image/' . $type . ';base64,' . base64_encode($data);
        } else {
            $user->base64_image = null;
            $user->profile_photo_url = asset('assets/images/default-profile.png');
        }

        return response()->json([
            'success' => true,
            'data' => $user
        ]);
    }

    public function getPhoto()
    {
        $user = auth()->user();
        
        $photoName = $user->profile_photo;
        if (strpos($photoName, 'uploads/avatars/') === 0) {
            $photoName = str_replace('uploads/avatars/', '', $photoName);
        }
        
        $photoPath = public_path('uploads/avatars/' . $photoName);
        $photoExists = !empty($photoName) && file_exists($photoPath);
        
        $profile_photo_url = $photoExists 
            ? asset('uploads/avatars/' . $photoName) . '?t=' . time()
            : asset('assets/images/default-profile.png');
            
        $base64_image = null;
        if ($photoExists) {
            $type = strtolower(pathinfo($photoPath, PATHINFO_EXTENSION));
            if ($type === 'jpg') $type = 'jpeg';
            $data = file_get_contents($photoPath);
            $base64_image = 'data:image/' . $type . ';base64,' . base64_encode($data);
        }

        return response()->json([
            'success' => true,
            'profile_photo_url' => $profile_photo_url,
            'base64_image' => $base64_image
        ]);
    }

    public function update(Request $request)
    {
        $user = auth()->user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'profile_photo_base64' => 'nullable|string',
        ]);

        $data = $request->only(['name', 'email']);

        // Handle Base64 Upload (Preferred for Mobile)
        if ($request->filled('profile_photo_base64')) {
            Log::info('Profile photo base64 received for user: ' . $user->id);
            try {
                $base64Data = $request->profile_photo_base64;
                if (preg_match('/^data:image\/(\w+);base64,/', $base64Data, $type)) {
                    $base64Data = substr($base64Data, strpos($base64Data, ',') + 1);
                    $type = strtolower($type[1]); // jpg, png, etc

                    if (!in_array($type, ['jpg', 'jpeg', 'gif', 'png', 'webp'])) {
                        throw new \Exception('invalid image type');
                    }
                    $base64Data = base64_decode($base64Data);

                    if ($base64Data === false) {
                        throw new \Exception('base64_decode failed');
                    }
                } else {
                    throw new \Exception('did not match data URI with image data');
                }

                $filename = 'user_' . $user->id . '_' . time() . '.' . $type;
                
                // Cleanup old photo
                $oldPhoto = $user->profile_photo;
                if ($oldPhoto && strpos($oldPhoto, 'uploads/avatars/') === 0) {
                    $oldPhoto = str_replace('uploads/avatars/', '', $oldPhoto);
                }
                if ($oldPhoto && file_exists(public_path('uploads/avatars/' . $oldPhoto))) {
                    @unlink(public_path('uploads/avatars/' . $oldPhoto));
                }

                file_put_contents(public_path('uploads/avatars/' . $filename), $base64Data);
                $data['profile_photo'] = 'uploads/avatars/' . $filename;
                Log::info('Profile photo saved from base64 as: ' . $data['profile_photo']);
            } catch (\Exception $e) {
                Log::error('Base64 upload error: ' . $e->getMessage());
                return response()->json(['success' => false, 'message' => 'Failed to process image: ' . $e->getMessage()], 422);
            }
        } 
        // Fallback to traditional file upload
        elseif ($request->hasFile('profile_photo')) {
            Log::info('Profile photo file received for user: ' . $user->id);
            $oldPhoto = $user->profile_photo;
            if ($oldPhoto && strpos($oldPhoto, 'uploads/avatars/') === 0) {
                $oldPhoto = str_replace('uploads/avatars/', '', $oldPhoto);
            }
            if ($oldPhoto && file_exists(public_path('uploads/avatars/' . $oldPhoto))) {
                @unlink(public_path('uploads/avatars/' . $oldPhoto));
            }

            $image = $request->file('profile_photo');
            $name = 'user_' . $user->id . '_' . time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/avatars'), $name);
            $data['profile_photo'] = 'uploads/avatars/' . $name;
        }

        $user->update($data);
        
        // Return fresh data with base64 using existing show() logic
        return $this->show();
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|current_password',
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        auth()->user()->update([
            'password' => Hash::make($request->password)
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Password updated successfully'
        ]);
    }
}

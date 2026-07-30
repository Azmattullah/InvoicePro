<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class PublicProfileController extends Controller
{
    public function show($username)
    {
        $user = User::where('username', $username)
            ->where('is_public', true)
            ->where('is_active', true)
            ->firstOrFail();

        return view('public.profile', [
            'user' => $user
        ]);
    }
}

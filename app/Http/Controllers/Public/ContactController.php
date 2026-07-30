<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Models\Setting;

use App\Models\Contact;

class ContactController extends Controller
{
    public function show()
    {
        return view('public.contact');
    }

    public function submit(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'message' => 'required|string',
        ]);

        // Check if there's already a pending request from this email
        $existingPending = Contact::where('email', $request->email)
            ->where('status', 'pending')
            ->first();

        if ($existingPending) {
            return back()->withInput()->with('error', 'You already have a pending contact request. Please wait for us to get back to you!');
        }

        Contact::create([
            'name' => $request->name,
            'email' => $request->email,
            'message' => $request->message,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Thank you for your message! Our team will get back to you shortly.');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class TelegramController extends Controller
{
    public function edit()
    {
        return view('admin.settings.telegram');
    }

    public function update(Request $request)
    {
        $data = $request->only('telegram_token', 'telegram_enabled');

        foreach ($data as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        return back()->with('success', 'Telegram settings updated');
    }
}

<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class TelegramService
{
    public function send($chatId, $message)
    {
        if (!setting('telegram_enabled')) return;

        Http::post("https://api.telegram.org/bot".setting('telegram_token')."/sendMessage",[
            'chat_id'=>$chatId,
            'text'=>$message
        ]);
    }
}


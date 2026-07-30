<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        Setting::updateOrCreate(['key' => 'telegram_enabled'], ['value' => '0']);
        Setting::updateOrCreate(['key' => 'telegram_token'], ['value' => '']);
    }
}

<?php

use App\Models\Setting;

if (!function_exists('setting')) {
    function setting($key, $default = null)
    {
        static $settings;

        if (!$settings) {
            try {
                $settings = Setting::pluck('value', 'key')->toArray();
            } catch (\Exception $e) {
                return $default;
            }
        }

        return $settings[$key] ?? $default;
    }
}

if (!function_exists('format_date')) {
    function format_date($date)
    {
        if (!$date) return '-';
        $format = setting('date_format', 'Y-m-d');
        return \Carbon\Carbon::parse($date)->format($format);
    }
}

if (!function_exists('format_amount')) {
    function format_amount($amount)
    {
        $decimals = (int) setting('decimal_format', 2);
        $currency = setting('currency_symbol', '$');
        return $currency . number_format((float) $amount, $decimals);
    }
}

<?php

use Illuminate\Support\Facades\Route;

Route::get('lang/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'es', 'fr', 'pt'])) {
        session()->put('locale', $locale);
    }
    return redirect()->back();
})->name('lang.switch');

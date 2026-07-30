<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class LanguageController extends Controller
{
    public function switch(string $locale)
    {
        $langPath = base_path('app/Modules/CurrencyLangueage/Resources/lang/' . $locale . '.json');
        
        if (file_exists($langPath)) {
            session()->put('locale', $locale);
            \Illuminate\Support\Facades\App::setLocale($locale);
        }

        return redirect()->back();
    }
}

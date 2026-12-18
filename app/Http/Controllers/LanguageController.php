<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\App;

class LanguageController extends Controller
{
    public function setLocale(string $locale): RedirectResponse {        
        if(in_array($locale, config('app.available_locales'))) {
            session()->put('lang', $locale);
        } else {
            session()->put('lang', 'en');
        }

        return to_route('idea.index');
    }
}

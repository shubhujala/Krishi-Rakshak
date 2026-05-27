<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LanguageController extends Controller
{
    public function switchLang($lang)
    {
        $allowed = ['en', 'hi', 'pa'];
        if (in_array($lang, $allowed)) {
            session(['locale' => $lang]);
            app()->setLocale($lang);
        }
        return redirect()->back();
    }
}

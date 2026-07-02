<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;

class LanguageController extends Controller
{
    /**
     * Switch application language locale.
     */
    public function switch(string $locale): RedirectResponse
    {
        if (in_array($locale, ['es', 'en'])) {
            session()->put('locale', $locale);
        }

        return redirect()->back();
    }
}

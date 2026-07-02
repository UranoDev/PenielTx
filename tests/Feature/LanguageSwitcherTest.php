<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class LanguageSwitcherTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test switching the application language to English.
     */
    public function test_can_switch_language_to_english(): void
    {
        // 1. Visit the home page, locale should be default (en or es, depending on setting, fallback is en)
        $response = $this->get('/');
        $response->assertStatus(200);

        // 2. Access the switcher route for English
        $response = $this->get(route('lang.switch', ['locale' => 'en']));
        
        // Should redirect back
        $response->assertStatus(302);
        
        // Session should have locale => 'en'
        $response->assertSessionHas('locale', 'en');
    }

    /**
     * Test switching the language actually changes the application locale on subsequent requests.
     */
    public function test_middleware_applies_selected_locale_from_session(): void
    {
        // Set 'en' in the session and request home page
        $response = $this->withSession(['locale' => 'en'])->get('/');
        $response->assertStatus(200);

        // Assert that the app locale has been set to 'en' during the request
        $this->assertEquals('en', app()->getLocale());

        // Set 'es' in the session and request home
        $response = $this->withSession(['locale' => 'es'])->get('/');
        $response->assertStatus(200);

        $this->assertEquals('es', app()->getLocale());
    }

    /**
     * Test that invalid locales are ignored.
     */
    public function test_invalid_locales_are_ignored(): void
    {
        // Switch to an invalid locale
        $response = $this->get(route('lang.switch', ['locale' => 'fr']));
        $response->assertStatus(302);
        
        // Session should not have 'fr' as a valid locale
        $response->assertSessionMissing('locale');
    }
}

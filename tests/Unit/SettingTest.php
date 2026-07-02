<?php

namespace Tests\Unit;

use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class SettingTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that we can set and get setting values using the Eloquent model.
     */
    public function test_setting_can_be_created_and_retrieved_via_model(): void
    {
        Setting::set('site.name', 'Peniel Tequis');

        $this->assertEquals('Peniel Tequis', Setting::get('site.name'));
        $this->assertTrue(Cache::has('settings.site.name'));
    }

    /**
     * Test that we can use the global setting() helper function to read/write values.
     */
    public function test_setting_helper_can_get_and_set_values(): void
    {
        // Set values using array
        setting(['brand.email' => 'contacto@peniel.org']);

        // Read value
        $this->assertEquals('contacto@peniel.org', setting('brand.email'));

        // Read with default fallback
        $this->assertEquals('fallback_val', setting('non.existent', 'fallback_val'));
    }

    /**
     * Test that values are dynamically cast according to their types.
     */
    public function test_setting_values_are_correctly_cast(): void
    {
        // Create settings with different types
        Setting::create([
            'key' => 'feature.enabled',
            'value' => 'false',
            'type' => 'boolean',
            'group' => 'general',
        ]);

        Setting::create([
            'key' => 'site.page_limit',
            'value' => '15',
            'type' => 'integer',
            'group' => 'general',
        ]);

        Setting::create([
            'key' => 'site.socials',
            'value' => json_encode(['facebook' => 'fb_link', 'instagram' => 'ig_link']),
            'type' => 'json',
            'group' => 'general',
        ]);

        // Verify casting
        $this->assertFalse(setting('feature.enabled'));
        $this->assertIsBool(setting('feature.enabled'));

        $this->assertEquals(15, setting('site.page_limit'));
        $this->assertIsInt(setting('site.page_limit'));

        $socials = setting('site.socials');
        $this->assertIsArray($socials);
        $this->assertEquals('fb_link', $socials['facebook']);
    }

    /**
     * Test that caching operates properly and updates on write.
     */
    public function test_setting_cache_is_cleared_on_write(): void
    {
        setting(['test.cache' => 'initial']);

        $this->assertEquals('initial', setting('test.cache'));

        // Update value
        setting(['test.cache' => 'updated']);

        // Cache must have been updated or cleared
        $this->assertEquals('updated', setting('test.cache'));
    }
}

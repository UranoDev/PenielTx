<?php

namespace Tests\Feature\Dashboard;

use App\Models\Setting;
use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;
use Database\Seeders\SettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SettingsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Seed roles, permissions, and base settings
        $this->seed(RoleAndPermissionSeeder::class);
        $this->seed(SettingsSeeder::class);
    }

    /**
     * Test that an admin can access the settings page.
     */
    public function test_admin_can_access_settings_page(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('Admin');

        $response = $this->actingAs($admin)->get(route('dashboard.settings.index'));

        $response->assertStatus(200);
        $response->assertSee('Ajustes de Marca');
        $response->assertSee('Iglesia Cristiana Peniel Tequisquiapan');
    }

    /**
     * Test that a non-admin cannot access the settings page.
     */
    public function test_non_admin_cannot_access_settings_page(): void
    {
        $editor = User::factory()->create();
        $editor->assignRole('Editor');

        $response = $this->actingAs($editor)->get(route('dashboard.settings.index'));

        $response->assertStatus(403);
    }

    /**
     * Test that an admin can update site settings including file uploads.
     */
    public function test_admin_can_update_settings(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create();
        $admin->assignRole('Admin');

        // Prime cache
        $this->assertEquals('Iglesia Cristiana Peniel Tequisquiapan', setting('site_name'));

        $logoFile = UploadedFile::fake()->image('logo.png');
        $faviconFile = UploadedFile::fake()->image('favicon.png');
        $heroFile = UploadedFile::fake()->image('hero.jpg');

        $response = $this->actingAs($admin)->put(route('dashboard.settings.update'), [
            'site_name' => 'Nueva Iglesia Peniel',
            'site_name_short' => 'Peniel',
            'site_location_short' => 'Tequisquiapan',
            'whatsapp_number' => '52123456789',
            'office_address' => 'Nueva Dirección #123',
            'office_email' => 'nueva@peniel.org',
            'office_phone' => '+52 414 999 8888',
            'facebook_url' => 'https://facebook.com/nueva',
            'instagram_url' => 'https://instagram.com/nueva',
            'youtube_url' => 'https://youtube.com/nueva',
            'hero_title' => 'Nuevo Título Hero',
            'hero_subtitle' => 'Nuevo Subtítulo',
            'hero_cta_text' => 'Comenzar',
            'hero_cta_link' => '/contacto',
            'google_maps_api_key' => 'MAPS_KEY_NEW',
            'youtube_api_key' => 'YOUTUBE_KEY_NEW',
            'stripe_public_key' => 'STRIPE_PUB_NEW',
            'stripe_secret_key' => 'STRIPE_SEC_NEW',
            'site_logo' => $logoFile,
            'site_favicon' => $faviconFile,
            'hero_image' => $heroFile,
        ]);

        $response->assertRedirect(route('dashboard.settings.index'));

        // Check DB was updated
        $this->assertEquals('Nueva Iglesia Peniel', Setting::where('key', 'site_name')->value('value'));
        $this->assertEquals('MAPS_KEY_NEW', Setting::where('key', 'google_maps_api_key')->value('value'));

        // Check cache was cleared and reflects updated value
        $this->assertEquals('Nueva Iglesia Peniel', setting('site_name'));

        // Check files were stored
        $updatedLogo = Setting::where('key', 'site_logo')->value('value');
        $this->assertNotEmpty($updatedLogo);
        Storage::disk('public')->assertExists(str_replace('/storage/', '', $updatedLogo));

        $updatedFavicon = Setting::where('key', 'site_favicon')->value('value');
        $this->assertNotEmpty($updatedFavicon);
        Storage::disk('public')->assertExists(str_replace('/storage/', '', $updatedFavicon));

        $updatedHero = Setting::where('key', 'hero_image')->value('value');
        $this->assertNotEmpty($updatedHero);
        Storage::disk('public')->assertExists(str_replace('/storage/', '', $updatedHero));
    }
}

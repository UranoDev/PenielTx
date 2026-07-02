<?php

namespace Tests\Feature\Dashboard;

use App\Models\Sermon;
use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;
use Database\Seeders\SettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SermonCrudTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $editor;

    protected User $servidor;

    protected User $normalUser;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed roles, permissions, and settings
        $this->seed(RoleAndPermissionSeeder::class);
        $this->seed(SettingsSeeder::class);

        // Create users with different roles
        $this->admin = User::factory()->create();
        $this->admin->assignRole('Admin');

        $this->editor = User::factory()->create();
        $this->editor->assignRole('Editor');

        $this->servidor = User::factory()->create();
        $this->servidor->assignRole('Servidor');

        $this->normalUser = User::factory()->create(); // No role
    }

    /**
     * Test authorized users can see sermons list.
     */
    public function test_authorized_users_can_view_sermons_index(): void
    {
        $sermon = Sermon::factory()->create([
            'title' => 'Caminando con Fe en la Tormenta',
            'speaker' => 'Pr. Esteban Martínez',
        ]);

        // Editor has 'manage sermons' permission
        $response = $this->actingAs($this->editor)->get(route('dashboard.sermons.index'));
        $response->assertStatus(200);
        $response->assertSee('Caminando con Fe en la Tormenta');

        // Admin has 'manage sermons' permission
        $response = $this->actingAs($this->admin)->get(route('dashboard.sermons.index'));
        $response->assertStatus(200);
        $response->assertSee('Caminando con Fe en la Tormenta');
    }

    /**
     * Test unauthorized users cannot see sermons list.
     */
    public function test_unauthorized_users_cannot_view_sermons_index(): void
    {
        // Servidor does NOT have 'manage sermons' permission
        $response = $this->actingAs($this->servidor)->get(route('dashboard.sermons.index'));
        $response->assertStatus(403);

        // Normal user has no role/permission
        $response = $this->actingAs($this->normalUser)->get(route('dashboard.sermons.index'));
        $response->assertStatus(403);

        // Guest
        $response = $this->get(route('dashboard.sermons.index'));
        $this->assertTrue($response->status() === 302 || $response->status() === 403);
    }

    /**
     * Test we can load the create page.
     */
    public function test_can_load_create_sermon_page(): void
    {
        $response = $this->actingAs($this->editor)->get(route('dashboard.sermons.create'));
        $response->assertStatus(200);
    }

    /**
     * Test a sermon can be created successfully with valid inputs and YouTube link parsing.
     */
    public function test_sermon_can_be_created_with_youtube_link_parsing(): void
    {
        $data = [
            'title' => 'El Valor Supremo de la Gracia',
            'description' => 'Un mensaje glorioso.',
            'youtube_video_id' => 'https://www.youtube.com/watch?v=78_8g21V_H8',
            'preached_at' => '2026-06-14',
            'passage' => 'Efesios 2:1-10',
            'series' => 'Doctrinas',
            'speaker' => 'Pr. Esteban Martínez',
            'is_active' => '1',
        ];

        $response = $this->actingAs($this->editor)->post(route('dashboard.sermons.store'), $data);

        $response->assertRedirect(route('dashboard.sermons.index'));

        $this->assertDatabaseHas('sermons', [
            'title' => 'El Valor Supremo de la Gracia',
            'description' => 'Un mensaje glorioso.',
            'youtube_video_id' => '78_8g21V_H8', // Parsed successfully!
            'passage' => 'Efesios 2:1-10',
            'series' => 'Doctrinas',
            'speaker' => 'Pr. Esteban Martínez',
            'is_active' => true,
        ]);

        $sermon = Sermon::where('title', 'El Valor Supremo de la Gracia')->first();
        $this->assertNotNull($sermon);
        $this->assertEquals('2026-06-14', $sermon->preached_at->format('Y-m-d'));
    }

    /**
     * Test a sermon can be edited.
     */
    public function test_sermon_can_be_updated(): void
    {
        $sermon = Sermon::factory()->create([
            'title' => 'Old Title',
            'youtube_video_id' => 'dQw4w9WgXcQ',
        ]);

        $data = [
            'title' => 'New Title',
            'description' => 'New Description',
            'youtube_video_id' => 'https://youtu.be/m4jDszF9nfc',
            'preached_at' => '2026-06-07',
            'passage' => 'Deuteronomio 6:4-9',
            'series' => 'Familia',
            'speaker' => 'Pr. Carlos Ortega',
            'is_active' => '0',
        ];

        $response = $this->actingAs($this->editor)->put(route('dashboard.sermons.update', $sermon), $data);

        $response->assertRedirect(route('dashboard.sermons.index'));

        $this->assertDatabaseHas('sermons', [
            'id' => $sermon->id,
            'title' => 'New Title',
            'youtube_video_id' => 'm4jDszF9nfc', // Parsed successfully from short link!
            'is_active' => false,
        ]);

        $sermon->refresh();
        $this->assertEquals('2026-06-07', $sermon->preached_at->format('Y-m-d'));
    }
}

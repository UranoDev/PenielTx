<?php

namespace Tests\Feature\Dashboard;

use App\Models\Location;
use App\Models\Ministry;
use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;
use Database\Seeders\SettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MinistryCrudTest extends TestCase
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
     * Test authorized users can see ministries list.
     */
    public function test_authorized_users_can_view_ministries_index(): void
    {
        $ministry = Ministry::factory()->create([
            'name' => 'Ministerio de Intercesión',
            'schedule_text' => 'los lunes a las 18:00',
        ]);

        // Editor
        $response = $this->actingAs($this->editor)->get(route('dashboard.ministries.index'));
        $response->assertStatus(200);
        $response->assertSee('Ministerio de Intercesión');

        // Admin
        $response = $this->actingAs($this->admin)->get(route('dashboard.ministries.index'));
        $response->assertStatus(200);
        $response->assertSee('Ministerio de Intercesión');

        // Servidor (has 'manage ministries' permission)
        $response = $this->actingAs($this->servidor)->get(route('dashboard.ministries.index'));
        $response->assertStatus(200);
        $response->assertSee('Ministerio de Intercesión');
    }

    /**
     * Test unauthorized users cannot see ministries list.
     */
    public function test_unauthorized_users_cannot_view_ministries_index(): void
    {
        // Normal user has no role/permission
        $response = $this->actingAs($this->normalUser)->get(route('dashboard.ministries.index'));
        $response->assertStatus(403);

        // Guest
        $response = $this->get(route('dashboard.ministries.index'));
        $this->assertTrue($response->status() === 302 || $response->status() === 403);
    }

    /**
     * Test we can load the create page.
     */
    public function test_can_load_create_ministry_page(): void
    {
        $response = $this->actingAs($this->editor)->get(route('dashboard.ministries.create'));
        $response->assertStatus(200);
    }

    /**
     * Test a ministry can be created successfully with valid inputs.
     */
    public function test_ministry_can_be_created(): void
    {
        Storage::fake('public');

        $location = Location::factory()->create();
        $image = UploadedFile::fake()->image('ministry.jpg');

        $data = [
            'name' => 'Peniel Jóvenes Renovado',
            'description' => 'Un espacio para todos los adolescentes.',
            'location_id' => $location->id,
            'schedule_text' => 'todos los sábados a las 17:00',
            'image' => $image,
            'is_active' => '1',
        ];

        $response = $this->actingAs($this->editor)->post(route('dashboard.ministries.store'), $data);

        $response->assertRedirect(route('dashboard.ministries.index'));

        $this->assertDatabaseHas('ministries', [
            'name' => 'Peniel Jóvenes Renovado',
            'location_id' => $location->id,
            'schedule_text' => 'todos los sábados a las 17:00',
            'is_active' => true,
        ]);

        $ministry = Ministry::where('name', 'Peniel Jóvenes Renovado')->first();
        $this->assertNotNull($ministry->image_path);

        $storedPath = str_replace('/storage/', '', $ministry->image_path);
        Storage::disk('public')->assertExists($storedPath);
    }

    /**
     * Test creating a ministry with optional fields omitted (like location).
     */
    public function test_ministry_can_be_created_without_location_and_image(): void
    {
        $data = [
            'name' => 'Célula Norte',
            'description' => 'Reunión en hogares en el norte.',
            'location_id' => null, // Opcional
            'schedule_text' => 'los miércoles a las 19:30',
            'is_active' => '1',
        ];

        $response = $this->actingAs($this->editor)->post(route('dashboard.ministries.store'), $data);

        $response->assertRedirect(route('dashboard.ministries.index'));

        $this->assertDatabaseHas('ministries', [
            'name' => 'Célula Norte',
            'location_id' => null,
            'schedule_text' => 'los miércoles a las 19:30',
        ]);
    }

    /**
     * Test validation failure during creation.
     */
    public function test_ministry_creation_fails_validation(): void
    {
        $data = [
            'name' => '',
            'location_id' => 9999, // Non existent
            'schedule_text' => '', // Empty
        ];

        $response = $this->actingAs($this->editor)->post(route('dashboard.ministries.store'), $data);
        $response->assertSessionHasErrors(['name', 'location_id', 'schedule_text']);
    }

    /**
     * Test we can load the edit page.
     */
    public function test_can_load_edit_ministry_page(): void
    {
        $ministry = Ministry::factory()->create();

        $response = $this->actingAs($this->editor)->get(route('dashboard.ministries.edit', $ministry));
        $response->assertStatus(200);
        $response->assertSee($ministry->name);
    }

    /**
     * Test a ministry can be updated successfully.
     */
    public function test_ministry_can_be_updated(): void
    {
        Storage::fake('public');

        $location = Location::factory()->create();

        $ministry = Ministry::factory()->create([
            'name' => 'Kids Antiguo',
            'location_id' => null,
            'schedule_text' => 'domingo 10am',
        ]);

        $newImage = UploadedFile::fake()->image('new-kids.jpg');

        $data = [
            'name' => 'Peniel Kids Renovado',
            'description' => 'Un ministerio de niños divertido.',
            'location_id' => $location->id,
            'schedule_text' => 'todos los domingos a las 10:00',
            'image' => $newImage,
            'is_active' => '0',
        ];

        $response = $this->actingAs($this->editor)->put(route('dashboard.ministries.update', $ministry), $data);

        $response->assertRedirect(route('dashboard.ministries.index'));

        $ministry->refresh();
        $this->assertEquals('Peniel Kids Renovado', $ministry->name);
        $this->assertEquals('Un ministerio de niños divertido.', $ministry->description);
        $this->assertEquals($location->id, $ministry->location_id);
        $this->assertEquals('todos los domingos a las 10:00', $ministry->schedule_text);
        $this->assertFalse($ministry->is_active);

        $storedPath = str_replace('/storage/', '', $ministry->image_path);
        Storage::disk('public')->assertExists($storedPath);
    }
}

<?php

namespace Tests\Feature\Dashboard;

use App\Models\Location;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;
use Database\Seeders\SettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ServiceCrudTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $editor;

    protected User $servidor;

    protected User $normalUser;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed roles and permissions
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
     * Test authorized users can see services list.
     */
    public function test_authorized_users_can_view_services_index(): void
    {
        $location = Location::factory()->create();
        $service = Service::factory()->create([
            'name' => 'Servicio Matutino Especial',
            'location_id' => $location->id,
        ]);

        // Editor
        $response = $this->actingAs($this->editor)->get(route('dashboard.services.index'));
        $response->assertStatus(200);
        $response->assertSee('Servicio Matutino Especial');

        // Admin
        $response = $this->actingAs($this->admin)->get(route('dashboard.services.index'));
        $response->assertStatus(200);
        $response->assertSee('Servicio Matutino Especial');

        // Servidor (has 'manage services' permission)
        $response = $this->actingAs($this->servidor)->get(route('dashboard.services.index'));
        $response->assertStatus(200);
        $response->assertSee('Servicio Matutino Especial');
    }

    /**
     * Test unauthorized users cannot see services list.
     */
    public function test_unauthorized_users_cannot_view_services_index(): void
    {
        // Normal user has no role/permission
        $response = $this->actingAs($this->normalUser)->get(route('dashboard.services.index'));
        $response->assertStatus(403);

        // Guest
        $response = $this->get(route('dashboard.services.index'));
        $this->assertTrue($response->status() === 302 || $response->status() === 403);
    }

    /**
     * Test we can load the create page.
     */
    public function test_can_load_create_service_page(): void
    {
        $response = $this->actingAs($this->editor)->get(route('dashboard.services.create'));
        $response->assertStatus(200);
    }

    /**
     * Test a service can be created successfully with valid inputs.
     */
    public function test_service_can_be_created(): void
    {
        Storage::fake('public');

        $location = Location::factory()->create();
        $image = UploadedFile::fake()->image('service.jpg');

        $data = [
            'name' => 'Nuevo Servicio Increible',
            'description' => 'Un servicio para toda la comunidad.',
            'location_id' => $location->id,
            'schedule_days' => ['Sunday', 'Wednesday'],
            'schedule_time' => '10:00',
            'schedule_end_time' => '12:00',
            'image' => $image,
            'is_active' => '1',
        ];

        $response = $this->actingAs($this->editor)->post(route('dashboard.services.store'), $data);

        $response->assertRedirect(route('dashboard.services.index'));

        $this->assertDatabaseHas('services', [
            'name' => 'Nuevo Servicio Increible',
            'location_id' => $location->id,
            'schedule_time' => '10:00',
            'schedule_end_time' => '12:00',
            'is_active' => true,
        ]);

        $service = Service::where('name', 'Nuevo Servicio Increible')->first();
        $this->assertEquals(['Sunday', 'Wednesday'], $service->schedule_days);
        $this->assertNotNull($service->image_path);

        $storedPath = str_replace('/storage/', '', $service->image_path);
        Storage::disk('public')->assertExists($storedPath);
    }

    /**
     * Test validation failure during creation.
     */
    public function test_service_creation_fails_validation(): void
    {
        $data = [
            'name' => '',
            'location_id' => 9999, // Non existent
            'schedule_days' => [], // Empty
            'schedule_time' => 'invalid-time',
        ];

        $response = $this->actingAs($this->editor)->post(route('dashboard.services.store'), $data);
        $response->assertSessionHasErrors(['name', 'location_id', 'schedule_days', 'schedule_time']);
    }

    /**
     * Test we can load the edit page.
     */
    public function test_can_load_edit_service_page(): void
    {
        $service = Service::factory()->create();

        $response = $this->actingAs($this->editor)->get(route('dashboard.services.edit', $service));
        $response->assertStatus(200);
        $response->assertSee($service->name);
    }

    /**
     * Test a service can be updated successfully.
     */
    public function test_service_can_be_updated(): void
    {
        Storage::fake('public');

        $location1 = Location::factory()->create();
        $location2 = Location::factory()->create();

        $service = Service::factory()->create([
            'name' => 'Servicio Viejo',
            'location_id' => $location1->id,
            'schedule_days' => ['Monday'],
            'schedule_time' => '08:00:00',
        ]);

        $newImage = UploadedFile::fake()->image('new-service.jpg');

        $data = [
            'name' => 'Servicio Renovado',
            'description' => 'Descripcion renovada',
            'location_id' => $location2->id,
            'schedule_days' => ['Saturday', 'Sunday'],
            'schedule_time' => '18:00',
            'schedule_end_time' => '20:00',
            'image' => $newImage,
            'is_active' => '0',
        ];

        $response = $this->actingAs($this->editor)->put(route('dashboard.services.update', $service), $data);

        $response->assertRedirect(route('dashboard.services.index'));

        $service->refresh();
        $this->assertEquals('Servicio Renovado', $service->name);
        $this->assertEquals('Descripcion renovada', $service->description);
        $this->assertEquals($location2->id, $service->location_id);
        $this->assertEquals(['Saturday', 'Sunday'], $service->schedule_days);
        $this->assertEquals('18:00', substr($service->schedule_time, 0, 5));
        $this->assertEquals('20:00', substr($service->schedule_end_time, 0, 5));
        $this->assertFalse($service->is_active);

        $storedPath = str_replace('/storage/', '', $service->image_path);
        Storage::disk('public')->assertExists($storedPath);
    }
}

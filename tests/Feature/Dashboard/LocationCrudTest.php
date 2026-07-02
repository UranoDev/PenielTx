<?php

namespace Tests\Feature\Dashboard;

use App\Models\Location;
use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;
use Database\Seeders\SettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class LocationCrudTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $editor;

    protected User $servidor;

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
    }

    /**
     * Test authorized users (Admin, Editor) can see locations index.
     */
    public function test_authorized_users_can_view_locations_index(): void
    {
        Location::factory()->create(['name' => 'Sede A']);

        $response = $this->actingAs($this->editor)->get(route('dashboard.locations.index'));
        $response->assertStatus(200);
        $response->assertSee('Sede A');

        $response = $this->actingAs($this->admin)->get(route('dashboard.locations.index'));
        $response->assertStatus(200);
        $response->assertSee('Sede A');
    }

    /**
     * Test unauthorized users (Servidor, Guest) cannot view locations index.
     */
    public function test_unauthorized_users_cannot_view_locations_index(): void
    {
        $response = $this->actingAs($this->servidor)->get(route('dashboard.locations.index'));
        $response->assertStatus(403);

        $response = $this->get(route('dashboard.locations.index'));
        $this->assertTrue($response->status() === 302 || $response->status() === 403);
    }

    /**
     * Test a location can be created successfully.
     */
    public function test_location_can_be_created_with_explicit_coords(): void
    {
        $data = [
            'name' => 'Templo Nuevo',
            'address' => 'Av Principal 123',
            'latitude' => 20.123456,
            'longitude' => -99.123456,
            'is_active' => '1',
        ];

        $response = $this->actingAs($this->editor)->post(route('dashboard.locations.store'), $data);

        $response->assertRedirect(route('dashboard.locations.index'));
        $this->assertDatabaseHas('locations', [
            'name' => 'Templo Nuevo',
            'address' => 'Av Principal 123',
            'latitude' => 20.123456,
            'longitude' => -99.123456,
            'is_active' => true,
        ]);
    }

    /**
     * Test a location is automatically geocoded during storage when coords are missing.
     */
    public function test_location_is_automatically_geocoded_when_coords_are_missing(): void
    {
        // Put mock key in environment/config so GoogleMapsService operates
        putenv('GOOGLE_MAPS_API_KEY=mock-api-key');

        Http::fake([
            'maps.googleapis.com/maps/api/geocode/json*' => Http::response([
                'status' => 'OK',
                'results' => [
                    [
                        'formatted_address' => 'Calle Niños Héroes 15, Centro, 76750 Tequisquiapan, Qro., Mexico',
                        'geometry' => [
                            'location' => [
                                'lat' => 20.522295,
                                'lng' => -99.889392,
                            ],
                        ],
                    ],
                ],
            ], 200),
        ]);

        $data = [
            'name' => 'Templo Geocodificado',
            'address' => 'Niños Héroes 15, Tequisquiapan',
            'latitude' => '',
            'longitude' => '',
            'is_active' => '1',
        ];

        $response = $this->actingAs($this->editor)->post(route('dashboard.locations.store'), $data);

        $response->assertRedirect(route('dashboard.locations.index'));
        $this->assertDatabaseHas('locations', [
            'name' => 'Templo Geocodificado',
            'address' => 'Calle Niños Héroes 15, Centro, 76750 Tequisquiapan, Qro., Mexico',
            'latitude' => 20.522295,
            'longitude' => -99.889392,
        ]);
    }

    /**
     * Test location creation fails validation with missing required fields.
     */
    public function test_location_creation_fails_validation_when_fields_are_missing(): void
    {
        $data = [
            'name' => '',
            'address' => '',
        ];

        $response = $this->actingAs($this->editor)->post(route('dashboard.locations.store'), $data);

        $response->assertSessionHasErrors(['name', 'address']);
    }

    /**
     * Test that we can edit and update a location.
     */
    public function test_location_can_be_updated_successfully(): void
    {
        $location = Location::factory()->create([
            'name' => 'Antigua Sede',
            'address' => 'Calle Vieja 1',
            'latitude' => 10.0,
            'longitude' => -10.0,
        ]);

        $data = [
            'name' => 'Sede Actualizada',
            'address' => 'Calle Nueva 2',
            'latitude' => 12.345,
            'longitude' => -12.345,
            'is_active' => '1',
        ];

        $response = $this->actingAs($this->editor)->put(route('dashboard.locations.update', $location), $data);

        $response->assertRedirect(route('dashboard.locations.index'));
        $this->assertDatabaseHas('locations', [
            'id' => $location->id,
            'name' => 'Sede Actualizada',
            'address' => 'Calle Nueva 2',
            'latitude' => 12.345,
            'longitude' => -12.345,
        ]);
    }
}

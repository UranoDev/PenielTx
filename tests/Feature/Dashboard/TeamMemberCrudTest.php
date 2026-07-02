<?php

namespace Tests\Feature\Dashboard;

use App\Models\TeamMember;
use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;
use Database\Seeders\SettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TeamMemberCrudTest extends TestCase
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
     * Test authorized users can see team members list.
     */
    public function test_authorized_users_can_view_team_index(): void
    {
        $member = TeamMember::factory()->create([
            'name' => 'Pr. Esteban Martínez',
            'position' => 'Pastor Principal',
        ]);

        // Editor has 'manage team' permission
        $response = $this->actingAs($this->editor)->get(route('dashboard.team.index'));
        $response->assertStatus(200);
        $response->assertSee('Pr. Esteban Martínez');

        // Admin has 'manage team' permission
        $response = $this->actingAs($this->admin)->get(route('dashboard.team.index'));
        $response->assertStatus(200);
        $response->assertSee('Pr. Esteban Martínez');
    }

    /**
     * Test unauthorized users cannot see team list.
     */
    public function test_unauthorized_users_cannot_view_team_index(): void
    {
        // Servidor does NOT have 'manage team' permission
        $response = $this->actingAs($this->servidor)->get(route('dashboard.team.index'));
        $response->assertStatus(403);

        // Normal user has no role/permission
        $response = $this->actingAs($this->normalUser)->get(route('dashboard.team.index'));
        $response->assertStatus(403);

        // Guest
        $response = $this->get(route('dashboard.team.index'));
        $this->assertTrue($response->status() === 302 || $response->status() === 403);
    }

    /**
     * Test we can load the create page.
     */
    public function test_can_load_create_team_page(): void
    {
        $response = $this->actingAs($this->editor)->get(route('dashboard.team.create'));
        $response->assertStatus(200);
    }

    /**
     * Test a team member can be created successfully with valid inputs.
     */
    public function test_team_member_can_be_created(): void
    {
        Storage::fake('public');

        $photo = UploadedFile::fake()->image('pastor.jpg');

        $data = [
            'name' => 'Pastor Invitado',
            'position' => 'Pastor Evangelista',
            'bio' => 'Trayectoria de evangelismo.',
            'photo' => $photo,
            'tag' => 'Misionero',
            'sort_order' => '15',
            'is_active' => '1',
        ];

        $response = $this->actingAs($this->editor)->post(route('dashboard.team.store'), $data);

        $response->assertRedirect(route('dashboard.team.index'));

        $this->assertDatabaseHas('team_members', [
            'name' => 'Pastor Invitado',
            'position' => 'Pastor Evangelista',
            'bio' => 'Trayectoria de evangelismo.',
            'tag' => 'Misionero',
            'sort_order' => 15,
            'is_active' => true,
        ]);

        $member = TeamMember::where('name', 'Pastor Invitado')->first();
        $this->assertNotNull($member->photo_path);

        $storedPath = str_replace('/storage/', '', $member->photo_path);
        Storage::disk('public')->assertExists($storedPath);
    }

    /**
     * Test creating a team member with optional fields omitted.
     */
    public function test_team_member_can_be_created_without_optional_fields(): void
    {
        $data = [
            'name' => 'Servidor de Diaconado',
            'position' => 'Ujier',
        ];

        $response = $this->actingAs($this->editor)->post(route('dashboard.team.store'), $data);

        $response->assertRedirect(route('dashboard.team.index'));

        $this->assertDatabaseHas('team_members', [
            'name' => 'Servidor de Diaconado',
            'position' => 'Ujier',
            'bio' => null,
            'photo_path' => null,
            'tag' => null,
            'sort_order' => 0, // Default in store controller
            'is_active' => true, // Default in store controller
        ]);
    }

    /**
     * Test validation failure during creation.
     */
    public function test_team_member_creation_fails_validation(): void
    {
        $data = [
            'name' => '', // Empty
            'position' => '', // Empty
            'sort_order' => 'not-an-integer',
        ];

        $response = $this->actingAs($this->editor)->post(route('dashboard.team.store'), $data);
        $response->assertSessionHasErrors(['name', 'position', 'sort_order']);
    }

    /**
     * Test we can load the edit page.
     */
    public function test_can_load_edit_team_page(): void
    {
        $member = TeamMember::factory()->create();

        $response = $this->actingAs($this->editor)->get(route('dashboard.team.edit', $member));
        $response->assertStatus(200);
        $response->assertSee($member->name);
    }

    /**
     * Test a team member can be updated successfully.
     */
    public function test_team_member_can_be_updated(): void
    {
        Storage::fake('public');

        $member = TeamMember::factory()->create([
            'name' => 'Nombre Antiguo',
            'position' => 'Posicion Antigua',
            'sort_order' => 5,
        ]);

        $newPhoto = UploadedFile::fake()->image('new-pastor.jpg');

        $data = [
            'name' => 'Nombre Nuevo',
            'position' => 'Posicion Nueva',
            'bio' => 'Biografía nueva.',
            'photo' => $newPhoto,
            'tag' => 'Líder',
            'sort_order' => '25',
            'is_active' => '0',
        ];

        $response = $this->actingAs($this->editor)->put(route('dashboard.team.update', $member), $data);

        $response->assertRedirect(route('dashboard.team.index'));

        $member->refresh();
        $this->assertEquals('Nombre Nuevo', $member->name);
        $this->assertEquals('Posicion Nueva', $member->position);
        $this->assertEquals('Biografía nueva.', $member->bio);
        $this->assertEquals('Líder', $member->tag);
        $this->assertEquals(25, $member->sort_order);
        $this->assertFalse($member->is_active);

        $storedPath = str_replace('/storage/', '', $member->photo_path);
        Storage::disk('public')->assertExists($storedPath);
    }
}

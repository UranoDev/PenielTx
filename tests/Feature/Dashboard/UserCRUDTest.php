<?php

namespace Tests\Feature\Dashboard;

use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserCRUDTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Seed roles and permissions
        $this->seed(RoleAndPermissionSeeder::class);
    }

    /**
     * Test that an admin can access the user list.
     */
    public function test_admin_can_access_user_list(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('Admin');

        $response = $this->actingAs($admin)->get(route('dashboard.users.index'));

        $response->assertStatus(200);
        $response->assertSee($admin->name);
    }

    /**
     * Test that an editor cannot access the user list.
     */
    public function test_non_admin_cannot_access_user_list(): void
    {
        $editor = User::factory()->create();
        $editor->assignRole('Editor');

        $response = $this->actingAs($editor)->get(route('dashboard.users.index'));

        $response->assertStatus(403);
    }

    /**
     * Test that an admin can create a user and assign roles to them.
     */
    public function test_admin_can_create_user_with_roles(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('Admin');

        $response = $this->actingAs($admin)->post(route('dashboard.users.store'), [
            'name' => 'New Servant',
            'email' => 'servant@peniel.org',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'roles' => ['Servidor'],
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('dashboard.users.index'));

        $user = User::where('email', 'servant@peniel.org')->first();
        $this->assertNotNull($user);
        $this->assertTrue($user->hasRole('Servidor'));
        $this->assertTrue($user->is_active);
    }

    /**
     * Test that an admin can edit a user, update their roles, and deactivate them.
     */
    public function test_admin_can_edit_and_deactivate_user(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('Admin');

        $user = User::factory()->create([
            'is_active' => true,
        ]);
        $user->assignRole('Servidor');

        $response = $this->actingAs($admin)->put(route('dashboard.users.update', $user), [
            'name' => 'Edited Name',
            'email' => $user->email,
            'roles' => ['Editor'],
            'is_active' => '0',
        ]);

        $response->assertRedirect(route('dashboard.users.index'));

        $user->refresh();
        $this->assertEquals('Edited Name', $user->name);
        $this->assertTrue($user->hasRole('Editor'));
        $this->assertFalse($user->hasRole('Servidor'));
        $this->assertFalse($user->is_active);
    }

    /**
     * Test that a deactivated user cannot log in.
     */
    public function test_deactivated_user_cannot_log_in(): void
    {
        $user = User::factory()->create([
            'password' => bcrypt('password123'),
            'is_active' => false,
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password123',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    /**
     * Test that a user can be assigned multiple roles (multi-role support).
     */
    public function test_user_can_have_multiple_roles(): void
    {
        $user = User::factory()->create();
        $user->assignRole(['Editor', 'Servidor']);

        $this->assertTrue($user->hasRole('Editor'));
        $this->assertTrue($user->hasRole('Servidor'));
    }
}

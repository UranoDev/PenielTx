<?php

namespace Tests\Feature\Dashboard;

use App\Models\ContactMessage;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactMessageDashboardTest extends TestCase
{
    use RefreshDatabase;

    private User $adminUser;
    private User $regularUser;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed roles and permissions
        $this->artisan('db:seed', ['--class' => 'RoleAndPermissionSeeder']);

        // Create Admin user
        $this->adminUser = User::factory()->create();
        $this->adminUser->assignRole('Admin');

        // Create regular user without roles
        $this->regularUser = User::factory()->create();
    }

    /**
     * Test that guests are redirected to login.
     */
    public function test_guest_cannot_access_contact_dashboard(): void
    {
        $response = $this->get(route('dashboard.contact_messages.index'));
        $response->assertRedirect(route('login'));
    }

    /**
     * Test that unauthorized users get a 403 forbidden.
     */
    public function test_unauthorized_user_cannot_access_contact_dashboard(): void
    {
        $response = $this->actingAs($this->regularUser)->get(route('dashboard.contact_messages.index'));
        $response->assertStatus(403);
    }

    /**
     * Test that admin can access contact messages list.
     */
    public function test_authorized_user_can_view_contact_messages_list(): void
    {
        $m1 = ContactMessage::factory()->create(['name' => 'Fulanito Detallista']);
        $m2 = ContactMessage::factory()->create(['name' => 'Sutanito Curioso']);

        $response = $this->actingAs($this->adminUser)->get(route('dashboard.contact_messages.index'));

        $response->assertStatus(200);
        $response->assertSee('Fulanito Detallista');
        $response->assertSee('Sutanito Curioso');
    }

    /**
     * Test searching and filtering on dashboard list.
     */
    public function test_authorized_user_can_filter_and_search_messages(): void
    {
        ContactMessage::factory()->create(['name' => 'Fulanito Detallista', 'read_at' => null]);
        ContactMessage::factory()->create(['name' => 'Sutanito Curioso', 'read_at' => now()]);

        // Search for Fulanito
        $response = $this->actingAs($this->adminUser)->get(route('dashboard.contact_messages.index', ['search' => 'Fulanito']));
        $response->assertSee('Fulanito Detallista');
        $response->assertDontSee('Sutanito Curioso');

        // Filter unread only
        $response = $this->actingAs($this->adminUser)->get(route('dashboard.contact_messages.index', ['status' => 'unread']));
        $response->assertSee('Fulanito Detallista');
        $response->assertDontSee('Sutanito Curioso');

        // Filter read only
        $response = $this->actingAs($this->adminUser)->get(route('dashboard.contact_messages.index', ['status' => 'read']));
        $response->assertDontSee('Fulanito Detallista');
        $response->assertSee('Sutanito Curioso');
    }

    /**
     * Test that viewing a message marks it as read.
     */
    public function test_viewing_message_marks_it_as_read(): void
    {
        $message = ContactMessage::factory()->create(['read_at' => null]);

        $this->assertNull($message->read_at);

        $response = $this->actingAs($this->adminUser)->get(route('dashboard.contact_messages.show', $message));

        $response->assertStatus(200);
        $response->assertSee($message->subject);
        $response->assertSee($message->message);

        // Assert updated in database
        $this->assertNotNull($message->fresh()->read_at);
    }

    /**
     * Test that authorized user can delete a contact message.
     */
    public function test_authorized_user_can_delete_contact_message(): void
    {
        $message = ContactMessage::factory()->create();

        $response = $this->actingAs($this->adminUser)->delete(route('dashboard.contact_messages.destroy', $message));

        $response->assertRedirect(route('dashboard.contact_messages.index'));
        $this->assertModelMissing($message);
    }
}

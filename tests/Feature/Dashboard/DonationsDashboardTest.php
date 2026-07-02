<?php

namespace Tests\Feature\Dashboard;

use App\Models\Donation;
use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DonationsDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Seed roles and permissions
        $this->seed(RoleAndPermissionSeeder::class);
    }

    /**
     * Test that guests are redirected to login.
     */
    public function test_guests_cannot_access_donations_dashboard(): void
    {
        $response = $this->get(route('dashboard.donations.index'));
        $response->assertRedirect(route('login'));
    }

    /**
     * Test that unauthorized users cannot access donations dashboard.
     */
    public function test_unauthorized_users_cannot_access_donations_dashboard(): void
    {
        $user = User::factory()->create();
        // No role assigned, meaning no 'view donations' permission
        
        $response = $this->actingAs($user)->get(route('dashboard.donations.index'));
        $response->assertStatus(403);
    }

    /**
     * Test that Admin user can view donations list.
     */
    public function test_admin_can_view_donations_dashboard(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('Admin');

        $donation = Donation::factory()->create([
            'donor_name' => 'Michael Scott',
            'amount' => 1000.00,
            'status' => 'completed',
        ]);

        $response = $this->actingAs($admin)->get(route('dashboard.donations.index'));
        $response->assertStatus(200);
        $response->assertSee('Michael Scott');
        $response->assertSee('1,000.00');
    }

    /**
     * Test searching and filtering on the dashboard.
     */
    public function test_admin_can_filter_donations(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('Admin');

        Donation::factory()->create([
            'donor_name' => 'Michael Scott',
            'status' => 'completed',
        ]);

        Donation::factory()->create([
            'donor_name' => 'Jim Halpert',
            'status' => 'pending',
        ]);

        // Filter by completed
        $response = $this->actingAs($admin)->get(route('dashboard.donations.index', ['status' => 'completed']));
        $response->assertSee('Michael Scott');
        $response->assertDontSee('Jim Halpert');

        // Search by Jim
        $response = $this->actingAs($admin)->get(route('dashboard.donations.index', ['search' => 'Jim']));
        $response->assertDontSee('Michael Scott');
        $response->assertSee('Jim Halpert');
    }

    /**
     * Test exporting donations to CSV.
     */
    public function test_admin_can_export_donations_to_csv(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('Admin');

        Donation::factory()->create([
            'donor_name' => 'Dwight Schrute',
            'donor_email' => 'dwight@dundermifflin.com',
            'amount' => 500.00,
            'status' => 'completed',
        ]);

        $response = $this->actingAs($admin)->get(route('dashboard.donations.export'));
        
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
        $this->assertStringStartsWith('attachment; filename="donaciones_', $response->headers->get('Content-Disposition'));
        
        // Let's assert content contains Dwight
        $this->assertStringContainsString('Dwight Schrute', $response->streamedContent());
        $this->assertStringContainsString('dwight@dundermifflin.com', $response->streamedContent());
    }
}

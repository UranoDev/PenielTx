<?php

namespace Tests\Feature\Dashboard;

use App\Mail\NewReservationAlert;
use App\Mail\ReservationConfirmed;
use App\Mail\ReservationStatusUpdated;
use App\Models\CounselingSlot;
use App\Models\Reservation;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ReservationDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Register spatie permissions/roles
        $this->artisan('db:seed', ['--class' => 'RoleAndPermissionSeeder']);
    }

    /**
     * Test public contact page lists available days and slots.
     */
    public function test_public_contact_page_lists_counseling_availability(): void
    {
        // Create an active slot for Tuesdays
        $slot = CounselingSlot::factory()->create([
            'day_of_week' => 'Tuesday',
            'start_time' => '10:00:00',
            'end_time' => '11:00:00',
            'is_active' => true,
        ]);

        $response = $this->get(route('contact.index'));
        $response->assertStatus(200);
        $response->assertSee('Agenda una Consejería Pastoral');
        $response->assertSee('¿Cómo agendar?');
    }

    /**
     * Test public reservation submission flow.
     */
    public function test_public_reservation_submission_flow(): void
    {
        Mail::fake();

        // Create a slot for Tuesday
        $slot = CounselingSlot::factory()->create([
            'day_of_week' => 'Tuesday',
            'start_time' => '10:00:00',
            'end_time' => '11:00:00',
            'max_appointments' => 1,
            'is_active' => true,
        ]);

        // Find the next Tuesday date
        $nextTuesday = Carbon::now()->next(Carbon::TUESDAY)->format('Y-m-d');

        $response = $this->post(route('reservations.store'), [
            'counseling_slot_id' => $slot->id,
            'date' => $nextTuesday,
            'name' => 'María Gomez',
            'email' => 'maria@example.com',
            'phone' => '4141234567',
            'notes' => 'Prefiero reunión virtual por Zoom.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();
        $response->assertSessionHas('reservation_success');

        $this->assertDatabaseHas('reservations', [
            'counseling_slot_id' => $slot->id,
            'name' => 'María Gomez',
            'email' => 'maria@example.com',
            'status' => 'pending',
        ]);

        Mail::assertSent(ReservationConfirmed::class, function ($mail) {
            return $mail->hasTo('maria@example.com');
        });

        Mail::assertSent(NewReservationAlert::class);
    }

    /**
     * Test reservation fails if capacity is exceeded (validación de cupo).
     */
    public function test_reservation_fails_when_slot_fully_booked(): void
    {
        // Create a slot for Tuesday with capacity of 1
        $slot = CounselingSlot::factory()->create([
            'day_of_week' => 'Tuesday',
            'start_time' => '10:00:00',
            'end_time' => '11:00:00',
            'max_appointments' => 1,
            'is_active' => true,
        ]);

        $nextTuesday = Carbon::now()->next(Carbon::TUESDAY)->format('Y-m-d');

        // Book it once (should succeed)
        Reservation::factory()->create([
            'counseling_slot_id' => $slot->id,
            'date' => $nextTuesday,
            'status' => 'pending',
        ]);

        // Attempt to book it again on the same date (should fail validation)
        $response = $this->post(route('reservations.store'), [
            'counseling_slot_id' => $slot->id,
            'date' => $nextTuesday,
            'name' => 'Pedro Solis',
            'email' => 'pedro@example.com',
        ]);

        $response->assertSessionHasErrors(['counseling_slot_id']);
    }

    /**
     * Test dashboard access control for reservations.
     */
    public function test_dashboard_reservations_requires_authentication_and_permissions(): void
    {
        // 1. Guest access is redirected
        $this->get(route('dashboard.reservations.index'))->assertRedirect(route('login'));

        // 2. Logged in user without permission receives 403
        $user = User::factory()->create();
        $this->actingAs($user)->get(route('dashboard.reservations.index'))->assertStatus(403);

        // 3. Admin has permission (assigned in seeder) and can access
        $admin = User::factory()->create();
        $admin->assignRole('Admin');
        $this->actingAs($admin)->get(route('dashboard.reservations.index'))->assertStatus(200);
    }

    /**
     * Test approving and cancelling reservations from dashboard.
     */
    public function test_admin_can_approve_and_cancel_reservations(): void
    {
        Mail::fake();

        $admin = User::factory()->create();
        $admin->assignRole('Admin');

        $slot = CounselingSlot::factory()->create();
        $reservation = Reservation::factory()->create([
            'counseling_slot_id' => $slot->id,
            'status' => 'pending',
        ]);

        // 1. Approve
        $response = $this->actingAs($admin)->post(route('dashboard.reservations.approve', $reservation));
        $response->assertRedirect();
        
        $this->assertEquals('approved', $reservation->fresh()->status);
        Mail::assertSent(ReservationStatusUpdated::class);

        // 2. Cancel
        $response = $this->actingAs($admin)->post(route('dashboard.reservations.cancel', $reservation));
        $response->assertRedirect();
        
        $this->assertEquals('cancelled', $reservation->fresh()->status);
    }

    /**
     * Test managing counseling slots from dashboard.
     */
    public function test_admin_can_create_update_and_delete_slots(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('Admin');

        // 1. Create Slot
        $response = $this->actingAs($admin)->post(route('dashboard.reservations.storeSlot'), [
            'day_of_week' => 'Friday',
            'start_time' => '14:00',
            'end_time' => '15:00',
            'max_appointments' => 2,
            'is_active' => '1',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('counseling_slots', [
            'day_of_week' => 'Friday',
            'start_time' => '14:00:00',
            'end_time' => '15:00:00',
            'max_appointments' => 2,
            'is_active' => 1,
        ]);

        $slot = CounselingSlot::where('day_of_week', 'Friday')->first();

        // 2. Update Slot
        $response = $this->actingAs($admin)->put(route('dashboard.reservations.updateSlot', $slot), [
            'day_of_week' => 'Friday',
            'start_time' => '15:00',
            'end_time' => '16:00',
            'max_appointments' => 1,
        ]); // missing is_active means inactive

        $response->assertRedirect();
        $this->assertDatabaseHas('counseling_slots', [
            'id' => $slot->id,
            'start_time' => '15:00:00',
            'end_time' => '16:00:00',
            'max_appointments' => 1,
            'is_active' => 0,
        ]);

        // 3. Delete Slot
        $response = $this->actingAs($admin)->delete(route('dashboard.reservations.destroySlot', $slot));
        $response->assertRedirect();
        $this->assertDatabaseMissing('counseling_slots', ['id' => $slot->id]);
    }
}

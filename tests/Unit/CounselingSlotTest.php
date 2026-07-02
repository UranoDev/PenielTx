<?php

namespace Tests\Unit;

use App\Models\CounselingSlot;
use App\Models\Reservation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CounselingSlotTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that we can create a counseling slot and check its attributes and casts.
     */
    public function test_counseling_slot_can_be_created_with_attributes_cast(): void
    {
        $slot = CounselingSlot::factory()->create([
            'day_of_week' => 'Monday',
            'start_time' => '10:00:00',
            'end_time' => '11:00:00',
            'max_appointments' => 2,
            'is_active' => true,
        ]);

        $this->assertDatabaseHas('counseling_slots', [
            'day_of_week' => 'Monday',
            'start_time' => '10:00:00',
            'end_time' => '11:00:00',
            'max_appointments' => 2,
            'is_active' => 1,
        ]);

        $this->assertIsBool($slot->is_active);
        $this->assertTrue($slot->is_active);
        $this->assertIsInt($slot->max_appointments);
        $this->assertEquals(2, $slot->max_appointments);
    }

    /**
     * Test that we can create a reservation associated with a counseling slot.
     */
    public function test_reservation_belongs_to_counseling_slot(): void
    {
        $slot = CounselingSlot::factory()->create();
        $reservation = Reservation::factory()->create([
            'counseling_slot_id' => $slot->id,
            'name' => 'Juan Pérez',
            'email' => 'juan@example.com',
            'phone' => '123456789',
            'date' => '2026-07-06',
            'status' => 'pending',
            'notes' => 'Necesito consejería familiar.',
        ]);

        $this->assertDatabaseHas('reservations', [
            'counseling_slot_id' => $slot->id,
            'name' => 'Juan Pérez',
            'email' => 'juan@example.com',
            'phone' => '123456789',
            'status' => 'pending',
        ]);

        $this->assertInstanceOf(CounselingSlot::class, $reservation->counselingSlot);
        $this->assertEquals($slot->id, $reservation->counselingSlot->id);
        $this->assertEquals('2026-07-06', $reservation->date->format('Y-m-d'));
        $this->assertTrue($slot->reservations->contains($reservation));
    }

    /**
     * Test booking capacity validation (validación de cupo).
     */
    public function test_slot_availability_on_date_validation(): void
    {
        $slot = CounselingSlot::factory()->create([
            'max_appointments' => 1,
        ]);

        $targetDate = '2026-07-06';

        // 1. No reservations: should be available
        $this->assertTrue($slot->isAvailableOnDate($targetDate));

        // 2. Create a pending reservation on that date: should be unavailable
        $reservation1 = Reservation::factory()->create([
            'counseling_slot_id' => $slot->id,
            'date' => $targetDate,
            'status' => 'pending',
        ]);
        $this->assertFalse($slot->isAvailableOnDate($targetDate));

        // 3. Cancel the reservation: should be available again
        $reservation1->update(['status' => 'cancelled']);
        $this->assertTrue($slot->isAvailableOnDate($targetDate));

        // 4. Create an approved reservation on that date: should be unavailable
        $reservation2 = Reservation::factory()->create([
            'counseling_slot_id' => $slot->id,
            'date' => $targetDate,
            'status' => 'approved',
        ]);
        $this->assertFalse($slot->isAvailableOnDate($targetDate));

        // 5. Reservation on a DIFFERENT date should not affect target date availability
        $otherDate = '2026-07-07';
        $this->assertTrue($slot->isAvailableOnDate($otherDate));
    }

    /**
     * Test booking capacity with multiple appointments limit.
     */
    public function test_slot_availability_with_multiple_appointments_capacity(): void
    {
        $slot = CounselingSlot::factory()->create([
            'max_appointments' => 2,
        ]);

        $targetDate = '2026-07-06';

        // Under capacity (0 reservations)
        $this->assertTrue($slot->isAvailableOnDate($targetDate));

        // Under capacity (1 reservation)
        Reservation::factory()->create([
            'counseling_slot_id' => $slot->id,
            'date' => $targetDate,
            'status' => 'pending',
        ]);
        $this->assertTrue($slot->isAvailableOnDate($targetDate));

        // At capacity (2 reservations)
        Reservation::factory()->create([
            'counseling_slot_id' => $slot->id,
            'date' => $targetDate,
            'status' => 'approved',
        ]);
        $this->assertFalse($slot->isAvailableOnDate($targetDate));
    }
}

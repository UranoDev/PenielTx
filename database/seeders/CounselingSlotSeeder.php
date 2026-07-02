<?php

namespace Database\Seeders;

use App\Models\CounselingSlot;
use Illuminate\Database\Seeder;

class CounselingSlotSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $slots = [
            [
                'day_of_week' => 'Tuesday',
                'start_time' => '09:00:00',
                'end_time' => '10:00:00',
                'max_appointments' => 1,
                'is_active' => true,
            ],
            [
                'day_of_week' => 'Tuesday',
                'start_time' => '10:00:00',
                'end_time' => '11:00:00',
                'max_appointments' => 1,
                'is_active' => true,
            ],
            [
                'day_of_week' => 'Tuesday',
                'start_time' => '11:00:00',
                'end_time' => '12:00:00',
                'max_appointments' => 1,
                'is_active' => true,
            ],
            [
                'day_of_week' => 'Thursday',
                'start_time' => '16:00:00',
                'end_time' => '17:00:00',
                'max_appointments' => 1,
                'is_active' => true,
            ],
            [
                'day_of_week' => 'Thursday',
                'start_time' => '17:00:00',
                'end_time' => '18:00:00',
                'max_appointments' => 1,
                'is_active' => true,
            ],
        ];

        foreach ($slots as $slot) {
            CounselingSlot::updateOrCreate(
                [
                    'day_of_week' => $slot['day_of_week'],
                    'start_time' => $slot['start_time'],
                    'end_time' => $slot['end_time']
                ],
                $slot
            );
        }
    }
}

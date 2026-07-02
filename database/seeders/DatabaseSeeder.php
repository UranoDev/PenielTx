<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleAndPermissionSeeder::class,
            AdminUserSeeder::class,
            SettingsSeeder::class,
            LocationSeeder::class,
            ServiceSeeder::class,
            MinistrySeeder::class,
            CreedSeeder::class,
            TeamMemberSeeder::class,
            SermonSeeder::class,
            CounselingSlotSeeder::class,
        ]);

        if (! User::where('email', 'test@example.com')->exists()) {
            User::factory()->create([
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]);
        }
    }
}

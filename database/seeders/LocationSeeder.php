<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $locations = [
            [
                'name' => 'Sede Principal Tequisquiapan',
                'address' => 'Calle Niños Héroes 15, Centro, 76750 Tequisquiapan, Qro., México',
                'latitude' => 20.522295,
                'longitude' => -99.889392,
                'is_active' => true,
            ],
            [
                'name' => 'Extensión San Juan del Río',
                'address' => 'Av. Juárez 45, Centro, 76800 San Juan del Río, Qro., México',
                'latitude' => 20.388889,
                'longitude' => -100.000000,
                'is_active' => true,
            ],
        ];

        foreach ($locations as $locationData) {
            Location::updateOrCreate(
                ['name' => $locationData['name']],
                $locationData
            );
        }
    }
}

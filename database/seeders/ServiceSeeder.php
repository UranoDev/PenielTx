<?php

namespace Database\Seeders;

use App\Models\Location;
use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tequisLocation = Location::where('name', 'Sede Principal Tequisquiapan')->first();
        $sjrLocation = Location::where('name', 'Extensión San Juan del Río')->first();

        // Fallbacks if locations are not seeded
        if (! $tequisLocation) {
            $tequisLocation = Location::factory()->create(['name' => 'Sede Principal Tequisquiapan']);
        }
        if (! $sjrLocation) {
            $sjrLocation = Location::factory()->create(['name' => 'Extensión San Juan del Río']);
        }

        $services = [
            [
                'name' => 'Servicio Familiar de Celebración',
                'description' => 'Nuestra reunión principal de alabanza, adoración y enseñanza de la Palabra de Dios para toda la familia.',
                'location_id' => $tequisLocation->id,
                'schedule_days' => ['Sunday'],
                'schedule_time' => '10:00:00',
                'schedule_end_time' => '12:00:00',
                'is_active' => true,
            ],
            [
                'name' => 'Reunión de Oración y Milagros',
                'description' => 'Un tiempo de intercesión unida, clamor ferviente, alabanza y búsqueda de milagros para las familias.',
                'location_id' => $tequisLocation->id,
                'schedule_days' => ['Tuesday'],
                'schedule_time' => '19:30:00',
                'schedule_end_time' => '21:00:00',
                'is_active' => true,
            ],
            [
                'name' => 'Estudio Bíblico y Comunión',
                'description' => 'Profundiza en el conocimiento de las escrituras de manera interactiva mientras crecemos en comunión y amor mutuo.',
                'location_id' => $sjrLocation->id,
                'schedule_days' => ['Friday'],
                'schedule_time' => '19:00:00',
                'schedule_end_time' => '21:00:00',
                'is_active' => true,
            ],
        ];

        foreach ($services as $serviceData) {
            Service::updateOrCreate(
                ['name' => $serviceData['name'], 'location_id' => $serviceData['location_id']],
                $serviceData
            );
        }
    }
}

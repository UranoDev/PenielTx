<?php

namespace Database\Seeders;

use App\Models\Location;
use App\Models\Ministry;
use Illuminate\Database\Seeder;

class MinistrySeeder extends Seeder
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

        $ministries = [
            [
                'name' => 'Peniel Kids (Niños)',
                'description' => 'Un espacio seguro y dinámico donde los niños de 3 a 12 años aprenden verdades bíblicas de forma interactiva y divertida.',
                'location_id' => $tequisLocation->id,
                'schedule_text' => 'todos los domingos a las 10:00',
                'is_active' => true,
            ],
            [
                'name' => 'Jóvenes Peniel (Youth)',
                'description' => 'Comunidad de adolescentes y jóvenes apasionados por conocer a Dios, construir amistades firmes y transformar su entorno.',
                'location_id' => $tequisLocation->id,
                'schedule_text' => 'todos los sábados a las 17:00',
                'is_active' => true,
            ],
            [
                'name' => 'Células en Hogares (Grupos de Conexión)',
                'description' => 'Grupos pequeños que se reúnen semanalmente en diferentes hogares para orar, compartir la Palabra y crecer en comunión familiar.',
                'location_id' => null, // Opcional, se reúnen en casas
                'schedule_text' => 'los miércoles a las 19:30',
                'is_active' => true,
            ],
            [
                'name' => 'Ministerio de Alabanza',
                'description' => 'Servidores comprometidos a guiar a la congregación a la presencia del Señor a través de la música, el canto y la adoración genuina.',
                'location_id' => $tequisLocation->id,
                'schedule_text' => 'los jueves a las 18:30',
                'is_active' => true,
            ],
            [
                'name' => 'Ujieres y Bienvenida',
                'description' => 'Nuestra misión es recibir con amor, orden y amabilidad a cada persona que cruza las puertas del templo.',
                'location_id' => $tequisLocation->id,
                'schedule_text' => 'todos los domingos a las 09:30',
                'is_active' => true,
            ],
            [
                'name' => 'Acción Social y Misiones',
                'description' => 'Extendemos el amor práctico de Jesús mediante ayuda alimentaria, visitas comunitarias y apoyo social a familias vulnerables.',
                'location_id' => $sjrLocation->id,
                'schedule_text' => 'los sábados a las 10:00',
                'is_active' => true,
            ],
        ];

        foreach ($ministries as $ministryData) {
            Ministry::updateOrCreate(
                ['name' => $ministryData['name']],
                $ministryData
            );
        }
    }
}

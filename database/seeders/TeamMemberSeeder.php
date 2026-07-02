<?php

namespace Database\Seeders;

use App\Models\TeamMember;
use Illuminate\Database\Seeder;

class TeamMemberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $members = [
            [
                'name' => 'Pr. Esteban Martínez',
                'position' => 'Pastor Principal',
                'photo_path' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?q=80&w=400&auto=format&fit=crop',
                'bio' => 'Con más de 15 años de ministerio y un profundo amor por la enseñanza expositiva. Esteban lidera la visión pastoral, consejería y la predicación dominical de la iglesia Peniel.',
                'sort_order' => 10,
                'tag' => 'Fundador',
                'is_active' => true,
            ],
            [
                'name' => 'Pr. Carlos Ortega',
                'position' => 'Pastor de Células y Familias',
                'photo_path' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?q=80&w=400&auto=format&fit=crop',
                'bio' => 'Apasionado por el desarrollo de la vida comunitaria en los hogares. Carlos coordina la red de células, capacitaciones bíblicas familiares y el soporte logístico.',
                'sort_order' => 20,
                'tag' => 'Ministerio Familiar',
                'is_active' => true,
            ],
            [
                'name' => 'Diana de Martínez',
                'position' => 'Directora de Educación Infantil',
                'photo_path' => 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?q=80&w=400&auto=format&fit=crop',
                'bio' => 'Diana dirige al equipo de maestras de Peniel Kids, asegurando que cada niño de la congregación aprenda las historias sagradas en un entorno interactivo y muy seguro.',
                'sort_order' => 30,
                'tag' => 'Peniel Kids',
                'is_active' => true,
            ],
        ];

        foreach ($members as $memberData) {
            TeamMember::updateOrCreate(
                ['name' => $memberData['name']],
                $memberData
            );
        }
    }
}

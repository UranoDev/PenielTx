<?php

namespace Database\Seeders;

use App\Models\Sermon;
use Illuminate\Database\Seeder;

class SermonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sermons = [
            [
                'title' => 'Caminando con Fe en la Tormenta',
                'description' => 'En este mensaje, exploramos la historia de Jesús calmando la tempestad en el mar de Galilea. Analizamos cómo el miedo puede paralizarnos, y cómo la confianza radical en el carácter soberano de Jesús es el único anclaje real en medio de nuestras propias crisis personales.',
                'youtube_video_id' => 'dQw4w9WgXcQ', // Placeholder/valid format ID
                'preached_at' => '2026-06-21',
                'passage' => 'Marcos 4:35-41',
                'series' => 'Vida Abundante',
                'speaker' => 'Pr. Esteban Martínez',
                'is_active' => true,
            ],
            [
                'title' => 'El Valor Supremo de la Gracia',
                'description' => 'Redescubre la gloriosa realidad del evangelio protestante: somos declarados justos por la fe arrepentida, no por méritos propios.',
                'youtube_video_id' => '78_8g21V_H8',
                'preached_at' => '2026-06-14',
                'passage' => 'Efesios 2:1-10',
                'series' => 'Doctrinas',
                'speaker' => 'Pr. Esteban Martínez',
                'is_active' => true,
            ],
            [
                'title' => 'Crianza con Principios Eternos',
                'description' => 'Consejos prácticos y sólidos de la Escritura para guiar el corazón de tus hijos en medio de una cultura relativista.',
                'youtube_video_id' => 'm4jDszF9nfc',
                'preached_at' => '2026-06-07',
                'passage' => 'Deuteronomio 6:4-9',
                'series' => 'Familia',
                'speaker' => 'Pr. Carlos Ortega',
                'is_active' => true,
            ],
        ];

        foreach ($sermons as $sermonData) {
            Sermon::updateOrCreate(
                ['title' => $sermonData['title']],
                $sermonData
            );
        }
    }
}

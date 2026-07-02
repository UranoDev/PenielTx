<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            // Brand/General
            [
                'key' => 'site_name',
                'value' => 'Iglesia Cristiana Peniel Tequisquiapan',
                'type' => 'string',
                'group' => 'brand',
                'name' => 'Nombre del Sitio',
                'description' => 'El nombre completo oficial de la iglesia, mostrado en el footer y metaetiquetas.',
            ],
            [
                'key' => 'site_name_short',
                'value' => 'Peniel',
                'type' => 'string',
                'group' => 'brand',
                'name' => 'Nombre Corto',
                'description' => 'El nombre resumido utilizado en la barra de navegación.',
            ],
            [
                'key' => 'site_location_short',
                'value' => 'Tequisquiapan',
                'type' => 'string',
                'group' => 'brand',
                'name' => 'Ubicación Corta',
                'description' => 'La ciudad o sede principal, mostrada bajo el logo en el navbar.',
            ],

            // Contact / Office
            [
                'key' => 'whatsapp_number',
                'value' => '525531269267',
                'type' => 'string',
                'group' => 'general',
                'name' => 'Número de WhatsApp',
                'description' => 'Número oficial para contacto directo por WhatsApp (sin el símbolo +).',
            ],
            [
                'key' => 'office_address',
                'value' => 'Calle Colegio Militar #12, Barrio de la Magdalena, Tequisquiapan, Qro., México',
                'type' => 'text',
                'group' => 'general',
                'name' => 'Dirección de la Oficina',
                'description' => 'La dirección física completa de la oficina o templo de la iglesia.',
            ],
            [
                'key' => 'office_email',
                'value' => 'contacto@penieltequis.org',
                'type' => 'string',
                'group' => 'general',
                'name' => 'Correo de la Oficina',
                'description' => 'El correo electrónico oficial para dudas y correspondencia.',
            ],
            [
                'key' => 'office_phone',
                'value' => '+52 414 123 4567',
                'type' => 'string',
                'group' => 'general',
                'name' => 'Teléfono de la Oficina',
                'description' => 'El número telefónico de contacto de las oficinas de la iglesia.',
            ],

            // Social Networks
            [
                'key' => 'facebook_url',
                'value' => 'https://facebook.com/penieltequis',
                'type' => 'string',
                'group' => 'general',
                'name' => 'Enlace de Facebook',
                'description' => 'URL oficial de la página de Facebook de la iglesia.',
            ],
            [
                'key' => 'instagram_url',
                'value' => 'https://instagram.com/penieltequis',
                'type' => 'string',
                'group' => 'general',
                'name' => 'Enlace de Instagram',
                'description' => 'URL oficial de la cuenta de Instagram de la iglesia.',
            ],
            [
                'key' => 'youtube_url',
                'value' => 'https://youtube.com/c/penieltequis',
                'type' => 'string',
                'group' => 'general',
                'name' => 'Canal de YouTube',
                'description' => 'URL oficial del canal de YouTube de la iglesia.',
            ],

            // Hero section
            [
                'key' => 'hero_title',
                'value' => 'Un lugar para conocer a Dios y caminar en comunidad',
                'type' => 'text',
                'group' => 'hero',
                'name' => 'Título del Hero',
                'description' => 'Título principal de bienvenida mostrado en la página de inicio.',
            ],
            [
                'key' => 'hero_subtitle',
                'value' => 'Iglesia Cristiana Peniel Tequisquiapan',
                'type' => 'string',
                'group' => 'hero',
                'name' => 'Subtítulo del Hero',
                'description' => 'Subtítulo que acompaña al título de bienvenida.',
            ],
            [
                'key' => 'hero_image',
                'value' => '',
                'type' => 'image',
                'group' => 'hero',
                'name' => 'Imagen del Hero',
                'description' => 'Imagen de fondo de la sección de bienvenida principal.',
            ],
            [
                'key' => 'hero_cta_text',
                'value' => 'Soy Nuevo',
                'type' => 'string',
                'group' => 'hero',
                'name' => 'Texto del Botón CTA',
                'description' => 'Texto para el botón de llamada a la acción en la sección de bienvenida.',
            ],
            [
                'key' => 'hero_cta_link',
                'value' => '/contacto',
                'type' => 'string',
                'group' => 'hero',
                'name' => 'Enlace del Botón CTA',
                'description' => 'Ruta o URL externa de destino para el botón de llamada a la acción.',
            ],

            // API Keys
            [
                'key' => 'bible_api_key',
                'value' => '',
                'type' => 'string',
                'group' => 'api',
                'name' => 'Bible API Key (api.bible)',
                'description' => 'Clave API oficial de api.bible para sincronizar e importar versículos de la Biblia.',
            ],
            [
                'key' => 'google_maps_api_key',
                'value' => '',
                'type' => 'string',
                'group' => 'api',
                'name' => 'Google Maps API Key',
                'description' => 'Clave API para renderizar los mapas de ubicación en la web.',
            ],
            [
                'key' => 'youtube_api_key',
                'value' => '',
                'type' => 'string',
                'group' => 'api',
                'name' => 'YouTube Data API Key',
                'description' => 'Clave API para listar predicas y transmisiones en vivo del canal automáticamente.',
            ],
            [
                'key' => 'youtube_channel_id',
                'value' => 'UC_x5XG1OV2P6u_G7yMDFzXQ', // Placeholder Channel ID
                'type' => 'string',
                'group' => 'api',
                'name' => 'YouTube Channel ID',
                'description' => 'ID del canal de YouTube (suele comenzar con UC...) para sincronizar videos.',
            ],
            [
                'key' => 'youtube_live_video_id',
                'value' => 'dQw4w9WgXcQ', // Default classic video/live mock
                'type' => 'string',
                'group' => 'api',
                'name' => 'YouTube Live Video ID',
                'description' => 'ID de 11 caracteres del video de YouTube en vivo o transmisión actual.',
            ],
            [
                'key' => 'stripe_public_key',
                'value' => '',
                'type' => 'string',
                'group' => 'api',
                'name' => 'Stripe Public Key',
                'description' => 'Clave pública de Stripe para habilitar el widget de donaciones en línea.',
            ],
            [
                'key' => 'stripe_secret_key',
                'value' => '',
                'type' => 'string',
                'group' => 'api',
                'name' => 'Stripe Secret Key',
                'description' => 'Clave secreta privada de Stripe para validar pagos de donaciones.',
            ],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}

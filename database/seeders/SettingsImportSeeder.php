<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class SettingsImportSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            ['id' => 1, 'key' => 'site_name', 'value' => 'Iglesia Cristiana Peniel Tequisquiapan', 'type' => 'string', 'group' => 'brand', 'name' => 'Nombre del Sitio', 'description' => 'El nombre completo oficial de la iglesia, mostrado en el footer y metaetiquetas.', 'created_at' => '2026-07-01 23:57:22', 'updated_at' => '2026-07-01 23:57:22'],
            ['id' => 2, 'key' => 'site_name_short', 'value' => 'Peniel', 'type' => 'string', 'group' => 'brand', 'name' => 'Nombre Corto', 'description' => 'El nombre resumido utilizado en la barra de navegación.', 'created_at' => '2026-07-01 23:57:22', 'updated_at' => '2026-07-01 23:57:22'],
            ['id' => 3, 'key' => 'site_location_short', 'value' => 'Tequisquiapan', 'type' => 'string', 'group' => 'brand', 'name' => 'Ubicación Corta', 'description' => 'La ciudad o sede principal, mostrada bajo el logo en el navbar.', 'created_at' => '2026-07-01 23:57:22', 'updated_at' => '2026-07-01 23:57:22'],
            ['id' => 4, 'key' => 'whatsapp_number', 'value' => '+52 414 109 4855', 'type' => 'string', 'group' => 'general', 'name' => 'Número de WhatsApp', 'description' => 'Número oficial para contacto directo por WhatsApp (sin el símbolo +).', 'created_at' => '2026-07-01 23:57:22', 'updated_at' => '2026-07-02 16:43:11'],
            ['id' => 5, 'key' => 'office_address', 'value' => 'Gregorio Moreno 16, Adolfo López Mateos, 76753 Tequisquiapan, Qro.', 'type' => 'text', 'group' => 'general', 'name' => 'Dirección de la Oficina', 'description' => 'La dirección física completa de la oficina o templo de la iglesia.', 'created_at' => '2026-07-01 23:57:22', 'updated_at' => '2026-07-02 16:28:50'],
            ['id' => 6, 'key' => 'office_email', 'value' => 'contacto@penieltx.org', 'type' => 'string', 'group' => 'general', 'name' => 'Correo de la Oficina', 'description' => 'El correo electrónico oficial para dudas y correspondencia.', 'created_at' => '2026-07-01 23:57:22', 'updated_at' => '2026-07-02 16:28:50'],
            ['id' => 7, 'key' => 'office_phone', 'value' => '+52 414 123 4567', 'type' => 'string', 'group' => 'general', 'name' => 'Teléfono de la Oficina', 'description' => 'El número telefónico de contacto de las oficinas de la iglesia.', 'created_at' => '2026-07-01 23:57:22', 'updated_at' => '2026-07-01 23:57:22'],
            ['id' => 8, 'key' => 'facebook_url', 'value' => 'https://www.facebook.com/CentroCristianoPenielTx/', 'type' => 'string', 'group' => 'general', 'name' => 'Enlace de Facebook', 'description' => 'URL oficial de la página de Facebook de la iglesia.', 'created_at' => '2026-07-01 23:57:22', 'updated_at' => '2026-07-02 16:28:50'],
            ['id' => 9, 'key' => 'instagram_url', 'value' => 'https://www.instagram.com/peniel_tequis/', 'type' => 'string', 'group' => 'general', 'name' => 'Enlace de Instagram', 'description' => 'URL oficial de la cuenta de Instagram de la iglesia.', 'created_at' => '2026-07-01 23:57:22', 'updated_at' => '2026-07-02 16:28:50'],
            ['id' => 10, 'key' => 'youtube_url', 'value' => 'https://www.youtube.com/@PenielTequisquiapan', 'type' => 'string', 'group' => 'general', 'name' => 'Canal de YouTube', 'description' => 'URL oficial del canal de YouTube de la iglesia.', 'created_at' => '2026-07-01 23:57:22', 'updated_at' => '2026-07-02 16:28:50'],
            ['id' => 11, 'key' => 'hero_title', 'value' => 'Un lugar para conocer a Dios y caminar en comunidad', 'type' => 'text', 'group' => 'hero', 'name' => 'Título del Hero', 'description' => 'Título principal de bienvenida mostrado en la página de inicio.', 'created_at' => '2026-07-01 23:57:22', 'updated_at' => '2026-07-01 23:57:22'],
            ['id' => 12, 'key' => 'hero_subtitle', 'value' => 'Iglesia Cristiana Peniel Tequisquiapan', 'type' => 'string', 'group' => 'hero', 'name' => 'Subtítulo del Hero', 'description' => 'Subtítulo que acompaña al título de bienvenida.', 'created_at' => '2026-07-01 23:57:22', 'updated_at' => '2026-07-01 23:57:22'],
            ['id' => 13, 'key' => 'hero_image', 'value' => '', 'type' => 'image', 'group' => 'hero', 'name' => 'Imagen del Hero', 'description' => 'Imagen de fondo de la sección de bienvenida principal.', 'created_at' => '2026-07-01 23:57:22', 'updated_at' => '2026-07-01 23:57:22'],
            ['id' => 14, 'key' => 'hero_cta_text', 'value' => 'Soy Nuevo', 'type' => 'string', 'group' => 'hero', 'name' => 'Texto del Botón CTA', 'description' => 'Texto para el botón de llamada a la acción en la sección de bienvenida.', 'created_at' => '2026-07-01 23:57:22', 'updated_at' => '2026-07-01 23:57:22'],
            ['id' => 15, 'key' => 'hero_cta_link', 'value' => '/contacto', 'type' => 'string', 'group' => 'hero', 'name' => 'Enlace del Botón CTA', 'description' => 'Ruta o URL externa de destino para el botón de llamada a la acción.', 'created_at' => '2026-07-01 23:57:22', 'updated_at' => '2026-07-01 23:57:22'],
            ['id' => 16, 'key' => 'google_maps_api_key', 'value' => env('GOOGLE_MAPS_API_KEY'), 'type' => 'string', 'group' => 'api', 'name' => 'Google Maps API Key', 'description' => 'Clave API para renderizar los mapas de ubicación en la web.', 'created_at' => '2026-07-01 23:57:22', 'updated_at' => '2026-07-02 18:46:07'],
            ['id' => 17, 'key' => 'youtube_api_key', 'value' => null, 'type' => 'string', 'group' => 'api', 'name' => 'YouTube Data API Key', 'description' => 'Clave API para listar predicas y transmisiones en vivo del canal automáticamente.', 'created_at' => '2026-07-01 23:57:22', 'updated_at' => '2026-07-02 16:23:12'],
            ['id' => 18, 'key' => 'stripe_public_key', 'value' => null, 'type' => 'string', 'group' => 'api', 'name' => 'Stripe Public Key', 'description' => 'Clave pública de Stripe para habilitar el widget de donaciones en línea.', 'created_at' => '2026-07-01 23:57:23', 'updated_at' => '2026-07-02 16:23:12'],
            ['id' => 19, 'key' => 'stripe_secret_key', 'value' => null, 'type' => 'string', 'group' => 'api', 'name' => 'Stripe Secret Key', 'description' => 'Clave secreta privada de Stripe para validar pagos de donaciones.', 'created_at' => '2026-07-01 23:57:23', 'updated_at' => '2026-07-02 16:23:12'],
            ['id' => 20, 'key' => 'bible_api_key', 'value' => env('BIBLE_API_KEY') ?: env('BIBLE_API'), 'type' => 'string', 'group' => 'api', 'name' => 'Bible API Key (api.bible)', 'description' => 'Clave API oficial de api.bible para sincronizar e importar versículos de la Biblia.', 'created_at' => '2026-07-02 00:36:59', 'updated_at' => '2026-07-02 16:46:35'],
            ['id' => 21, 'key' => 'youtube_channel_id', 'value' => 'UCygvA3i0GAiCmJ46sc-5Fgg', 'type' => 'string', 'group' => 'api', 'name' => 'YouTube Channel ID', 'description' => 'ID del canal de YouTube (suele comenzar con UC..) para sincronizar videos.', 'created_at' => '2026-07-02 03:10:48', 'updated_at' => '2026-07-02 16:46:35'],
            ['id' => 22, 'key' => 'youtube_live_video_id', 'value' => 'dQw4w9WgXcQ', 'type' => 'string', 'group' => 'api', 'name' => 'YouTube Live Video ID', 'description' => 'ID de 11 caracteres del video de YouTube en vivo o transmisión actual.', 'created_at' => '2026-07-02 03:10:48', 'updated_at' => '2026-07-02 03:10:48'],
            ['id' => 23, 'key' => 'site_logo', 'value' => '/storage/settings/k2NHOXscGc1j4ntd61rI1JAQzuwnmU2NhfYxtDsz.jpg', 'type' => 'string', 'group' => 'general', 'name' => null, 'description' => null, 'created_at' => '2026-07-02 16:23:12', 'updated_at' => '2026-07-02 16:23:12'],
            ['id' => 24, 'key' => 'site_favicon', 'value' => '/storage/settings/pch2Pst3bAyifRSti1fGZq1OQHHyagpf6sTFXtFC.jpg', 'type' => 'string', 'group' => 'general', 'name' => null, 'description' => null, 'created_at' => '2026-07-02 16:23:12', 'updated_at' => '2026-07-02 16:23:12'],
        ];

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Setting::truncate();

        foreach ($settings as $setting) {
            Setting::create($setting);
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Clear settings cache
        Cache::forget('settings');
        // Clear individual key caches just in case
        foreach ($settings as $setting) {
            Cache::forget("settings.{$setting['key']}");
        }

        $this->command->info('Configuración importada exitosamente desde el entorno local.');
    }
}

<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\UpdateSettingsRequest;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    /**
     * Display settings form.
     */
    public function index()
    {
        // Retrieve settings values with default fallbacks
        $settings = [
            'site_name' => setting('site_name', 'Iglesia Cristiana Peniel Tequisquiapan'),
            'site_name_short' => setting('site_name_short', 'Peniel'),
            'site_location_short' => setting('site_location_short', 'Tequisquiapan'),

            'whatsapp_number' => setting('whatsapp_number', '525531269267'),
            'office_address' => setting('office_address', 'Calle Colegio Militar #12, Barrio de la Magdalena, Tequisquiapan, Qro., México'),
            'office_email' => setting('office_email', 'contacto@penieltequis.org'),
            'office_phone' => setting('office_phone', '+52 414 123 4567'),

            'facebook_url' => setting('facebook_url', 'https://facebook.com/penieltequis'),
            'instagram_url' => setting('instagram_url', 'https://instagram.com/penieltequis'),
            'youtube_url' => setting('youtube_url', 'https://youtube.com/c/penieltequis'),

            'hero_title' => setting('hero_title', 'Un lugar para conocer a Dios y caminar en comunidad'),
            'hero_subtitle' => setting('hero_subtitle', 'Iglesia Cristiana Peniel Tequisquiapan'),
            'hero_image' => setting('hero_image', ''),
            'hero_cta_text' => setting('hero_cta_text', 'Soy Nuevo'),
            'hero_cta_link' => setting('hero_cta_link', '/contacto'),

            'site_logo' => setting('site_logo', ''),
            'site_favicon' => setting('site_favicon', ''),

            'bible_api_key' => setting('bible_api_key', ''),
            'google_maps_api_key' => setting('google_maps_api_key', ''),
            'youtube_api_key' => setting('youtube_api_key', ''),
            'youtube_channel_id' => setting('youtube_channel_id', 'UC_x5XG1OV2P6u_G7yMDFzXQ'),
            'youtube_live_video_id' => setting('youtube_live_video_id', 'dQw4w9WgXcQ'),
            'stripe_public_key' => setting('stripe_public_key', ''),
            'stripe_secret_key' => setting('stripe_secret_key', ''),
        ];

        return view('dashboard.settings', compact('settings'));
    }

    /**
     * Update settings.
     */
    public function update(UpdateSettingsRequest $request)
    {
        $keys = [
            'site_name', 'site_name_short', 'site_location_short',
            'whatsapp_number', 'office_address', 'office_email', 'office_phone',
            'facebook_url', 'instagram_url', 'youtube_url',
            'hero_title', 'hero_subtitle', 'hero_cta_text', 'hero_cta_link',
            'bible_api_key', 'google_maps_api_key', 'youtube_api_key', 'youtube_channel_id', 'youtube_live_video_id', 'stripe_public_key', 'stripe_secret_key',
        ];

        foreach ($keys as $key) {
            if ($request->has($key)) {
                Setting::set($key, $request->input($key));
            }
        }

        // Handle File Uploads
        if ($request->hasFile('site_logo')) {
            // Delete old file if exists
            $oldPath = setting('site_logo');
            if ($oldPath && Storage::disk('public')->exists(str_replace('/storage/', '', $oldPath))) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $oldPath));
            }

            $path = $request->file('site_logo')->store('settings', 'public');
            Setting::set('site_logo', '/storage/'.$path);
        }

        if ($request->hasFile('site_favicon')) {
            // Delete old file if exists
            $oldPath = setting('site_favicon');
            if ($oldPath && Storage::disk('public')->exists(str_replace('/storage/', '', $oldPath))) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $oldPath));
            }

            $path = $request->file('site_favicon')->store('settings', 'public');
            Setting::set('site_favicon', '/storage/'.$path);
        }

        if ($request->hasFile('hero_image')) {
            // Delete old file if exists
            $oldPath = setting('hero_image');
            if ($oldPath && Storage::disk('public')->exists(str_replace('/storage/', '', $oldPath))) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $oldPath));
            }

            $path = $request->file('hero_image')->store('settings', 'public');
            Setting::set('hero_image', '/storage/'.$path);
        }

        return redirect()
            ->route('dashboard.settings.index')
            ->with('success', 'Ajustes globales actualizados correctamente.');
    }
}

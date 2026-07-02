<?php

namespace App\Http\Requests\Dashboard;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSettingsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() && $this->user()->hasRole('Admin');
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'site_name' => ['required', 'string', 'max:255'],
            'site_name_short' => ['required', 'string', 'max:50'],
            'site_location_short' => ['required', 'string', 'max:50'],

            'whatsapp_number' => ['required', 'string', 'max:20'],
            'office_address' => ['required', 'string'],
            'office_email' => ['required', 'email', 'max:255'],
            'office_phone' => ['required', 'string', 'max:50'],

            'facebook_url' => ['nullable', 'url', 'max:255'],
            'instagram_url' => ['nullable', 'url', 'max:255'],
            'youtube_url' => ['nullable', 'url', 'max:255'],

            'hero_title' => ['required', 'string', 'max:500'],
            'hero_subtitle' => ['required', 'string', 'max:255'],
            'hero_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
            'site_logo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'site_favicon' => ['nullable', 'image', 'mimes:ico,png,jpg', 'max:1024'],
            'hero_cta_text' => ['required', 'string', 'max:50'],
            'hero_cta_link' => ['required', 'string', 'max:255'],

            'bible_api_key' => ['nullable', 'string', 'max:255'],
            'google_maps_api_key' => ['nullable', 'string', 'max:255'],
            'youtube_api_key' => ['nullable', 'string', 'max:255'],
            'youtube_channel_id' => ['nullable', 'string', 'max:255'],
            'youtube_live_video_id' => ['nullable', 'string', 'max:255'],
            'stripe_public_key' => ['nullable', 'string', 'max:255'],
            'stripe_secret_key' => ['nullable', 'string', 'max:255'],
        ];
    }
}

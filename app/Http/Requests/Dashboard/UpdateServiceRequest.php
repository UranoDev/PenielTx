<?php

namespace App\Http\Requests\Dashboard;

use Illuminate\Foundation\Http\FormRequest;

class UpdateServiceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() && $this->user()->can('manage services');
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp,gif', 'max:5120'],
            'location_id' => ['required', 'exists:locations,id'],
            'type' => ['required', 'string', 'in:presencial,virtual,hibrido'],
            'virtual_link' => ['nullable', 'url', 'required_if:type,virtual,hibrido', 'max:255'],
            'schedule_days' => ['required', 'array', 'min:1'],
            'schedule_days.*' => ['required', 'string', 'in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday'],
            'schedule_time' => ['required', 'date_format:H:i'],
            'schedule_end_time' => ['nullable', 'date_format:H:i'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}

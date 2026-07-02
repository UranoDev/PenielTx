<?php

namespace App\Http\Requests\Dashboard;

use App\Services\BibleReferenceParser;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCreedRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() && $this->user()->can('manage credos');
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'short_description' => ['required', 'string', 'max:1000'],
            'long_description' => ['required', 'string', 'max:5000'],
            'image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp,gif', 'max:5120'],
            'bible_references' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    /**
     * Configure the validator instance.
     * We validate that the bible references are syntactically and databases-wise valid!
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $referencesStr = $this->input('bible_references');
            if (empty($referencesStr)) {
                return;
            }

            $parser = new BibleReferenceParser;
            $refs = array_map('trim', explode(',', $referencesStr));

            foreach ($refs as $ref) {
                if (empty($ref)) {
                    continue;
                }
                $result = $parser->parse($ref, 'rv60');
                if (! $result['success']) {
                    $validator->errors()->add('bible_references', "Error en la referencia '{$ref}': {$result['message']}");
                }
            }
        });
    }
}

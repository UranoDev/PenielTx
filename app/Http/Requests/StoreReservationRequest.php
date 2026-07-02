<?php

namespace App\Http\Requests;

use App\Models\CounselingSlot;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;

class StoreReservationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'counseling_slot_id' => ['required', 'exists:counseling_slots,id'],
            'date' => ['required', 'date', 'after_or_equal:today'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'counseling_slot_id.required' => 'Debe seleccionar un horario de consejería.',
            'counseling_slot_id.exists' => 'El horario seleccionado no existe.',
            'date.required' => 'Debe seleccionar una fecha para su cita.',
            'date.date' => 'La fecha ingresada no es válida.',
            'date.after_or_equal' => 'La fecha de la cita no puede ser en el pasado.',
            'name.required' => 'Por favor, ingrese su nombre.',
            'email.required' => 'Por favor, ingrese su correo electrónico.',
            'email.email' => 'El formato del correo electrónico no es válido.',
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if ($this->has('counseling_slot_id') && $this->has('date')) {
                $slot = CounselingSlot::find($this->counseling_slot_id);
                if (!$slot) {
                    return;
                }

                if (!$slot->is_active) {
                    $validator->errors()->add('counseling_slot_id', 'Este horario de consejería ya no se encuentra activo.');
                    return;
                }

                // Verify the day of the week matches
                try {
                    $selectedDate = Carbon::parse($this->date);
                    $dayOfWeek = $selectedDate->format('l'); // 'Monday', 'Tuesday', etc.

                    if (strcasecmp($slot->day_of_week, $dayOfWeek) !== 0) {
                        $validator->errors()->add('date', 'La fecha seleccionada (' . $selectedDate->translatedFormat('l') . ') no coincide con el día de la semana de este horario (' . __($slot->day_of_week) . ').');
                    }

                    // Verify capacity
                    if (!$slot->isAvailableOnDate($selectedDate->format('Y-m-d'))) {
                        $validator->errors()->add('counseling_slot_id', 'Este horario ya se encuentra reservado para esta fecha. Por favor, elija otra franja horaria u otro día.');
                    }
                } catch (\Exception $e) {
                    $validator->errors()->add('date', 'Error al procesar la fecha de la cita.');
                }
            }
        });
    }
}

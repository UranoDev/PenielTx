<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactMessageRequest;
use App\Mail\ContactMessageNotification;
use App\Models\ContactMessage;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    /**
     * Show the public contact page.
     */
    public function index()
    {
        $locations = \App\Models\Location::where('is_active', true)->get();

        // Calculate the next 14 days of counseling availability
        $availableDays = [];
        $now = \Carbon\Carbon::today();

        $daysEs = [
            'Monday' => 'Lunes',
            'Tuesday' => 'Martes',
            'Wednesday' => 'Miércoles',
            'Thursday' => 'Jueves',
            'Friday' => 'Viernes',
            'Saturday' => 'Sábado',
            'Sunday' => 'Domingo',
        ];

        $monthsEs = [
            1 => 'Enero',
            2 => 'Febrero',
            3 => 'Marzo',
            4 => 'Abril',
            5 => 'Mayo',
            6 => 'Junio',
            7 => 'Julio',
            8 => 'Agosto',
            9 => 'Septiembre',
            10 => 'Octubre',
            11 => 'Noviembre',
            12 => 'Diciembre',
        ];

        for ($i = 0; $i < 14; $i++) {
            $date = $now->copy()->addDays($i);
            $dayOfWeek = $date->format('l');

            // Fetch active slots for this day of week
            $slots = \App\Models\CounselingSlot::where('day_of_week', $dayOfWeek)
                ->where('is_active', true)
                ->get();

            $slotsData = [];
            $hasAvailability = false;

            foreach ($slots as $slot) {
                $isAvailable = $slot->isAvailableOnDate($date->format('Y-m-d'));
                if ($isAvailable) {
                    $hasAvailability = true;
                }

                $slotsData[] = [
                    'id' => $slot->id,
                    'start_time' => \Carbon\Carbon::parse($slot->start_time)->format('g:i A'),
                    'end_time' => \Carbon\Carbon::parse($slot->end_time)->format('g:i A'),
                    'is_available' => $isAvailable,
                ];
            }

            $availableDays[] = [
                'date' => $date->format('Y-m-d'),
                'day_name_es' => $daysEs[$dayOfWeek] ?? $dayOfWeek,
                'day_number' => $date->format('d'),
                'month_name_es' => $monthsEs[$date->month] ?? $date->format('F'),
                'has_availability' => $hasAvailability && count($slots) > 0,
                'has_slots' => count($slots) > 0,
                'slots' => $slotsData,
            ];
        }

        return view('contacto', compact('locations', 'availableDays'));
    }

    /**
     * Store a contact message.
     */
    public function store(StoreContactMessageRequest $request)
    {
        $validated = $request->validated();

        $message = ContactMessage::create($validated);

        // Send email notification to the church administration email setting
        $recipient = setting('office_email', 'contacto@penieltequis.org');
        Mail::to($recipient)->send(new ContactMessageNotification($message));

        return redirect()->back()->with('success', '¡Su mensaje ha sido enviado con éxito! Nos pondremos en contacto con usted a la brevedad.');
    }
}

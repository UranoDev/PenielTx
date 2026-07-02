<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReservationRequest;
use App\Mail\NewReservationAlert;
use App\Mail\ReservationConfirmed;
use App\Models\Reservation;
use Illuminate\Support\Facades\Mail;

class ReservationController extends Controller
{
    /**
     * Store a new public counseling reservation.
     */
    public function store(StoreReservationRequest $request)
    {
        $validated = $request->validated();
        
        // Force default status as pending
        $validated['status'] = 'pending';

        $reservation = Reservation::create($validated);

        // Send confirmation to the requester (solicitante)
        Mail::to($reservation->email)->send(new ReservationConfirmed($reservation));

        // Send alert to the church office / pastor
        $adminEmail = setting('office_email', 'contacto@penieltequis.org');
        Mail::to($adminEmail)->send(new NewReservationAlert($reservation));

        return redirect()->back()->with('reservation_success', '¡Su solicitud de consejería pastoral ha sido registrada con éxito! Le hemos enviado un correo de confirmación y en breve un pastor se pondrá en contacto con usted para confirmar la cita.');
    }
}

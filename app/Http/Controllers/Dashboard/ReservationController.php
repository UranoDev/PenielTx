<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Mail\ReservationStatusUpdated;
use App\Models\CounselingSlot;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ReservationController extends Controller
{
    /**
     * Display a listing of reservations and slots.
     */
    public function index(Request $request)
    {
        // Enforce permission (Spatie permission)
        // Note: Already enforced by Route Middleware in web.php, but let's be double safe.
        $this->authorizePermission('manage reservations');

        $query = Reservation::with('counselingSlot')->recent();

        // Search filter
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('notes', 'like', "%{$search}%");
            });
        }

        // Status filter
        if ($status = $request->input('status')) {
            if (in_array($status, ['pending', 'approved', 'cancelled'])) {
                $query->where('status', $status);
            }
        }

        $reservations = $query->paginate(10)->withQueryString();

        // Fetch all slots ordered by day and start time
        $daysOrder = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        $slots = CounselingSlot::all()->sortBy(function ($slot) use ($daysOrder) {
            $dayIndex = array_search($slot->day_of_week, $daysOrder);
            return ($dayIndex !== false ? $dayIndex : 9) . '-' . $slot->start_time;
        });

        return view('dashboard.reservations.index', compact('reservations', 'slots'));
    }

    /**
     * Approve a reservation.
     */
    public function approve(Reservation $reservation)
    {
        $this->authorizePermission('manage reservations');

        $reservation->update(['status' => 'approved']);

        // Send status email to user
        try {
            Mail::to($reservation->email)->send(new ReservationStatusUpdated($reservation));
        } catch (\Exception $e) {
            // Silence mail error to prevent app crash in offline envs, but log if needed
        }

        return redirect()->back()->with('success', 'La solicitud de consejería de ' . $reservation->name . ' ha sido APROBADA con éxito y se le ha notificado por correo electrónico.');
    }

    /**
     * Cancel a reservation.
     */
    public function cancel(Reservation $reservation)
    {
        $this->authorizePermission('manage reservations');

        $reservation->update(['status' => 'cancelled']);

        // Send status email to user
        try {
            Mail::to($reservation->email)->send(new ReservationStatusUpdated($reservation));
        } catch (\Exception $e) {
            // Silence mail error
        }

        return redirect()->back()->with('success', 'La solicitud de consejería de ' . $reservation->name . ' ha sido CANCELADA con éxito y se le ha notificado por correo electrónico.');
    }

    /**
     * Delete a reservation.
     */
    public function destroy(Reservation $reservation)
    {
        $this->authorizePermission('manage reservations');

        $reservation->delete();

        return redirect()->back()->with('success', 'La reserva de consejería ha sido eliminada permanentemente.');
    }

    /**
     * Store a new availability slot.
     */
    public function storeSlot(Request $request)
    {
        $this->authorizePermission('manage reservations');

        $validated = $request->validate([
            'day_of_week' => ['required', 'string', 'in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'max_appointments' => ['required', 'integer', 'min:1'],
        ], [
            'day_of_week.required' => 'Debe seleccionar un día de la semana.',
            'day_of_week.in' => 'El día de la semana no es válido.',
            'start_time.required' => 'Debe definir la hora de inicio.',
            'end_time.required' => 'Debe definir la hora de finalización.',
            'end_time.after' => 'La hora de finalización debe ser posterior a la hora de inicio.',
            'max_appointments.required' => 'La capacidad máxima es requerida.',
            'max_appointments.min' => 'La capacidad máxima debe ser de al menos 1.',
        ]);

        CounselingSlot::create([
            'day_of_week' => $validated['day_of_week'],
            'start_time' => $validated['start_time'] . ':00',
            'end_time' => $validated['end_time'] . ':00',
            'max_appointments' => $validated['max_appointments'],
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->back()->with('success', 'El horario de consejería ha sido creado correctamente.');
    }

    /**
     * Update an availability slot.
     */
    public function updateSlot(Request $request, CounselingSlot $slot)
    {
        $this->authorizePermission('manage reservations');

        $validated = $request->validate([
            'day_of_week' => ['required', 'string', 'in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday'],
            'start_time' => ['required', 'date_format:H:i:s,H:i'],
            'end_time' => ['required', 'date_format:H:i:s,H:i', 'after:start_time'],
            'max_appointments' => ['required', 'integer', 'min:1'],
        ], [
            'day_of_week.required' => 'El día de la semana es requerido.',
            'start_time.required' => 'La hora de inicio es requerida.',
            'end_time.required' => 'La hora de fin es requerida.',
            'end_time.after' => 'La hora de fin debe ser posterior a la de inicio.',
            'max_appointments.required' => 'La capacidad es requerida.',
        ]);

        // Clean time format
        $startTime = strlen($validated['start_time']) === 5 ? $validated['start_time'] . ':00' : $validated['start_time'];
        $endTime = strlen($validated['end_time']) === 5 ? $validated['end_time'] . ':00' : $validated['end_time'];

        $slot->update([
            'day_of_week' => $validated['day_of_week'],
            'start_time' => $startTime,
            'end_time' => $endTime,
            'max_appointments' => $validated['max_appointments'],
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->back()->with('success', 'El horario de consejería ha sido actualizado correctamente.');
    }

    /**
     * Delete an availability slot.
     */
    public function destroySlot(CounselingSlot $slot)
    {
        $this->authorizePermission('manage reservations');

        $slot->delete();

        return redirect()->back()->with('success', 'El horario de consejería ha sido eliminado correctamente.');
    }

    /**
     * Helper to verify authorization manually (as fallback).
     */
    protected function authorizePermission(string $permission)
    {
        if (auth()->user() && !auth()->user()->hasPermissionTo($permission)) {
            abort(403, 'No tiene permiso para gestionar consejería.');
        }
    }
}

<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\Patient;
class AppointmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
 public function index()
    {
        return view('appointments.calendar');
    }

    public function create()
    {
        $patients = Patient::orderBy('first_name')->get();
        return view('appointments.create', compact('patients'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_type' => 'required|in:existing,new',
            'patient_id' => 'required_if:patient_type,existing|nullable|exists:patients,id',
            'walk_in_name' => 'required_if:patient_type,new|nullable|string|max:255',
            'walk_in_phone' => 'required_if:patient_type,new|nullable|string|max:20',
            'walk_in_email' => 'nullable|email|max:255',
            'appointment_date' => 'required|date',
            'appointment_time' => 'required|date_format:H:i',
            'duration' => 'required|integer|min:15|max:240',
            'type' => 'required|in:consultation,evaluation,follow_up,therapy,emergency,other',
            'notes' => 'nullable|string'
        ]);

        // Combinar fecha y hora
        $appointmentDateTime = Carbon::parse($validated['appointment_date'] . ' ' . $validated['appointment_time']);

        // Crear la cita
        $appointmentData = [
            'appointment_date' => $appointmentDateTime,
            'duration' => $validated['duration'],
            'type' => $validated['type'],
            'notes' => $validated['notes'],
            'is_walk_in' => $validated['patient_type'] === 'new'
        ];

        if ($validated['patient_type'] === 'existing') {
            $appointmentData['patient_id'] = $validated['patient_id'];
        } else {
            $appointmentData['walk_in_name'] = $validated['walk_in_name'];
            $appointmentData['walk_in_phone'] = $validated['walk_in_phone'];
            $appointmentData['walk_in_email'] = $validated['walk_in_email'];
        }

        Appointment::create($appointmentData);

        return redirect()->route('appointments.calendar')
                        ->with('success', 'Cita creada exitosamente.');
    }

    public function show(Appointment $appointment)
    {
        return view('appointments.show', compact('appointment'));
    }

    public function edit(Appointment $appointment)
    {
        $patients = Patient::orderBy('first_name')->get();
        return view('appointments.edit', compact('appointment', 'patients'));
    }

    public function update(Request $request, Appointment $appointment)
    {
        $validated = $request->validate([
            'patient_type' => 'required|in:existing,new',
            'patient_id' => 'required_if:patient_type,existing|nullable|exists:patients,id',
            'walk_in_name' => 'required_if:patient_type,new|nullable|string|max:255',
            'walk_in_phone' => 'required_if:patient_type,new|nullable|string|max:20',
            'walk_in_email' => 'nullable|email|max:255',
            'appointment_date' => 'required|date',
            'appointment_time' => 'required|date_format:H:i',
            'duration' => 'required|integer|min:15|max:240',
            'type' => 'required|in:consultation,evaluation,follow_up,therapy,emergency,other',
            'status' => 'required|in:scheduled,confirmed,completed,cancelled,no_show',
            'notes' => 'nullable|string'
        ]);

        // Combinar fecha y hora
        $appointmentDateTime = Carbon::parse($validated['appointment_date'] . ' ' . $validated['appointment_time']);

        // Actualizar la cita
        $appointmentData = [
            'appointment_date' => $appointmentDateTime,
            'duration' => $validated['duration'],
            'type' => $validated['type'],
            'status' => $validated['status'],
            'notes' => $validated['notes'],
            'is_walk_in' => $validated['patient_type'] === 'new'
        ];

        if ($validated['patient_type'] === 'existing') {
            $appointmentData['patient_id'] = $validated['patient_id'];
            $appointmentData['walk_in_name'] = null;
            $appointmentData['walk_in_phone'] = null;
            $appointmentData['walk_in_email'] = null;
        } else {
            $appointmentData['patient_id'] = null;
            $appointmentData['walk_in_name'] = $validated['walk_in_name'];
            $appointmentData['walk_in_phone'] = $validated['walk_in_phone'];
            $appointmentData['walk_in_email'] = $validated['walk_in_email'];
        }

        $appointment->update($appointmentData);

        return redirect()->route('appointments.calendar')
                        ->with('success', 'Cita actualizada exitosamente.');
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();

        return redirect()->route('appointments.calendar')
                        ->with('success', 'Cita eliminada exitosamente.');
    }

    // API para obtener citas en formato JSON (para FullCalendar)
    public function apiIndex(Request $request)
    {
        $start = $request->get('start');
        $end = $request->get('end');

        $appointments = Appointment::whereBetween('appointment_date', [$start, $end])
                                 ->get()
                                 ->map(function ($appointment) {
                                     return [
                                         'id' => $appointment->id,
                                         'title' => $appointment->patient_name . ' - ' . $appointment->type_name,
                                         'start' => $appointment->appointment_date->toIso8601String(),
                                         'end' => $appointment->appointment_date->copy()->addMinutes($appointment->duration)->toIso8601String(),
                                         'color' => $appointment->color,
                                         'extendedProps' => [
                                             'patient_name' => $appointment->patient_name,
                                             'type' => $appointment->type_name,
                                             'status' => $appointment->status_name,
                                             'phone' => $appointment->contact_phone,
                                             'is_walk_in' => $appointment->is_walk_in,
                                             'notes' => $appointment->notes
                                         ]
                                     ];
                                 });

        return response()->json($appointments);
    }
}

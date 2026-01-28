<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Models\Patient;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ConsultationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Patient $patient)
    {
        $consultations = $patient->consultations()->latest()->get();
        return view('consultations.index', compact('patient', 'consultations'));
    }

    public function create(Patient $patient)
    {
        return view('consultations.create', compact('patient'));
    }

    public function store(Request $request, Patient $patient)
    {
        $validated = $request->validate([
            'consultation_date' => 'required|date',
            'consultation_time' => 'nullable|date_format:H:i',
            'session_type' => 'required|in:initial_evaluation,individual_therapy,family_therapy,couples_therapy,group_therapy,crisis_intervention,follow_up,other',
            'status' => 'required|in:completed,scheduled,cancelled,no_show',
            'reason_visit' => 'nullable|string',
            'subjective' => 'nullable|string',
            'objective' => 'nullable|string',
            'assessment' => 'nullable|string',
            'plan' => 'nullable|string',
            'treatment_applied' => 'nullable|string',
            'prescriptions' => 'nullable|string',
            'recommendations' => 'nullable|string',
            'notes' => 'nullable|string',
            'fee' => 'nullable|numeric|min:0',
            'payment_received' => 'boolean',
            'next_appointment' => 'nullable|date'
        ]);

        $patient->consultations()->create($validated);

        return redirect()->route('patients.consultations.index', $patient)
            ->with('success', 'Consulta registrada exitosamente.');
    }

    public function show(Patient $patient, Consultation $consultation)
    {
        return view('consultations.show', compact('patient', 'consultation'));
    }

    public function edit(Patient $patient, Consultation $consultation)
    {
        return view('consultations.edit', compact('patient', 'consultation'));
    }

    public function update(Request $request, Patient $patient, Consultation $consultation)
    {
        $validated = $request->validate([
            'consultation_date' => 'required|date',
            'consultation_time' => 'nullable|date_format:H:i',
            'session_type' => 'required|in:initial_evaluation,individual_therapy,family_therapy,couples_therapy,group_therapy,crisis_intervention,follow_up,other',
            'status' => 'required|in:completed,scheduled,cancelled,no_show',
            'reason_visit' => 'nullable|string',
            'subjective' => 'nullable|string',
            'objective' => 'nullable|string',
            'assessment' => 'nullable|string',
            'plan' => 'nullable|string',
            'treatment_applied' => 'nullable|string',
            'prescriptions' => 'nullable|string',
            'recommendations' => 'nullable|string',
            'notes' => 'nullable|string',
            'fee' => 'nullable|numeric|min:0',
            'payment_received' => 'boolean',
            'next_appointment' => 'nullable|date'
        ]);

        $consultation->update($validated);

        return redirect()->route('patients.consultations.index', $patient)
            ->with('success', 'Consulta actualizada exitosamente.');
    }

    public function destroy(Patient $patient, Consultation $consultation)
    {
        $consultation->delete();

        return redirect()->route('patients.consultations.index', $patient)
            ->with('success', 'Consulta eliminada exitosamente.');
    }

    public function allConsultations(Request $request)
    {
        $query = Consultation::with('patient')->latest();

        // Filtro por paciente (nombre)
        if ($request->filled('patient')) {
            $query->whereHas('patient', function ($q) use ($request) {
                $q->where('first_name', 'like', '%' . $request->patient . '%')
                    ->orWhere('paternal_last_name', 'like', '%' . $request->patient . '%')
                    ->orWhere('maternal_last_name', 'like', '%' . $request->patient . '%');
            });
        }

        // Filtro por tipo de sesión
        if ($request->filled('session_type')) {
            $query->where('session_type', $request->session_type);
        }

        // Filtro por estado
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filtro por fecha
        if ($request->filled('date')) {
            $query->whereDate('consultation_date', $request->date);
        }

        $consultations = $query->paginate(20);

        return view('consultations.all-index', compact('consultations'));
    }
}

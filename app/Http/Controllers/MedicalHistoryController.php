<?php

namespace App\Http\Controllers;

use App\Models\MedicalHistory;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MedicalHistoryController extends Controller
{
    public function index(Patient $patient)
    {
        $medicalHistories = $patient->medicalHistories()->latest()->get();
        return view('medical-histories.index', compact('patient', 'medicalHistories'));
    }

    public function create(Patient $patient)
    {
        return view('medical-histories.create', compact('patient'));
    }

    public function store(Request $request, Patient $patient)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'document_file' => 'required|file|mimes:pdf|max:10240', // 10MB max
            'document_date' => 'required|date',
            'description' => 'nullable|string'
        ]);

        // Guardar el archivo PDF
        if ($request->hasFile('document_file')) {
            $file = $request->file('document_file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('medical_histories', $fileName, 'public');

            $validated['file_path'] = $filePath;
        }

        $patient->medicalHistories()->create($validated);

        return redirect()->route('patients.medical-histories.index', $patient)
                        ->with('success', 'Documento de historia clínica agregado exitosamente.');
    }

    public function show(Patient $patient, MedicalHistory $medicalHistory)
    {
        return view('medical-histories.show', compact('patient', 'medicalHistory'));
    }

    public function destroy(Patient $patient, MedicalHistory $medicalHistory)
    {
        // Eliminar el archivo físico
        if (Storage::disk('public')->exists($medicalHistory->file_path)) {
            Storage::disk('public')->delete($medicalHistory->file_path);
        }

        $medicalHistory->delete();

        return redirect()->route('patients.medical-histories.index', $patient)
                        ->with('success', 'Documento eliminado exitosamente.');
    }
}

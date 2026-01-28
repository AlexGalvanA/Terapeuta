<?php

namespace App\Http\Controllers;

use App\Models\Study;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Patient;
use Illuminate\Support\Facades\Storage;



class StudyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Patient $patient)
    {
        $studies = $patient->studies()->latest()->get();
        return view('studies.index', compact('patient', 'studies'));
    }

    public function create(Patient $patient)
    {
        return view('studies.create', compact('patient'));
    }

    public function store(Request $request, Patient $patient)
    {
        $validated = $request->validate([
            'type' => 'required|in:clinical_analysis,radiography',
            'name' => 'required|string|max:255',
            'study_file' => 'required|file|mimes:pdf|max:10240', // 10MB max
            'study_date' => 'required|date',
            'notes' => 'nullable|string'
        ]);

        // Guardar el archivo PDF
        if ($request->hasFile('study_file')) {
            $file = $request->file('study_file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('studies', $fileName, 'public');

            $validated['file_path'] = $filePath;
        }

        $patient->studies()->create($validated);

        return redirect()->route('patients.studies.index', $patient)
            ->with('success', 'Estudio agregado exitosamente.');
    }

    public function show(Patient $patient, Study $study)
    {
        return view('studies.show', compact('patient', 'study'));
    }

    public function destroy(Patient $patient, Study $study)
    {
        // Eliminar el archivo físico
        if (Storage::disk('public')->exists($study->file_path)) {
            Storage::disk('public')->delete($study->file_path);
        }

        $study->delete();

        return redirect()->route('patients.studies.index', $patient)
            ->with('success', 'Estudio eliminado exitosamente.');
    }
}

@extends('layouts.app')

@section('title', 'Estudios de ' . $patient->full_name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1>Estudios de {{ $patient->full_name }}</h1>
        <a href="{{ route('patients.show', $patient) }}" class="btn btn-secondary btn-sm">
            ← Volver al paciente
        </a>
    </div>
    <a href="{{ route('patients.studies.create', $patient) }}" class="btn btn-primary">
        + Subir Nuevo Estudio
    </a>
</div>

<div class="card">
    <div class="card-body">
        @if($studies->count())
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Tipo</th>
                            <th>Nombre</th>
                            <th>Fecha</th>
                            <th>Archivo</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($studies as $study)
                        <tr>
                            <td>
                                <span class="badge {{ $study->type == 'clinical_analysis' ? 'bg-info' : 'bg-warning' }}">
                                    {{ $study->type_name }}
                                </span>
                            </td>
                            <td>{{ $study->name }}</td>
                            <td>{{ $study->study_date->format('d/m/Y') }}</td>
                            <td>
                                <a href="{{ Storage::url($study->file_path) }}"
                                   target="_blank" class="btn btn-sm btn-outline-primary">
                                    📄 Ver PDF
                                </a>
                            </td>
                            <td>
                                <form action="{{ route('patients.studies.destroy', [$patient, $study]) }}"
                                      method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"
                                            onclick="return confirm('¿Eliminar este estudio?')">
                                        🗑️
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-5">
                <p class="text-muted">No hay estudios registrados para este paciente.</p>
                <a href="{{ route('patients.studies.create', $patient) }}" class="btn btn-primary">
                    Subir Primer Estudio
                </a>
            </div>
        @endif
    </div>
</div>
@endsection

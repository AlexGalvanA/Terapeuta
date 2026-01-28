@extends('layouts.app')

@section('title', $study->name . ' - ' . $patient->full_name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1>{{ $study->name }}</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('patients.index') }}">Pacientes</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('patients.show', $patient) }}">{{ $patient->full_name }}</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('patients.studies.index', $patient) }}">Estudios</a>
                </li>
                <li class="breadcrumb-item active">{{ $study->name }}</li>
            </ol>
        </nav>
    </div>
    <div>
        <a href="{{ route('patients.studies.index', $patient) }}" class="btn btn-secondary">
            ← Volver a Estudios
        </a>
    </div>
</div>

<div class="row">
    <!-- Información del Estudio -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">📋 Información del Estudio</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="40%">Paciente:</th>
                        <td>{{ $patient->full_name }}</td>
                    </tr>
                    <tr>
                        <th>Tipo:</th>
                        <td>
                            <span class="badge {{ $study->type == 'clinical_analysis' ? 'bg-info' : 'bg-warning' }}">
                                {{ $study->type_name }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Nombre:</th>
                        <td>{{ $study->name }}</td>
                    </tr>
                    <tr>
                        <th>Fecha:</th>
                        <td>{{ $study->study_date->format('d/m/Y') }}</td>
                    </tr>
                    <tr>
                        <th>Subido:</th>
                        <td>{{ $study->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                </table>

                @if($study->notes)
                <div class="mt-3">
                    <h6>Notas:</h6>
                    <p class="text-muted">{{ $study->notes }}</p>
                </div>
                @endif

                <div class="d-grid gap-2 mt-4">
                    <a href="{{ Storage::url($study->file_path) }}"
                       target="_blank" class="btn btn-primary">
                        📄 Ver PDF Completo
                    </a>

                    <form action="{{ route('patients.studies.destroy', [$patient, $study]) }}"
                          method="POST" class="d-grid">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger"
                                onclick="return confirm('¿Estás seguro de eliminar este estudio?')">
                            🗑️ Eliminar Estudio
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Vista Previa del PDF -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">📄 Vista Previa</h5>
            </div>
            <div class="card-body">
                <div class="text-center py-4">
                    <div class="mb-3">
                        <i class="fas fa-file-pdf" style="font-size: 48px; color: #dc3545;"></i>
                    </div>
                    <h5>{{ $study->name }}</h5>
                    <p class="text-muted">Archivo PDF - {{ $study->type_name }}</p>
                    <a href="{{ Storage::url($study->file_path) }}"
                       target="_blank" class="btn btn-primary btn-lg">
                        🔍 Abrir PDF en Nueva Pestaña
                    </a>
                    <div class="mt-3">
                        <small class="text-muted">
                            Si el PDF no se muestra, haz clic en el botón para abrirlo directamente.
                        </small>
                    </div>
                </div>

                <!-- Opcional: Embed de PDF (puede no funcionar en todos los navegadores) -->
                {{--
                <iframe src="{{ Storage::url($study->file_path) }}"
                        width="100%" height="600" style="border: none;">
                    Tu navegador no soporta la visualización de PDFs.
                </iframe>
                --}}
            </div>
        </div>
    </div>
</div>
@endsection

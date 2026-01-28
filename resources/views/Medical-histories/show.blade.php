@php
    use Illuminate\Support\Facades\Storage;
@endphp

@extends('layouts.app')

@section('title', $medicalHistory->name . ' - ' . $patient->full_name)

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1>{{ $medicalHistory->name }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('patients.index') }}">Pacientes</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('patients.show', $patient) }}">{{ $patient->full_name }}</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('patients.medical-histories.index', $patient) }}">Historia Clínica</a>
                    </li>
                    <li class="breadcrumb-item active">{{ $medicalHistory->name }}</li>
                </ol>
            </nav>
        </div>
        <div>
            <a href="{{ route('patients.medical-histories.index', $patient) }}" class="btn btn-secondary">
                ← Volver a Historia Clínica
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Información del Documento -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">📋 Información del Documento</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <th width="40%">Paciente:</th>
                            <td>{{ $patient->full_name }}</td>
                        </tr>
                        <tr>
                            <th>Nombre:</th>
                            <td>{{ $medicalHistory->name }}</td>
                        </tr>
                        <tr>
                            <th>Fecha:</th>
                            <td>{{ $medicalHistory->document_date->format('d/m/Y') }}</td>
                        </tr>
                        <tr>
                            <th>Subido:</th>
                            <td>{{ $medicalHistory->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    </table>

                    @if ($medicalHistory->description)
                        <div class="mt-3">
                            <h6>Descripción:</h6>
                            <p class="text-muted">{{ $medicalHistory->description }}</p>
                        </div>
                    @endif

                    <div class="d-grid gap-2 mt-4">
                        <a href="{{ Storage::url($medicalHistory->file_path) }}" target="_blank" class="btn btn-success">
                            📄 Ver PDF Completo
                        </a>

                        <form action="{{ route('patients.medical-histories.destroy', [$patient, $medicalHistory]) }}"
                            method="POST" class="d-grid">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger"
                                onclick="return confirm('¿Estás seguro de eliminar este documento?')">
                                🗑️ Eliminar Documento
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
                        <h5>{{ $medicalHistory->name }}</h5>
                        <p class="text-muted">Documento de Historia Clínica</p>
                        <a href="{{ Storage::url($medicalHistory->file_path) }}" target="_blank"
                            class="btn btn-success btn-lg">
                            🔍 Abrir PDF en Nueva Pestaña
                        </a>
                        <div class="mt-3">
                            <small class="text-muted">
                                Si el PDF no se muestra, haz clic en el botón para abrirlo directamente.
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

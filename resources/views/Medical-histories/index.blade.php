@php
use Illuminate\Support\Facades\Storage;
@endphp

@extends('layouts.app')

@section('title', 'Historia Clínica de ' . $patient->full_name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1>Historia Clínica de {{ $patient->full_name }}</h1>
        <a href="{{ route('patients.show', $patient) }}" class="btn btn-secondary btn-sm">
            ← Volver al paciente
        </a>
    </div>
    <a href="{{ route('patients.medical-histories.create', $patient) }}" class="btn btn-success">
        + Subir Nuevo Documento
    </a>
</div>

<div class="card">
    <div class="card-body">
        @if($medicalHistories->count())
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Nombre del Documento</th>
                            <th>Fecha</th>
                            <th>Descripción</th>
                            <th>Archivo</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($medicalHistories as $history)
                        <tr>
                            <td>{{ $history->name }}</td>
                            <td>{{ $history->document_date->format('d/m/Y') }}</td>
                            <td>{{ Str::limit($history->description, 50) ?: 'Sin descripción' }}</td>
                            <td>
                                <a href="{{ Storage::url($history->file_path) }}"
                                   target="_blank" class="btn btn-sm btn-outline-success">
                                    📄 Ver PDF
                                </a>
                            </td>
                            <td>
                                <form action="{{ route('patients.medical-histories.destroy', [$patient, $history]) }}"
                                      method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"
                                            onclick="return confirm('¿Eliminar este documento?')">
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
                <p class="text-muted">No hay documentos de historia clínica registrados.</p>
                <a href="{{ route('patients.medical-histories.create', $patient) }}" class="btn btn-success">
                    Subir Primer Documento
                </a>
            </div>
        @endif
    </div>
</div>
@endsection

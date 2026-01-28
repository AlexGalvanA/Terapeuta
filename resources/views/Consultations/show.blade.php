@php
use Illuminate\Support\Str;
@endphp

@extends('layouts.app')

@section('title', 'Consulta - ' . $patient->full_name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1>Consulta - {{ $patient->full_name }}</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('patients.index') }}">Pacientes</a></li>
                <li class="breadcrumb-item"><a href="{{ route('patients.show', $patient) }}">{{ $patient->full_name }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('patients.consultations.index', $patient) }}">Consultas</a></li>
                <li class="breadcrumb-item active">{{ $consultation->consultation_date->format('d/m/Y') }}</li>
            </ol>
        </nav>
    </div>
    <div>
        <a href="{{ route('patients.consultations.edit', [$patient, $consultation]) }}" class="btn btn-warning">Editar</a>
        <a href="{{ route('patients.consultations.index', $patient) }}" class="btn btn-secondary">Volver</a>
    </div>
</div>

<div class="row">
    <!-- Información General -->
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">📋 Información General</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="40%">Paciente:</th>
                        <td>{{ $patient->full_name }}</td>
                    </tr>
                    <tr>
                        <th>Fecha:</th>
                        <td>{{ $consultation->consultation_date_time }}</td>
                    </tr>
                    <tr>
                        <th>Tipo de Sesión:</th>
                        <td>{{ $consultation->session_type_name }}</td>
                    </tr>
                    <tr>
                        <th>Estado:</th>
                        <td>
                            <span class="badge bg-{{ $consultation->status == 'completed' ? 'success' : ($consultation->status == 'cancelled' ? 'danger' : 'warning') }}">
                                {{ $consultation->status_name }}
                            </span>
                            @if($consultation->payment_received)
                                <span class="badge bg-success">💰 Pago Recibido</span>
                            @endif
                        </td>
                    </tr>
                    @if($consultation->fee)
                    <tr>
                        <th>Honorarios:</th>
                        <td>${{ number_format($consultation->fee, 2) }}</td>
                    </tr>
                    @endif
                    @if($consultation->next_appointment)
                    <tr>
                        <th>Próxima Cita:</th>
                        <td>{{ $consultation->next_appointment->format('d/m/Y') }}</td>
                    </tr>
                    @endif
                </table>
            </div>
        </div>
    </div>

    <!-- Historial Clínico -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">📝 Historial Clínico</h5>
            </div>
            <div class="card-body">
                @if($consultation->reason_visit)
                <div class="mb-4">
                    <h6>Motivo de Consulta</h6>
                    <p class="text-muted">{{ $consultation->reason_visit }}</p>
                </div>
                @endif

                @if($consultation->subjective)
                <div class="mb-4">
                    <h6>Subjetivo</h6>
                    <p class="text-muted">{{ $consultation->subjective }}</p>
                </div>
                @endif

                @if($consultation->objective)
                <div class="mb-4">
                    <h6>Objetivo</h6>
                    <p class="text-muted">{{ $consultation->objective }}</p>
                </div>
                @endif

                @if($consultation->assessment)
                <div class="mb-4">
                    <h6>Evaluación</h6>
                    <p class="text-muted">{{ $consultation->assessment }}</p>
                </div>
                @endif

                @if($consultation->plan)
                <div class="mb-4">
                    <h6>Plan de Tratamiento</h6>
                    <p class="text-muted">{{ $consultation->plan }}</p>
                </div>
                @endif

                @if($consultation->treatment_applied)
                <div class="mb-4">
                    <h6>Tratamiento Aplicado</h6>
                    <p class="text-muted">{{ $consultation->treatment_applied }}</p>
                </div>
                @endif

                @if($consultation->prescriptions)
                <div class="mb-4">
                    <h6>Indicaciones/Medicamentos</h6>
                    <p class="text-muted">{{ $consultation->prescriptions }}</p>
                </div>
                @endif

                @if($consultation->recommendations)
                <div class="mb-4">
                    <h6>Recomendaciones</h6>
                    <p class="text-muted">{{ $consultation->recommendations }}</p>
                </div>
                @endif

                @if($consultation->notes)
                <div class="mb-4">
                    <h6>Notas Adicionales</h6>
                    <p class="text-muted">{{ $consultation->notes }}</p>
                </div>
                @endif

                @if(!$consultation->reason_visit && !$consultation->subjective && !$consultation->objective)
                <p class="text-muted">No hay información clínica registrada para esta consulta.</p>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="d-flex justify-content-between mt-4">
    <small class="text-muted">
        Creado: {{ $consultation->created_at->format('d/m/Y H:i') }} |
        Actualizado: {{ $consultation->updated_at->format('d/m/Y H:i') }}
    </small>
    <div>
        <form action="{{ route('patients.consultations.destroy', [$patient, $consultation]) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger"
                    onclick="return confirm('¿Estás seguro de eliminar esta consulta?')">
                Eliminar
            </button>
        </form>
    </div>
</div>
@endsection

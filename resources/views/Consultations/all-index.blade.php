@php
use Illuminate\Support\Str;
@endphp

@extends('layouts.app')

@section('title', 'Todas las Consultas')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>📝 Todas las Consultas</h1>
    <div>
        <a href="{{ route('patients.index') }}" class="btn btn-secondary">
            👥 Ver Pacientes
        </a>
    </div>
</div>

<!-- Filtros -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('consultations.all') }}">
            <div class="row">
                <div class="col-md-3">
                    <label for="patient" class="form-label">Paciente</label>
                    <input type="text" class="form-control" id="patient" name="patient"
                           value="{{ request('patient') }}" placeholder="Buscar paciente...">
                </div>
                <div class="col-md-3">
                    <label for="session_type" class="form-label">Tipo de Sesión</label>
                    <select class="form-select" id="session_type" name="session_type">
                        <option value="">Todos los tipos</option>
                        <option value="initial_evaluation" {{ request('session_type') == 'initial_evaluation' ? 'selected' : '' }}>Evaluación Inicial</option>
                        <option value="individual_therapy" {{ request('session_type') == 'individual_therapy' ? 'selected' : '' }}>Terapia Individual</option>
                        <option value="family_therapy" {{ request('session_type') == 'family_therapy' ? 'selected' : '' }}>Terapia Familiar</option>
                        <option value="couples_therapy" {{ request('session_type') == 'couples_therapy' ? 'selected' : '' }}>Terapia de Pareja</option>
                        <option value="group_therapy" {{ request('session_type') == 'group_therapy' ? 'selected' : '' }}>Terapia Grupal</option>
                        <option value="crisis_intervention" {{ request('session_type') == 'crisis_intervention' ? 'selected' : '' }}>Intervención en Crisis</option>
                        <option value="follow_up" {{ request('session_type') == 'follow_up' ? 'selected' : '' }}>Seguimiento</option>
                        <option value="other" {{ request('session_type') == 'other' ? 'selected' : '' }}>Otro</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="status" class="form-label">Estado</label>
                    <select class="form-select" id="status" name="status">
                        <option value="">Todos los estados</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completada</option>
                        <option value="scheduled" {{ request('status') == 'scheduled' ? 'selected' : '' }}>Programada</option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelada</option>
                        <option value="no_show" {{ request('status') == 'no_show' ? 'selected' : '' }}>No se presentó</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="date" class="form-label">Fecha</label>
                    <input type="date" class="form-control" id="date" name="date"
                           value="{{ request('date') }}">
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-md-12">
                    <button type="submit" class="btn btn-primary">🔍 Filtrar</button>
                    <a href="{{ route('consultations.all') }}" class="btn btn-secondary">🔄 Limpiar</a>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        @if($consultations->count())
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Paciente</th>
                            <th>Tipo de Sesión</th>
                            <th>Estado</th>
                            <th>Motivo</th>
                            <th>Honorarios</th>
                            <th>Pago</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($consultations as $consultation)
                        <tr>
                            <td>
                                {{ $consultation->consultation_date->format('d/m/Y') }}
                                @if($consultation->consultation_time)
                                    <br><small class="text-muted">{{ $consultation->consultation_time }}</small>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $consultation->patient->full_name }}</strong>
                                <br>
                                <small class="text-muted">
                                    📞 {{ $consultation->patient->mobile_phone ?? $consultation->patient->home_phone ?? 'Sin teléfono' }}
                                </small>
                            </td>
                            <td>{{ $consultation->session_type_name }}</td>
                            <td>
                                <span class="badge bg-{{ $consultation->status == 'completed' ? 'success' : ($consultation->status == 'cancelled' ? 'danger' : 'warning') }}">
                                    {{ $consultation->status_name }}
                                </span>
                            </td>
                            <td>{{ Str::limit($consultation->reason_visit, 40) ?: 'No especificado' }}</td>
                            <td>
                                @if($consultation->fee)
                                    <strong>${{ number_format($consultation->fee, 2) }}</strong>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($consultation->payment_received)
                                    <span class="badge bg-success">✅</span>
                                @else
                                    <span class="badge bg-secondary">❌</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('patients.consultations.show', [$consultation->patient, $consultation]) }}"
                                       class="btn btn-sm btn-info" title="Ver consulta">
                                        👁️
                                    </a>
                                    <a href="{{ route('patients.consultations.edit', [$consultation->patient, $consultation]) }}"
                                       class="btn btn-sm btn-warning" title="Editar consulta">
                                        ✏️
                                    </a>
                                    <a href="{{ route('patients.show', $consultation->patient) }}"
                                       class="btn btn-sm btn-primary" title="Ver paciente">
                                        👤
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Paginación -->
            <div class="d-flex justify-content-center mt-4">
                {{ $consultations->links() }}
            </div>

            <!-- Resumen CORREGIDO -->
            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="alert alert-info">
                        <strong>Resumen:</strong>
                        Mostrando {{ $consultations->count() }} de {{ $consultations->total() }} consultas
                        @if(request()->hasAny(['patient', 'session_type', 'status', 'date']))
                            (filtradas)
                        @endif
                    </div>
                </div>
            </div>
        @else
            <div class="text-center py-5">
                <p class="text-muted">No se encontraron consultas.</p>
                @if(request()->hasAny(['patient', 'session_type', 'status', 'date']))
                    <a href="{{ route('consultations.all') }}" class="btn btn-primary">
                        Ver todas las consultas
                    </a>
                @else
                    <p class="text-muted">Aún no hay consultas registradas en el sistema.</p>
                    <a href="{{ route('patients.index') }}" class="btn btn-primary">
                        👥 Ir a Pacientes para crear una consulta
                    </a>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Consultas de ' . $patient->full_name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1>Consultas de {{ $patient->full_name }}</h1>
        <a href="{{ route('patients.show', $patient) }}" class="btn btn-secondary btn-sm">
            ← Volver al paciente
        </a>
    </div>
    <a href="{{ route('patients.consultations.create', $patient) }}" class="btn btn-primary">
        + Nueva Consulta
    </a>
</div>

<div class="card">
    <div class="card-body">
        @if($consultations->count())
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Tipo de Sesión</th>
                            <th>Estado</th>
                            <th>Motivo</th>
                            <th>Honorarios</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($consultations as $consultation)
                        <tr>
                            <td>{{ $consultation->consultation_date_time }}</td>
                            <td>{{ $consultation->session_type_name }}</td>
                            <td>
                                <span class="badge bg-{{ $consultation->status == 'completed' ? 'success' : ($consultation->status == 'cancelled' ? 'danger' : 'warning') }}">
                                    {{ $consultation->status_name }}
                                </span>
                                @if($consultation->payment_received)
                                    <span class="badge bg-success">💰</span>
                                @endif
                            </td>
                            <td>{{ Str::limit($consultation->reason_visit, 50) ?: 'No especificado' }}</td>
                            <td>
                                @if($consultation->fee)
                                    ${{ number_format($consultation->fee, 2) }}
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('patients.consultations.show', [$patient, $consultation]) }}" class="btn btn-sm btn-info">
                                    Ver
                                </a>
                                <a href="{{ route('patients.consultations.edit', [$patient, $consultation]) }}" class="btn btn-sm btn-warning">
                                    Editar
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-5">
                <p class="text-muted">No hay consultas registradas para este paciente.</p>
                <a href="{{ route('patients.consultations.create', $patient) }}" class="btn btn-primary">
                    Registrar Primera Consulta
                </a>
            </div>
        @endif
    </div>
</div>
@endsection

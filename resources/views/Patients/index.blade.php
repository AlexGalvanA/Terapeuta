@extends('layouts.app')

@section('title', 'Lista de Pacientes')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Pacientes</h1>
    <a href="{{ route('patients.create') }}" class="btn btn-primary">Nuevo Paciente</a>
</div>

<div class="card">
    <div class="card-body">
        @if($patients->count())
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Teléfono</th>
                            <th>Email</th>
                            <th>Edad</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($patients as $patient)
                        <tr>
                            <td>{{ $patient->full_name }}</td>
                            <td>{{ $patient->mobile_phone ?? $patient->home_phone ?? 'N/A' }}</td>
                            <td>{{ $patient->email ?? 'N/A' }}</td>
                            <td>{{ $patient->age }} años</td>
                            <td>
                                <a href="{{ route('patients.show', $patient) }}" class="btn btn-sm btn-info">Ver</a>
                                <a href="{{ route('patients.edit', $patient) }}" class="btn btn-sm btn-warning">Editar</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center">
                {{ $patients->links() }}
            </div>
        @else
            <div class="text-center py-4">
                <p class="text-muted">No hay pacientes registrados aún.</p>
                <a href="{{ route('patients.create') }}" class="btn btn-primary">Crear Primer Paciente</a>
            </div>
        @endif
    </div>
</div>
@endsection

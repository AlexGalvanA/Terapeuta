@extends('layouts.app')

@section('title', $patient->full_name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>{{ $patient->full_name }}</h1>
    <div>
        <a href="{{ route('patients.edit', $patient) }}" class="btn btn-warning">Editar</a>
        <a href="{{ route('patients.index') }}" class="btn btn-secondary">Volver</a>
    </div>
</div>

<div class="row">
    <!-- Datos Personales -->
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Datos Personales</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="40%">Nombre completo:</th>
                        <td>{{ $patient->full_name }}</td>
                    </tr>
                    <tr>
                        <th>Fecha de nacimiento:</th>
                        <td>{{ $patient->birth_date->format('d/m/Y') }}</td>
                    </tr>
                    <tr>
                        <th>Edad:</th>
                        <td>{{ $patient->age }} años</td>
                    </tr>
                    <tr>
                        <th>Sexo:</th>
                        <td>{{ $patient->gender == 'male' ? 'Masculino' : 'Femenino' }}</td>
                    </tr>
                    <tr>
                        <th>Estado civil:</th>
                        <td>
                            @switch($patient->marital_status)
                                @case('single') Soltero @break
                                @case('married') Casado @break
                                @case('divorced') Divorciado @break
                                @case('widowed') Viudo @break
                                @case('free_union') Unión Libre @break
                                @default No especificado
                            @endswitch
                        </td>
                    </tr>
                    <tr>
                        <th>Ocupación:</th>
                        <td>{{ $patient->occupation ?? 'No especificado' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <!-- Información de Contacto -->
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Información de Contacto</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="40%">Email:</th>
                        <td>{{ $patient->email ?? 'No especificado' }}</td>
                    </tr>
                    <tr>
                        <th>Teléfono casa:</th>
                        <td>{{ $patient->home_phone ?? 'No especificado' }}</td>
                    </tr>
                    <tr>
                        <th>Celular:</th>
                        <td>{{ $patient->mobile_phone ?? 'No especificado' }}</td>
                    </tr>
                    <tr>
                        <th>Dirección:</th>
                        <td>{{ $patient->address ?? 'No especificado' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Información Médica -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Información Médica</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Enfermedades Crónicas</h6>
                        <p>{{ $patient->chronic_diseases ?: 'No registra' }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6>Observaciones</h6>
                        <p>{{ $patient->observations ?: 'No hay observaciones' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="d-flex justify-content-between mt-4">
    <small class="text-muted">
        Creado: {{ $patient->created_at->format('d/m/Y H:i') }} |
        Actualizado: {{ $patient->updated_at->format('d/m/Y H:i') }}
    </small>
    <div>
        <form action="{{ route('patients.destroy', $patient) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger"
                    onclick="return confirm('¿Estás seguro de eliminar este paciente?')">
                Eliminar
            </button>
        </form>
    </div>
</div>
@endsection

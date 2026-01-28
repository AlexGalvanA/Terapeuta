@extends('layouts.app')

@section('title', 'Nueva Cita')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1>Nueva Cita</h1>
        <a href="{{ route('appointments.calendar') }}" class="btn btn-secondary btn-sm">
            ← Volver al Calendario
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('appointments.store') }}" method="POST" id="appointmentForm">
            @csrf

            <div class="row">
                <div class="col-md-6">
                    <!-- Tipo de Paciente -->
                    <div class="mb-3">
                        <label class="form-label">Tipo de Paciente *</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="patient_type" id="patient_existing" value="existing" checked>
                            <label class="form-check-label" for="patient_existing">Paciente Existente</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="patient_type" id="patient_new" value="new">
                            <label class="form-check-label" for="patient_new">Paciente Nuevo</label>
                        </div>
                    </div>

                    <!-- Campos para Paciente Existente -->
                    <div id="existing-patient-fields">
                        <div class="mb-3">
                            <label for="patient_id" class="form-label">Seleccionar Paciente *</label>
                            <select class="form-select @error('patient_id') is-invalid @enderror"
                                    id="patient_id" name="patient_id">
                                <option value="">Seleccionar paciente...</option>
                                @foreach($patients as $patient)
                                    <option value="{{ $patient->id }}" {{ old('patient_id') == $patient->id ? 'selected' : '' }}>
                                        {{ $patient->full_name }} - {{ $patient->mobile_phone ?? $patient->home_phone ?? 'Sin teléfono' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('patient_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Campos para Paciente Nuevo -->
                    <div id="new-patient-fields" style="display: none;">
                        <div class="mb-3">
                            <label for="walk_in_name" class="form-label">Nombre Completo *</label>
                            <input type="text" class="form-control @error('walk_in_name') is-invalid @enderror"
                                   id="walk_in_name" name="walk_in_name" value="{{ old('walk_in_name') }}"
                                   placeholder="Nombre del paciente nuevo">
                            @error('walk_in_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="walk_in_phone" class="form-label">Teléfono *</label>
                            <input type="tel" class="form-control @error('walk_in_phone') is-invalid @enderror"
                                   id="walk_in_phone" name="walk_in_phone" value="{{ old('walk_in_phone') }}"
                                   placeholder="Número de contacto">
                            @error('walk_in_phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="walk_in_email" class="form-label">Email</label>
                            <input type="email" class="form-control @error('walk_in_email') is-invalid @enderror"
                                   id="walk_in_email" name="walk_in_email" value="{{ old('walk_in_email') }}"
                                   placeholder="Email (opcional)">
                            @error('walk_in_email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <!-- Información de la Cita -->
                    <div class="mb-3">
                        <label for="appointment_date" class="form-label">Fecha de la Cita *</label>
                        <input type="date" class="form-control @error('appointment_date') is-invalid @enderror"
                               id="appointment_date" name="appointment_date" value="{{ old('appointment_date', date('Y-m-d')) }}" required>
                        @error('appointment_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="appointment_time" class="form-label">Hora de la Cita *</label>
                        <input type="time" class="form-control @error('appointment_time') is-invalid @enderror"
                               id="appointment_time" name="appointment_time" value="{{ old('appointment_time', '09:00') }}" required>
                        @error('appointment_time')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="duration" class="form-label">Duración (minutos) *</label>
                        <select class="form-select @error('duration') is-invalid @enderror"
                                id="duration" name="duration" required>
                            <option value="30" {{ old('duration', 60) == 30 ? 'selected' : '' }}>30 minutos</option>
                            <option value="45" {{ old('duration', 60) == 45 ? 'selected' : '' }}>45 minutos</option>
                            <option value="60" {{ old('duration', 60) == 60 ? 'selected' : '' }}>1 hora</option>
                            <option value="90" {{ old('duration', 60) == 90 ? 'selected' : '' }}>1 hora 30 min</option>
                            <option value="120" {{ old('duration', 60) == 120 ? 'selected' : '' }}>2 horas</option>
                        </select>
                        @error('duration')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="type" class="form-label">Tipo de Cita *</label>
                        <select class="form-select @error('type') is-invalid @enderror"
                                id="type" name="type" required>
                            <option value="consultation" {{ old('type') == 'consultation' ? 'selected' : '' }}>Consulta</option>
                            <option value="evaluation" {{ old('type') == 'evaluation' ? 'selected' : '' }}>Evaluación</option>
                            <option value="follow_up" {{ old('type') == 'follow_up' ? 'selected' : '' }}>Seguimiento</option>
                            <option value="therapy" {{ old('type') == 'therapy' ? 'selected' : '' }}>Terapia</option>
                            <option value="emergency" {{ old('type') == 'emergency' ? 'selected' : '' }}>Emergencia</option>
                            <option value="other" {{ old('type') == 'other' ? 'selected' : '' }}>Otro</option>
                        </select>
                        @error('type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Notas -->
            <div class="mb-3">
                <label for="notes" class="form-label">Notas</label>
                <textarea class="form-control @error('notes') is-invalid @enderror"
                          id="notes" name="notes" rows="3"
                          placeholder="Observaciones, motivo de la consulta...">{{ old('notes') }}</textarea>
                @error('notes')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                <button type="submit" class="btn btn-primary">Crear Cita</button>
                <a href="{{ route('appointments.calendar') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const patientTypeRadios = document.querySelectorAll('input[name="patient_type"]');
    const existingFields = document.getElementById('existing-patient-fields');
    const newFields = document.getElementById('new-patient-fields');
    const patientSelect = document.getElementById('patient_id');
    const walkInName = document.getElementById('walk_in_name');
    const walkInPhone = document.getElementById('walk_in_phone');

    // Función para mostrar/ocultar campos según el tipo de paciente
    function togglePatientFields() {
        const selectedType = document.querySelector('input[name="patient_type"]:checked').value;

        if (selectedType === 'existing') {
            existingFields.style.display = 'block';
            newFields.style.display = 'none';
            patientSelect.required = true;
            walkInName.required = false;
            walkInPhone.required = false;
        } else {
            existingFields.style.display = 'none';
            newFields.style.display = 'block';
            patientSelect.required = false;
            walkInName.required = true;
            walkInPhone.required = true;
        }
    }

    // Escuchar cambios en los radio buttons
    patientTypeRadios.forEach(radio => {
        radio.addEventListener('change', togglePatientFields);
    });

    // Inicializar estado
    togglePatientFields();

    // Validación del formulario antes de enviar
    document.getElementById('appointmentForm').addEventListener('submit', function(e) {
        const selectedType = document.querySelector('input[name="patient_type"]:checked').value;

        if (selectedType === 'existing' && !patientSelect.value) {
            e.preventDefault();
            alert('Por favor selecciona un paciente existente.');
            return false;
        }

        if (selectedType === 'new' && (!walkInName.value || !walkInPhone.value)) {
            e.preventDefault();
            alert('Por favor completa el nombre y teléfono del paciente nuevo.');
            return false;
        }
    });
});
</script>
@endsection

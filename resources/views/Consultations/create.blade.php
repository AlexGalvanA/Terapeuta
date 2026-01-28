@php
use Illuminate\Support\Str;
@endphp

@extends('layouts.app')

@section('title', 'Nueva Consulta - ' . $patient->full_name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1>Nueva Consulta - {{ $patient->full_name }}</h1>
        <a href="{{ route('patients.consultations.index', $patient) }}" class="btn btn-secondary btn-sm">
            ← Volver a consultas
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('patients.consultations.store', $patient) }}" method="POST">
            @csrf

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="consultation_date" class="form-label">Fecha de Consulta *</label>
                        <input type="date" class="form-control @error('consultation_date') is-invalid @enderror"
                               id="consultation_date" name="consultation_date"
                               value="{{ old('consultation_date', date('Y-m-d')) }}" required>
                        @error('consultation_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="consultation_time" class="form-label">Hora (opcional)</label>
                        <input type="time" class="form-control @error('consultation_time') is-invalid @enderror"
                               id="consultation_time" name="consultation_time"
                               value="{{ old('consultation_time') }}">
                        @error('consultation_time')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="session_type" class="form-label">Tipo de Sesión *</label>
                        <select class="form-select @error('session_type') is-invalid @enderror"
                                id="session_type" name="session_type" required>
                            <option value="">Seleccionar tipo...</option>
                            <option value="initial_evaluation" {{ old('session_type') == 'initial_evaluation' ? 'selected' : '' }}>Evaluación Inicial</option>
                            <option value="individual_therapy" {{ old('session_type') == 'individual_therapy' ? 'selected' : '' }}>Terapia Individual</option>
                            <option value="family_therapy" {{ old('session_type') == 'family_therapy' ? 'selected' : '' }}>Terapia Familiar</option>
                            <option value="couples_therapy" {{ old('session_type') == 'couples_therapy' ? 'selected' : '' }}>Terapia de Pareja</option>
                            <option value="group_therapy" {{ old('session_type') == 'group_therapy' ? 'selected' : '' }}>Terapia Grupal</option>
                            <option value="crisis_intervention" {{ old('session_type') == 'crisis_intervention' ? 'selected' : '' }}>Intervención en Crisis</option>
                            <option value="follow_up" {{ old('session_type') == 'follow_up' ? 'selected' : '' }}>Seguimiento</option>
                            <option value="other" {{ old('session_type') == 'other' ? 'selected' : '' }}>Otro</option>
                        </select>
                        @error('session_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="status" class="form-label">Estado *</label>
                        <select class="form-select @error('status') is-invalid @enderror"
                                id="status" name="status" required>
                            <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>Completada</option>
                            <option value="scheduled" {{ old('status') == 'scheduled' ? 'selected' : '' }}>Programada</option>
                            <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>Cancelada</option>
                            <option value="no_show" {{ old('status') == 'no_show' ? 'selected' : '' }}>No se presentó</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Información Financiera -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="fee" class="form-label">Honorarios ($)</label>
                        <input type="number" step="0.01" class="form-control @error('fee') is-invalid @enderror"
                               id="fee" name="fee" value="{{ old('fee') }}"
                               placeholder="0.00">
                        @error('fee')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="next_appointment" class="form-label">Próxima Cita</label>
                        <input type="date" class="form-control @error('next_appointment') is-invalid @enderror"
                               id="next_appointment" name="next_appointment"
                               value="{{ old('next_appointment') }}">
                        @error('next_appointment')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" id="payment_received"
                       name="payment_received" value="1" {{ old('payment_received') ? 'checked' : '' }}>
                <label class="form-check-label" for="payment_received">
                    Pago recibido
                </label>
            </div>

            <!-- Historial Clínico -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">📝 Historial Clínico</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="reason_visit" class="form-label">Motivo de Consulta</label>
                        <textarea class="form-control @error('reason_visit') is-invalid @enderror"
                                  id="reason_visit" name="reason_visit" rows="3"
                                  placeholder="Motivo principal de la consulta, quejas principales...">{{ old('reason_visit') }}</textarea>
                        @error('reason_visit')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="subjective" class="form-label">Subjetivo</label>
                        <textarea class="form-control @error('subjective') is-invalid @enderror"
                                  id="subjective" name="subjective" rows="3"
                                  placeholder="Lo que el paciente reporta, historia, percepciones...">{{ old('subjective') }}</textarea>
                        @error('subjective')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="objective" class="form-label">Objetivo</label>
                        <textarea class="form-control @error('objective') is-invalid @enderror"
                                  id="objective" name="objective" rows="3"
                                  placeholder="Observaciones del terapeuta, hallazgos, conductas observadas...">{{ old('objective') }}</textarea>
                        @error('objective')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="assessment" class="form-label">Evaluación</label>
                        <textarea class="form-control @error('assessment') is-invalid @enderror"
                                  id="assessment" name="assessment" rows="3"
                                  placeholder="Análisis, impresión diagnóstica, progreso...">{{ old('assessment') }}</textarea>
                        @error('assessment')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="plan" class="form-label">Plan de Tratamiento</label>
                        <textarea class="form-control @error('plan') is-invalid @enderror"
                                  id="plan" name="plan" rows="3"
                                  placeholder="Objetivos, estrategias, plan a seguir...">{{ old('plan') }}</textarea>
                        @error('plan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="treatment_applied" class="form-label">Tratamiento Aplicado</label>
                        <textarea class="form-control @error('treatment_applied') is-invalid @enderror"
                                  id="treatment_applied" name="treatment_applied" rows="3"
                                  placeholder="Técnicas utilizadas, intervenciones realizadas...">{{ old('treatment_applied') }}</textarea>
                        @error('treatment_applied')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="prescriptions" class="form-label">Indicaciones/Medicamentos</label>
                        <textarea class="form-control @error('prescriptions') is-invalid @enderror"
                                  id="prescriptions" name="prescriptions" rows="3"
                                  placeholder="Medicamentos recetados, ejercicios, tareas...">{{ old('prescriptions') }}</textarea>
                        @error('prescriptions')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="recommendations" class="form-label">Recomendaciones</label>
                        <textarea class="form-control @error('recommendations') is-invalid @enderror"
                                  id="recommendations" name="recommendations" rows="3"
                                  placeholder="Recomendaciones para el paciente...">{{ old('recommendations') }}</textarea>
                        @error('recommendations')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label">Notas Adicionales</label>
                        <textarea class="form-control @error('notes') is-invalid @enderror"
                                  id="notes" name="notes" rows="3"
                                  placeholder="Otras observaciones...">{{ old('notes') }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <button type="submit" class="btn btn-primary">Guardar Consulta</button>
                <a href="{{ route('patients.consultations.index', $patient) }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection

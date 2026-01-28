@extends('layouts.app')

@section('title', 'Subir Estudio - ' . $patient->full_name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1>Subir Estudio para {{ $patient->full_name }}</h1>
        <a href="{{ route('patients.studies.index', $patient) }}" class="btn btn-secondary btn-sm">
            ← Volver a estudios
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('patients.studies.store', $patient) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="type" class="form-label">Tipo de Estudio *</label>
                        <select class="form-select @error('type') is-invalid @enderror"
                                id="type" name="type" required>
                            <option value="">Seleccionar tipo...</option>
                            <option value="clinical_analysis" {{ old('type') == 'clinical_analysis' ? 'selected' : '' }}>
                                Análisis Clínicos
                            </option>
                            <option value="radiography" {{ old('type') == 'radiography' ? 'selected' : '' }}>
                                Radiografía
                            </option>
                        </select>
                        @error('type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="name" class="form-label">Nombre del Estudio *</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror"
                               id="name" name="name" value="{{ old('name') }}"
                               placeholder="Ej: Análisis de sangre completo" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="study_date" class="form-label">Fecha del Estudio *</label>
                        <input type="date" class="form-control @error('study_date') is-invalid @enderror"
                               id="study_date" name="study_date" value="{{ old('study_date') }}" required>
                        @error('study_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="study_file" class="form-label">Archivo PDF *</label>
                        <input type="file" class="form-control @error('study_file') is-invalid @enderror"
                               id="study_file" name="study_file" accept=".pdf" required>
                        @error('study_file')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Solo archivos PDF. Máximo 10MB.</div>
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label">Notas</label>
                        <textarea class="form-control @error('notes') is-invalid @enderror"
                                  id="notes" name="notes" rows="4"
                                  placeholder="Observaciones adicionales...">{{ old('notes') }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                <button type="submit" class="btn btn-primary">Subir Estudio</button>
                <a href="{{ route('patients.studies.index', $patient) }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection

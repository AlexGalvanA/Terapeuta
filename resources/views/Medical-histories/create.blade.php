@extends('layouts.app')

@section('title', 'Subir Documento - ' . $patient->full_name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1>Subir Documento para {{ $patient->full_name }}</h1>
        <a href="{{ route('patients.medical-histories.index', $patient) }}" class="btn btn-secondary btn-sm">
            ← Volver a historia clínica
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('patients.medical-histories.store', $patient) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nombre del Documento *</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror"
                               id="name" name="name" value="{{ old('name') }}"
                               placeholder="Ej: Historial completo, Consulta inicial, Evolución..." required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="document_date" class="form-label">Fecha del Documento *</label>
                        <input type="date" class="form-control @error('document_date') is-invalid @enderror"
                               id="document_date" name="document_date" value="{{ old('document_date') }}" required>
                        @error('document_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="document_file" class="form-label">Archivo PDF *</label>
                        <input type="file" class="form-control @error('document_file') is-invalid @enderror"
                               id="document_file" name="document_file" accept=".pdf" required>
                        @error('document_file')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Solo archivos PDF. Máximo 10MB.</div>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Descripción</label>
                <textarea class="form-control @error('description') is-invalid @enderror"
                          id="description" name="description" rows="4"
                          placeholder="Descripción del documento, observaciones, motivo...">{{ old('description') }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                <button type="submit" class="btn btn-success">Subir Documento</button>
                <a href="{{ route('patients.medical-histories.index', $patient) }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection

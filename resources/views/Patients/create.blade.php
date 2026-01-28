@extends('layouts.app')

@section('title', 'Nuevo Paciente')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Nuevo Paciente</h1>
        <a href="{{ route('patients.index') }}" class="btn btn-secondary">Volver</a>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('patients.store') }}" method="POST">
                @csrf

                <div class="row">
                    <!-- Datos Personales -->
                    <div class="col-md-6">
                        <h5 class="mb-3">Datos Personales</h5>

                        <div class="mb-3">
                            <label for="first_name" class="form-label">Nombre(s) *</label>
                            <input type="text" class="form-control @error('first_name') is-invalid @enderror"
                                id="first_name" name="first_name" value="{{ old('first_name') }}" required>
                            @error('first_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="paternal_last_name" class="form-label">Apellido Paterno *</label>
                            <input type="text" class="form-control @error('paternal_last_name') is-invalid @enderror"
                                id="paternal_last_name" name="paternal_last_name" value="{{ old('paternal_last_name') }}"
                                required>
                            @error('paternal_last_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="maternal_last_name" class="form-label">Apellido Materno</label>
                            <input type="text" class="form-control @error('maternal_last_name') is-invalid @enderror"
                                id="maternal_last_name" name="maternal_last_name" value="{{ old('maternal_last_name') }}">
                            @error('maternal_last_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="birth_date" class="form-label">Fecha de Nacimiento *</label>
                            <input type="date" class="form-control @error('birth_date') is-invalid @enderror"
                                id="birth_date" name="birth_date" value="{{ old('birth_date') }}" required>
                            @error('birth_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Sexo *</label>
                            <div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gender" id="gender_male"
                                        value="male" {{ old('gender') == 'male' ? 'checked' : '' }} required>
                                    <label class="form-check-label" for="gender_male">Masculino</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gender" id="gender_female"
                                        value="female" {{ old('gender') == 'female' ? 'checked' : '' }} required>
                                    <label class="form-check-label" for="gender_female">Femenino</label>
                                </div>
                            </div>
                            @error('gender')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Información de Contacto -->
                    <div class="col-md-6">
                        <h5 class="mb-3">Información de Contacto</h5>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                                name="email" value="{{ old('email') }}">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="home_phone" class="form-label">Teléfono Casa</label>
                            <input type="tel" class="form-control @error('home_phone') is-invalid @enderror"
                                id="home_phone" name="home_phone" value="{{ old('home_phone') }}">
                            @error('home_phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="mobile_phone" class="form-label">Celular</label>
                            <input type="tel" class="form-control @error('mobile_phone') is-invalid @enderror"
                                id="mobile_phone" name="mobile_phone" value="{{ old('mobile_phone') }}">
                            @error('mobile_phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="occupation" class="form-label">Ocupación</label>
                            <input type="text" class="form-control @error('occupation') is-invalid @enderror"
                                id="occupation" name="occupation" value="{{ old('occupation') }}">
                            @error('occupation')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="marital_status" class="form-label">Estado Civil</label>
                            <select class="form-select @error('marital_status') is-invalid @enderror" id="marital_status"
                                name="marital_status">
                                <option value="">Seleccionar...</option>
                                <option value="single" {{ old('marital_status') == 'single' ? 'selected' : '' }}>Soltero
                                </option>
                                <option value="married" {{ old('marital_status') == 'married' ? 'selected' : '' }}>Casado
                                </option>
                                <option value="divorced" {{ old('marital_status') == 'divorced' ? 'selected' : '' }}>
                                    Divorciado</option>
                                <option value="widowed" {{ old('marital_status') == 'widowed' ? 'selected' : '' }}>Viudo
                                </option>
                                <option value="free_union" {{ old('marital_status') == 'free_union' ? 'selected' : '' }}>
                                    Unión Libre</option>
                            </select>
                            @error('marital_status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Dirección y Observaciones -->
                <div class="row mt-3">
                    <div class="col-12">
                        <div class="mb-3">
                            <label for="address" class="form-label">Dirección</label>
                            <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address" rows="2">{{ old('address') }}</textarea>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="chronic_diseases" class="form-label">Enfermedades Crónicas</label>
                            <textarea class="form-control @error('chronic_diseases') is-invalid @enderror" id="chronic_diseases"
                                name="chronic_diseases" rows="2">{{ old('chronic_diseases') }}</textarea>
                            @error('chronic_diseases')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="observations" class="form-label">Observaciones</label>
                            <textarea class="form-control @error('observations') is-invalid @enderror" id="observations" name="observations"
                                rows="3">{{ old('observations') }}</textarea>
                            @error('observations')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                    <button type="submit" class="btn btn-primary">Guardar Paciente</button>
                    <a href="{{ route('patients.index') }}" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
@endsection

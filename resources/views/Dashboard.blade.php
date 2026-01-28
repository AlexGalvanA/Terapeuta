@php
    use Carbon\Carbon;
    use Illuminate\Support\Str;
@endphp

@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>📊 Dashboard</h1>
        <div>
            <small class="text-muted">Actualizado: {{ now()->format('d/m/Y H:i') }}</small>
        </div>
    </div>

    <!-- Tarjetas de Estadísticas -->
    <div class="row">
        <!-- Total Pacientes -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Pacientes</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalPatients }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Citas Hoy -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Citas Hoy</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $todayAppointments }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-day fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Consultas Este Mes -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Consultas Este Mes</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $monthConsultations }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-stethoscope fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Ingresos del Mes -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Ingresos del Mes</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">${{ number_format($monthlyIncome, 2) }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Segunda Fila de Tarjetas -->
    <div class="row">
        <!-- Citas Esta Semana -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-secondary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">
                                Citas Esta Semana</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $weekAppointments }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-week fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Citas Este Mes -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-dark shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-dark text-uppercase mb-1">
                                Citas Este Mes</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $monthAppointments }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-alt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Estudios Recientes -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                Estudios Recientes</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $recentStudies->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-file-medical fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Acciones Rápidas -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Acciones Rápidas</div>
                            <div class="row no-gutters">
                                <div class="col-auto">
                                    <a href="{{ route('patients.create') }}" class="btn btn-primary btn-sm mb-1">+
                                        Paciente</a>
                                </div>
                                <div class="col-auto">
                                    <a href="{{ route('appointments.create') }}" class="btn btn-success btn-sm mb-1">+
                                        Cita</a>
                                </div>
                                <div class="col-auto">
                                    <a href="{{ route('consultations.all') }}" class="btn btn-info btn-sm mb-1">
                                        📝 Consultas
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Citas de Hoy -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">📅 Citas de Hoy</h6>
                    <span class="badge bg-primary">{{ $todayAppointmentsList->count() }}</span>
                </div>
                <div class="card-body">
                    @if ($todayAppointmentsList->count())
                        <div class="list-group">
                            @foreach ($todayAppointmentsList as $appointment)
                                <div class="list-group-item">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong>{{ $appointment->patient_name }}</strong>
                                            <br>
                                            <small class="text-muted">
                                                ⏰ {{ $appointment->appointment_date->format('H:i') }} -
                                                {{ $appointment->type_name }}
                                                @if ($appointment->notes)
                                                    <br>📝 {{ Str::limit($appointment->notes, 30) }}
                                                @endif
                                            </small>
                                        </div>
                                        <span
                                            class="badge bg-{{ $appointment->status == 'confirmed' ? 'success' : ($appointment->status == 'completed' ? 'secondary' : 'warning') }}">
                                            {{ $appointment->status_name }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted">No hay citas para hoy.</p>
                    @endif
                    <div class="text-center mt-3">
                        <a href="{{ route('appointments.calendar') }}" class="btn btn-primary btn-sm">
                            Ver Calendario
                        </a>
                        <a href="{{ route('appointments.create') }}" class="btn btn-success btn-sm">
                            + Nueva Cita
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Próximas Citas -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">🔄 Próximas Citas</h6>
                    <span class="badge bg-primary">{{ $upcomingAppointments->count() }}</span>
                </div>
                <div class="card-body">
                    @if ($upcomingAppointments->count())
                        <div class="list-group">
                            @foreach ($upcomingAppointments as $appointment)
                                <div class="list-group-item">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong>{{ $appointment->patient_name }}</strong>
                                            <br>
                                            <small class="text-muted">
                                                📅 {{ $appointment->appointment_date->format('d/m H:i') }} -
                                                {{ $appointment->type_name }}
                                            </small>
                                        </div>
                                        <a href="{{ route('appointments.edit', $appointment) }}"
                                            class="btn btn-info btn-sm">
                                            Ver
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted">No hay próximas citas programadas.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Pacientes Recientes -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">👥 Pacientes Recientes</h6>
                    <span class="badge bg-primary">{{ $recentPatients->count() }}</span>
                </div>
                <div class="card-body">
                    @if ($recentPatients->count())
                        <div class="list-group">
                            @foreach ($recentPatients as $patient)
                                <div class="list-group-item">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong>{{ $patient->full_name }}</strong>
                                            <br>
                                            <small class="text-muted">
                                                📧 {{ $patient->email ?? 'Sin email' }}
                                                <br>📞
                                                {{ $patient->mobile_phone ?? ($patient->home_phone ?? 'Sin teléfono') }}
                                            </small>
                                        </div>
                                        <div>
                                            <a href="{{ route('patients.show', $patient) }}" class="btn btn-info btn-sm">
                                                Ver
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted">No hay pacientes registrados.</p>
                    @endif
                    <div class="text-center mt-3">
                        <a href="{{ route('patients.create') }}" class="btn btn-success btn-sm">
                            + Nuevo Paciente
                        </a>
                        <a href="{{ route('patients.index') }}" class="btn btn-primary btn-sm">
                            Ver Todos
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Consultas Recientes -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">📝 Consultas Recientes</h6>
                    <span class="badge bg-primary">{{ $recentConsultations->count() }}</span>
                </div>
                <div class="card-body">
                    @if ($recentConsultations->count())
                        <div class="list-group">
                            @foreach ($recentConsultations as $consultation)
                                <div class="list-group-item">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong>{{ $consultation->patient->full_name }}</strong>
                                            <br>
                                            <small class="text-muted">
                                                📅 {{ $consultation->consultation_date->format('d/m/Y') }} -
                                                {{ $consultation->session_type_name }}
                                                @if ($consultation->fee)
                                                    <br>💰 ${{ number_format($consultation->fee, 2) }}
                                                @endif
                                            </small>
                                        </div>
                                        <a href="{{ route('patients.consultations.show', [$consultation->patient, $consultation]) }}"
                                            class="btn btn-info btn-sm">
                                            Ver
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted">No hay consultas recientes.</p>
                    @endif

                    <!-- BOTÓN CORREGIDO - Aquí es donde debe ir -->
                    <div class="text-center mt-3">
                        <a href="{{ route('consultations.all') }}" class="btn btn-primary btn-sm">
                            Ver Todas las Consultas
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Gráficos -->
    <div class="row">
        <div class="col-lg-4 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">📈 Citas (Últimos 7 días)</h6>
                </div>
                <div class="card-body">
                    <canvas id="appointmentsChart" width="100%" height="200"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-4 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">📊 Consultas (Últimos 7 días)</h6>
                </div>
                <div class="card-body">
                    <canvas id="consultationsChart" width="100%" height="200"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-4 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">💰 Ingresos (Últimos 7 días)</h6>
                </div>
                <div class="card-body">
                    <canvas id="incomeChart" width="100%" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Gráfico de Citas
            var appointmentsCtx = document.getElementById('appointmentsChart').getContext('2d');
            var appointmentsChart = new Chart(appointmentsCtx, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($appointmentsChartData['labels']) !!},
                    datasets: [{
                        label: 'Citas',
                        data: {!! json_encode($appointmentsChartData['data']) !!},
                        backgroundColor: '#3498db',
                        borderColor: '#2980b9',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0
                            }
                        }
                    }
                }
            });

            // Gráfico de Consultas
            var consultationsCtx = document.getElementById('consultationsChart').getContext('2d');
            var consultationsChart = new Chart(consultationsCtx, {
                type: 'line',
                data: {
                    labels: {!! json_encode($consultationsChartData['labels']) !!},
                    datasets: [{
                        label: 'Consultas',
                        data: {!! json_encode($consultationsChartData['data']) !!},
                        backgroundColor: 'rgba(46, 204, 113, 0.2)',
                        borderColor: '#2ecc71',
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0
                            }
                        }
                    }
                }
            });

            // Gráfico de Ingresos
            var incomeCtx = document.getElementById('incomeChart').getContext('2d');
            var incomeChart = new Chart(incomeCtx, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($incomeChartData['labels']) !!},
                    datasets: [{
                        label: 'Ingresos ($)',
                        data: {!! json_encode($incomeChartData['data']) !!},
                        backgroundColor: '#f39c12',
                        borderColor: '#e67e22',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return '$' + value;
                                }
                            }
                        }
                    }
                }
            });
        });
    </script>
@endpush

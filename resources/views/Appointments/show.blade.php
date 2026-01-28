<!-- Sección de Citas del Paciente -->
@if (!$patient->appointments->isEmpty())
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">📅 Citas del Paciente</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Fecha y Hora</th>
                                    <th>Tipo</th>
                                    <th>Estado</th>
                                    <th>Duración</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($patient->appointments->sortByDesc('appointment_date') as $appointment)
                                    <tr>
                                        <td>{{ $appointment->appointment_date->format('d/m/Y H:i') }}</td>
                                        <td>
                                            <span class="badge" style="background-color: {{ $appointment->color }};">
                                                {{ $appointment->type_name }}
                                            </span>
                                        </td>
                                        <td>
                                            <span
                                                class="badge bg-{{ $appointment->status == 'completed' ? 'success' : ($appointment->status == 'cancelled' ? 'danger' : 'warning') }}">
                                                {{ $appointment->status_name }}
                                            </span>
                                        </td>
                                        <td>{{ $appointment->duration }} min</td>
                                        <td>
                                            <a href="{{ route('appointments.edit', $appointment) }}"
                                                class="btn btn-sm btn-warning">Editar</a>
                                            <a href="{{ route('appointments.calendar') }}"
                                                class="btn btn-sm btn-info">Ver en Calendario</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif

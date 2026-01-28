<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calendario de Citas - App Terapeuta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css' rel='stylesheet' />
    <style>
        .sidebar {
            min-height: calc(100vh - 56px);
            background-color: #f8f9fa;
            border-right: 1px solid #dee2e6;
        }
        .sidebar .nav-link {
            color: #333;
            padding: 0.75rem 1rem;
            border-radius: 0.375rem;
            margin: 0.125rem 0.5rem;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: #0d6efd;
            color: white;
        }
        #calendar {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .fc-event {
            cursor: pointer;
        }
        .walk-in-event {
            border-left: 4px solid #ffc107 !important;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('patients.index') }}">
                <strong>App Terapeuta</strong>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link text-white" href="{{ route('appointments.create') }}">
                            + Nueva Cita
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar d-md-block collapse" id="sidebarMenu">
                <div class="position-sticky pt-3">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('patients.index') }}">
                                👥 Pacientes
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="{{ route('appointments.calendar') }}">
                                📅 Calendario
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('appointments.create') }}">
                                ➕ Nueva Cita
                            </a>
                        </li>
                        <li class="nav-item mt-4">
                            <hr>
                            <small class="text-muted px-3">LEGENDAS</small>
                        </li>
                        <li class="nav-item">
                            <div class="px-3 py-1">
                                <small>
                                    <span class="badge bg-primary">●</span> Consulta<br>
                                    <span class="badge bg-purple">●</span> Evaluación<br>
                                    <span class="badge bg-success">●</span> Seguimiento<br>
                                    <span class="badge bg-danger">●</span> Terapia<br>
                                    <span class="badge bg-warning">●</span> Emergencia<br>
                                    <span class="badge bg-secondary">●</span> Otro<br>
                                    <span class="border-warning border-start ps-2">Borde amarillo = Paciente nuevo</span>
                                </small>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Contenido Principal -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1>📅 Calendario de Citas</h1>
                    <a href="{{ route('appointments.create') }}" class="btn btn-primary">
                        + Nueva Cita
                    </a>
                </div>

                <div id="calendar"></div>
            </main>
        </div>
    </div>

    <!-- Modal para detalles de cita -->
    <div class="modal fade" id="appointmentModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detalles de la Cita</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="appointmentDetails">
                    <!-- Los detalles se cargarán aquí via JavaScript -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <a href="#" class="btn btn-primary" id="editAppointmentBtn">Editar</a>
                    <form method="POST" class="d-inline" id="deleteAppointmentForm">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('¿Eliminar esta cita?')">Eliminar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js'></script>
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/locales/es.js'></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var calendarEl = document.getElementById('calendar');
            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'timeGridWeek',
                locale: 'es',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek'
                },
                buttonText: {
                    today: 'Hoy',
                    month: 'Mes',
                    week: 'Semana',
                    day: 'Día',
                    list: 'Lista'
                },
                events: '{{ route("appointments.api") }}',
                eventClick: function(info) {
                    var event = info.event;
                    var extendedProps = event.extendedProps;

                    // Construir contenido del modal
                    var modalContent = `
                        <p><strong>Paciente:</strong> ${extendedProps.patient_name}</p>
                        <p><strong>Tipo:</strong> ${extendedProps.type}</p>
                        <p><strong>Estado:</strong> ${extendedProps.status}</p>
                        <p><strong>Teléfono:</strong> ${extendedProps.phone || 'No especificado'}</p>
                        <p><strong>Inicio:</strong> ${event.start.toLocaleString('es-ES')}</p>
                        <p><strong>Fin:</strong> ${event.end.toLocaleString('es-ES')}</p>
                        ${extendedProps.notes ? `<p><strong>Notas:</strong> ${extendedProps.notes}</p>` : ''}
                        ${extendedProps.is_walk_in ? '<p><span class="badge bg-warning">Paciente Nuevo</span></p>' : ''}
                    `;

                    document.getElementById('appointmentDetails').innerHTML = modalContent;
                    document.getElementById('editAppointmentBtn').href = '/appointments/' + event.id + '/edit';
                    document.getElementById('deleteAppointmentForm').action = '/appointments/' + event.id;

                    var modal = new bootstrap.Modal(document.getElementById('appointmentModal'));
                    modal.show();
                },
                eventDidMount: function(info) {
                    if (info.event.extendedProps.is_walk_in) {
                        info.el.classList.add('walk-in-event');
                    }
                },
                slotMinTime: '08:00:00',
                slotMaxTime: '20:00:00',
                allDaySlot: false,
                nowIndicator: true,
                navLinks: true,
                editable: false,
                selectable: false
            });

            calendar.render();
        });
    </script>
</body>
</html>

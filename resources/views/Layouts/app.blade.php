<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - App Terapeuta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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

        .main-content {
            padding: 20px;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                top: 56px;
                left: -100%;
                width: 250px;
                height: calc(100vh - 56px);
                transition: left 0.3s ease;
                z-index: 1000;
            }

            .sidebar.show {
                left: 0;
            }

            .main-content {
                padding: 15px;
            }
        }
    </style>
</head>

<body>
    <!-- Navbar Superior COMPLETO -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('patients.index') }}">
                <strong>App Terapeuta</strong>
            </a>

            <!-- Botón toggle para móviles -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Este es el div que se colapsa en móviles -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <button class="btn btn-outline-light btn-sm" type="button" data-bs-toggle="collapse"
                            data-bs-target="#sidebarMenu">
                            ☰ Menú
                        </button>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar collapse d-md-block" id="sidebarMenu">
                <div class="position-sticky pt-3">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('patients*') ? 'active' : '' }}"
                                href="{{ route('patients.index') }}">
                                👥 Pacientes
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('appointments*') ? 'active' : '' }}" href="#"
                                style="opacity: 0.6;">
                                📅 Citas (Próximamente)
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('reports*') ? 'active' : '' }}" href="#"
                                style="opacity: 0.6;">
                                📊 Reportes (Próximamente)
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('calendar*') ? 'active' : '' }}" href="#"
                                style="opacity: 0.6;">
                                🗓️ Calendario (Próximamente)
                            </a>
                        </li>
                        <li class="nav-item mt-4">
                            <hr>
                            <small class="text-muted px-3">CONFIGURACIÓN</small>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" style="opacity: 0.6;">
                                ⚙️ Configuración
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Contenido Principal -->
            <main class="col-md-9 ms-sm-auto col-lg-10 main-content">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Activar sidebar activo basado en la URL actual
        document.addEventListener('DOMContentLoaded', function() {
            const currentPath = window.location.pathname;
            const navLinks = document.querySelectorAll('.sidebar .nav-link');

            navLinks.forEach(link => {
                if (link.getAttribute('href') === currentPath) {
                    link.classList.add('active');
                }
            });

            // Cerrar sidebar en móviles al hacer clic en un enlace
            if (window.innerWidth < 768) {
                const sidebar = document.getElementById('sidebarMenu');
                const sidebarLinks = document.querySelectorAll('.sidebar .nav-link');

                sidebarLinks.forEach(link => {
                    link.addEventListener('click', function() {
                        const bsCollapse = new bootstrap.Collapse(sidebar);
                        bsCollapse.hide();
                    });
                });
            }
        });
    </script>
</body>

</html>

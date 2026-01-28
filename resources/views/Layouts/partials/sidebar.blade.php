{{--
    Sidebar principal de navegación
    - collapse: permite ocultarlo/mostrarlo en pantallas pequeñas junto al navbar-toggler
    - d-md-block: a partir de pantallas medianas se muestra siempre (no colapsado)
--}}
<div class="col-md-3 col-lg-2 sidebar collapse d-md-block"
     id="sidebarMenu"
     aria-label="Navegación principal">

    {{-- position-sticky: mantiene el menú fijo al hacer scroll dentro del sidebar --}}
    <div class="position-sticky pt-3">

        <ul class="nav flex-column">

            <!-- ================================DASHBOARD================================= -->

            <li class="nav-item">
                <a
                    {{--
                        nav-link: clase de Bootstrap
                        
                        Route::is('dashboard'): evalúa si el nombre de ruta actual es "dashboard"
                        Si es true → agrega la clase "active"
                    --}}
                    class="nav-link {{ Route::is('dashboard') ? 'active' : '' }}"

                    {{-- enlace hacia la ruta del dashboard --}}
                    href="{{ route('dashboard') }}"

                    {{-- aria-current="page": mejora accesibilidad indicando que es la página actual --}}
                    aria-current="{{ Route::is('dashboard') ? 'page' : false }}"
                >
                    <span class="me-1" aria-hidden="true">📊</span>
                    <span>Dashboard</span>
                </a>
            </li>


            <!-- ================================
                 PACIENTES
            ================================= -->
            <li class="nav-item">
                <a
                    {{--
                        Route::is('patients.*') coincide con TODAS las rutas que empiecen con:
                        patients.index
                        patients.create
                        patients.edit
                        patients.show
                        etc.
                    --}}
                    class="nav-link {{ Route::is('patients.*') ? 'active' : '' }}"
                    href="{{ route('patients.index') }}"
                    aria-current="{{ Route::is('patients.*') ? 'page' : false }}"
                >
                    <span class="me-1" aria-hidden="true">👥</span>
                    <span>Pacientes</span>
                </a>
            </li>


            <!-- ================================
                 CALENDARIO / CITAS
            ================================= -->
            <li class="nav-item">
                <a
                    {{--
                        Se activa si la ruta actual es:
                        appointments.*  → citas (todas)
                        calendar.*      → calendario
                    --}}
                    class="nav-link {{ Route::is('appointments.*') || Route::is('calendar.*') ? 'active' : '' }}"
                    href="{{ route('appointments.calendar') }}"
                    aria-current="{{ (Route::is('appointments.*') || Route::is('calendar.*')) ? 'page' : false }}"
                >
                    <span class="me-1" aria-hidden="true">📅</span>
                    <span>Calendario</span>
                </a>
            </li>


            <!-- ================================
                 CONSULTAS
            ================================= -->
            <li class="nav-item">
                <a
                    {{-- Activo si la ruta actual está dentro del grupo consultations.* --}}
                    class="nav-link {{ Route::is('consultations.*') ? 'active' : '' }}"
                    href="{{ route('consultations.all') }}"
                    aria-current="{{ Route::is('consultations.*') ? 'page' : false }}"
                >
                    <span class="me-1" aria-hidden="true">📝</span>
                    <span>Consultas</span>
                </a>
            </li>

        </ul>
    </div>
</div>

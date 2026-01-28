<!-- METADATOS BÁSICOS DEL DOCUMENTO HTML -->
<meta charset="UTF-8">
<!-- Define la codificación de caracteres como UTF-8 para soportar caracteres en español (ñ, acentos, etc.) -->

<meta name="viewport" content="width=device-width, initial-scale=1.0">
<!-- Configura la vista para que sea responsive en dispositivos móviles:
     - width=device-width: el ancho sigue el ancho del dispositivo
     - initial-scale=1.0: zoom inicial al 100% -->

<title>@yield('title', 'App Terapeuta')</title>
<!-- Título de la página web que aparece en la pestaña del navegador:
     - @yield('title'): toma el título definido en cada vista
     - 'App Terapeuta': título por defecto si la vista no define uno -->

<!-- HOJAS DE ESTILO EXTERNAS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Carga Bootstrap 5 desde CDN - Framework CSS para diseño responsive y componentes predefinidos -->

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<!-- Carga Font Awesome 6 para usar íconos (emojis visuales como 📊, 👥, etc.) -->

<!-- ESTILOS CSS PERSONALIZADOS PARA LA APLICACIÓN -->
<style>
    /* CONTENEDOR DEL MENÚ LATERAL (SIDEBAR) */
    .sidebar {
        min-height: calc(100vh - 56px);
        /* Calcula la altura mínima: 100% del alto visible (viewport height) menos 56px de la barra de navegación */

        background-color: #f8f9fa;
        /* Color de fondo gris muy claro (el mismo que usa Bootstrap para fondos secundarios) */

        border-right: 1px solid #dee2e6;
        /* Línea divisoria delgada en el lado derecho con color gris claro */
    }

    /* ESTILOS PARA LOS ENLACES DEL MENÚ LATERAL */
    .sidebar .nav-link {
        color: #333;
        /* Color de texto oscuro casi negro para buen contraste sobre fondo gris */

        padding: 0.75rem 1rem;
        /* Espaciado interno: 0.75rem (12px) arriba/abajo, 1rem (16px) izquierda/derecha */

        border-radius: 0.375rem;
        /* Esquinas redondeadas de 0.375rem (6px) para un look moderno */

        margin: 0.125rem 0.5rem;
        /* Margen exterior: 0.125rem (2px) arriba/abajo, 0.5rem (8px) izquierda/derecha */
    }

    /* ESTILOS PARA ESTADOS INTERACTIVOS DE LOS ENLACES */
    .sidebar .nav-link:hover,        /* Cuando el usuario pasa el mouse sobre el enlace */
    .sidebar .nav-link.active {      /* Cuando el enlace corresponde a la página actual */
        background-color: #0d6efd;
        /* Fondo azul (color primario de Bootstrap) */

        color: white;
        /* Texto blanco para máximo contraste sobre fondo azul */
    }

    /* CONTENEDOR DEL CONTENIDO PRINCIPAL */
    .main-content {
        padding: 20px;
        /* Espaciado interno de 20px en todos los lados del área de contenido */
    }

    /* MEDIA QUERY PARA DISPOSITIVOS MÓVILES (ancho máximo de 768px) */
    @media (max-width: 768px) {
        /* SIDEBAR EN DISPOSITIVOS MÓVILES */
        .sidebar {
            position: fixed;
            /* Posicionamiento fijo para que flote sobre el contenido */

            top: 56px;
            /* Colocado 56px desde arriba (justo debajo de la barra de navegación) */

            left: -100%;
            /* Posicionado completamente fuera de la pantalla por la izquierda */

            width: 250px;
            /* Ancho fijo de 250px para el sidebar móvil */

            height: calc(100vh - 56px);
            /* Altura: 100% del viewport menos 56px de la barra de navegación */

            transition: left 0.3s ease;
            /* Transición suave de 0.3 segundos para animar la entrada/salida */

            z-index: 1000;
            /* Alto z-index para asegurar que esté por encima de otros elementos */
        }

        /* CLASE PARA MOSTRAR EL SIDEBAR CUANDO ESTÁ ACTIVO EN MÓVILES */
        .sidebar.show {
            left: 0;
            /* Mueve el sidebar a posición 0 (completamente visible) */
        }

        /* CONTENIDO PRINCIPAL EN MÓVILES */
        .main-content {
            padding: 15px;
            /* Reduce el padding a 15px en móviles para aprovechar mejor el espacio */
        }
    }
</style>

<!-- DIRECTIVA DE BLADE PARA QUE LAS VISTAS HIJO PUEDAN AGREGAR SUS PROPIOS ESTILOS -->
@stack('styles')
<!-- Las vistas pueden usar @push('styles') para agregar CSS específico de esa página -->

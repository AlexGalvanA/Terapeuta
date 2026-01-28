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

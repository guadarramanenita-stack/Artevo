 function applyMode(mode) {
      const body = document.body;
      const icon = document.getElementById('mode-icon');
      const toggleBtn = document.querySelector('.toggle-btn');
      const toggleLink = document.getElementById('mode-toggle');

      if (mode === 'dark') {
        body.classList.add('dark-mode');
        // Cambiar ícono a sol y texto a "Modo Claro"
        if (icon) {
          icon.setAttribute('icon', 'line-md:moon-to-sun-transition');
        }
        if (toggleLink) {
          toggleLink.setAttribute('aria-label', 'Cambiar a Modo Claro');
        }
        if (toggleBtn) {
          toggleBtn.textContent = 'Modo Claro';
        }
        localStorage.setItem('colorMode', 'dark');
      } else {
        body.classList.remove('dark-mode');
        // Cambiar ícono a luna y texto a "Modo Oscuro"
        if (icon) {
          icon.setAttribute('icon', 'line-md:sun-to-moon-transition');
        }
        if (toggleLink) {
          toggleLink.setAttribute('aria-label', 'Cambiar a Modo Oscuro');
        }
        if (toggleBtn) {
          toggleBtn.textContent = 'Modo Oscuro';
        }
        localStorage.setItem('colorMode', 'light');
      }
    }

    /* Función llamada por el evento onclick del botón */
    function toggleMode() {
      // Determina el modo futuro (si tiene dark-mode, cambiará a light, sino a dark)
      const currentMode = document.body.classList.contains('dark-mode') ? 'light' : 'dark';
      applyMode(currentMode);
    }

    /* Aplicar el modo al cargar la página */
    document.addEventListener('DOMContentLoaded', () => {
      const storedMode = localStorage.getItem('colorMode');
      
      if (storedMode) {
        // Usa la preferencia guardada
        applyMode(storedMode);
      } else {
        // Si no hay preferencia, usa la configuración del sistema operativo
        const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
        applyMode(prefersDark ? 'dark' : 'light');
      }
    });
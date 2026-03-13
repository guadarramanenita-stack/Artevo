<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Blog | ARTEVO</title>
  <!-- Iconify para iconos de modo oscuro/claro -->
  <script src="https://code.iconify.design/iconify-icon/1.0.8/iconify-icon.min.js"></script>
  <style>
    /* ---------------------------------------------------------------------- */
    /* --- VARIABLES DE MODO (Dinámico y Elegante) --- */
    /* ---------------------------------------------------------------------- */
    :root {
      /* Modo Claro (Valores por defecto) */
      --body-bg-color: #f9f9f9;
      --text-color: #1a1a1a;
      --secondary-text-color: #6a6a6a;
      --highlight-color: #000000;
      --card-bg-color: #ffffff;
      --card-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
      --link-hover-bg: rgba(0, 0, 0, 0.05);
      --hero-bg-color: #e0e0e0;
    }

    .dark-mode {
      /* Modo Oscuro */
      --body-bg-color: #121212;
      --text-color: #e0e0e0;
      --secondary-text-color: #a0a0a0;
      --highlight-color: #ffffff;
      --card-bg-color: #1e1e1e;
      --card-shadow: 0 8px 25px rgba(255, 255, 255, 0.05);
      --link-hover-bg: rgba(255, 255, 255, 0.05);
      --hero-bg-color: #000000;
    }
    /* 🌙 CONTENEDOR DEL BOTÓN EN MODO OSCURO */
.dark-mode .cart-button{
  background: transparent !important;
}

/* 🌙 BOTÓN PRINCIPAL */
.dark-mode .cart-link{
  background: linear-gradient(135deg, #6fd3b1, #4fc3a1);
  color: #0e2a24 !important;
  box-shadow: 0 6px 14px rgba(0,0,0,0.4);
}

/* HOVER */
.dark-mode .cart-link:hover{
  background: linear-gradient(135deg, #4fc3a1, #38b893);
  color: #ffffff !important;
}

    /* ---------------------------------------------------------------------- */
    /* --- ESTILOS GENERALES Y RESET --- */
    /* ---------------------------------------------------------------------- */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
      background-color: var(--body-bg-color);
      color: var(--text-color);
      transition: background-color 0.5s ease, color 0.5s ease;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    /* Ajuste de color para todos los elementos */
    body * {
      transition: color 0.3s ease, background-color 0.3s ease;
    }
    
    /* Evita que el fondo del body afecte al texto dentro de un bloque negro (footer) */
    footer * {
        color: #f5f5f5 !important;
    }

    /* ---------------------------------------------------------------------- */
    /* --- HEADER Y NAVEGACIÓN --- */
    /* ---------------------------------------------------------------------- */
    header {
      background: var(--body-bg-color);
      padding: 20px 50px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      border-bottom: 1px solid var(--secondary-text-color, #e5e5e5);
      position: sticky;
      top: 0;
      z-index: 100;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
      transition: background 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;
    }

    .dark-mode header {
        box-shadow: 0 2px 10px rgba(255, 255, 255, 0.05);
    }

    header h1 {
      font-size: 1.8rem;
      letter-spacing: 2px;
      font-weight: 700;
      color: var(--highlight-color);
    }

    nav ul {
      list-style: none;
      display: flex;
      gap: 25px;
      align-items: center;
    }

    nav ul li a {
      text-decoration: none;
      color: var(--text-color);
      font-weight: 500;
      position: relative;
      padding: 5px 0;
      transition: color 0.3s ease;
    }

    nav ul li a::after {
      content: "";
      position: absolute;
      bottom: 0;
      left: 0;
      width: 0;
      height: 2px;
      background: var(--highlight-color);
      transition: width 0.3s cubic-bezier(0.2, 0.8, 0.2, 1); /* Animación elástica */
    }

    nav ul li a:hover {
      color: var(--highlight-color);
    }

    nav ul li a:hover::after {
      width: 100%;
    }
    
    /* Estilos del Toggle Button y Utilidades */
    #mode-toggle, nav ul li a[aria-label="Carrito de compras"] {
        color: var(--highlight-color);
        transition: color 0.3s ease;
        padding: 5px;
        border-radius: 5px;
    }

    #mode-toggle:hover, nav ul li a[aria-label="Carrito de compras"]:hover {
        background-color: var(--link-hover-bg);
    }

    #mode-toggle iconify-icon {
        font-size: 1.5rem;
        color: var(--text-color);
    }

    .toggle-btn {
        background: none;
        border: none;
        color: var(--text-color);
        cursor: pointer;
        font-size: 1rem;
        margin-left: 5px;
        font-weight: 500;
    }

    /* ---------------------------------------------------------------------- */
    /* --- HERO (Encabezado del Blog) --- */
    /* ---------------------------------------------------------------------- */
    .hero {
      background: var(--hero-bg-color);
      color: var(--highlight-color);
      text-align: center;
      padding: 120px 20px;
      box-shadow: inset 0 0 50px rgba(0,0,0,0.1);
      transition: background 0.5s ease;
    }
    
    .dark-mode .hero {
        box-shadow: inset 0 0 50px rgba(255,255,255,0.05);
    }

    .hero h2 {
      font-size: clamp(2rem, 5vw, 3.5rem);
      margin-bottom: 15px;
      letter-spacing: 4px;
      font-weight: 900;
      text-transform: uppercase;
      color: var(--highlight-color);
      /* Animación sutil al cargar */
      animation: fadeInDown 1s ease-out;
    }

    .hero p {
      max-width: 700px;
      margin: 0 auto;
      font-size: 1.1rem;
      opacity: 0.8;
      color: var(--highlight-color);
      animation: fadeIn 1.5s ease-out;
    }
    
    @keyframes fadeInDown {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    /* ---------------------------------------------------------------------- */
    /* --- SECCIÓN BLOG (Posts) --- */
    /* ---------------------------------------------------------------------- */
    .blog {
      padding: 70px 20px;
      max-width: 1200px;
      margin: 40px auto;
      flex-grow: 1; /* Permite que el contenido se expanda */
    }

    .blog h3 {
      font-size: clamp(1.5rem, 3vw, 2rem);
      margin-bottom: 50px;
      text-align: center;
      color: var(--highlight-color);
      letter-spacing: 2px;
      font-weight: 700;
    }

    .posts {
      display: grid;
      /* Responsive Grid: 1 columna en móvil, 2 en tablet, 3 en desktop */
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 30px;
    }
    
    /* Estilo de la tarjeta de publicación */
    .post {
      display: block; /* Para que sea un link completo */
      text-decoration: none;
      background: var(--card-bg-color);
      border-radius: 12px;
      padding: 30px;
      box-shadow: var(--card-shadow);
      /* Transiciones para animaciones suaves */
      transition: transform 0.4s cubic-bezier(0.25, 0.8, 0.25, 1), box-shadow 0.4s ease, background-color 0.4s ease;
      overflow: hidden;
      border: 1px solid transparent;
    }
    
    /* ANIMACIÓN: Efecto de elevación y zoom sutil al pasar el ratón */
    .post:hover {
      transform: translateY(-8px) scale(1.02);
      box-shadow: 0 15px 40px rgba(0,0,0,0.15);
      border-color: var(--highlight-color);
    }
    
    .dark-mode .post:hover {
      box-shadow: 0 15px 40px rgba(255, 255, 255, 0.1);
    }

    .post-meta {
      display: block;
      font-size: 0.85rem;
      color: var(--secondary-text-color);
      margin-bottom: 10px;
      font-weight: 500;
    }

    .post h4 {
      font-size: 1.6rem;
      margin-bottom: 15px;
      color: var(--highlight-color);
      font-weight: 700;
      line-height: 1.3;
    }

    .post p {
      font-size: 1rem;
      color: var(--secondary-text-color);
      line-height: 1.6;
    }

    /* ---------------------------------------------------------------------- */
    /* --- FOOTER --- */
    /* ---------------------------------------------------------------------- */
    footer {
      background: #000;
      color: #f5f5f5;
      text-align: center;
      padding: 35px 15px;
      margin-top: 60px;
      font-size: 0.9rem;
      letter-spacing: 1px;
      box-shadow: 0 -4px 25px rgba(0,0,0,0.3);
    }
    
    /* ---------------------------------------------------------------------- */
    /* --- Responsive (Asegurando la estética en móvil) --- */
    /* ---------------------------------------------------------------------- */
    @media (max-width: 768px) {
        header {
            padding: 15px 20px;
            flex-direction: column;
        }
        nav ul {
            flex-wrap: wrap;
            justify-content: center;
            gap: 15px;
            margin-top: 10px;
        }
        .hero {
            padding: 80px 20px;
        }
        .blog {
            padding: 40px 20px;
            margin-top: 20px;
        }
        .post {
            padding: 20px;
        }
        .post h4 {
            font-size: 1.4rem;
        }
    }
  </style>
</head>
<body>

  <header>
    <h1>ARTEVO</h1>
    <nav>
      <ul>
        <li><a href="{{ url('/') }}">Inicio</a></li>
        <li><a href="{{route('about')}}">Nosotros</a></li>
        <li><a href="{{ route ('shop')}}">Tienda</a></li>
        <li><a href="{{route ('productos')}}">Productos</a></li>
        <li><a href="{{route('blog')}}">Blog</a></li>
        <li><a href="{{route('contact')}}">Contacto</a></li>
        
        <!-- >>> CONTENEDOR DE UTILIDADES <<< -->
        <li>
            <!-- Botón de Modo Oscuro/Claro -->
            <a href="#" id="mode-toggle" class="d-flex align-items-center" aria-label="Cambiar a Modo Oscuro" onclick="toggleMode()">
              <iconify-icon id="mode-icon" icon="line-md:sun-to-moon-transition"></iconify-icon>
              <!-- El botón de texto lo mostramos en PC -->
              <button class="toggle-btn d-none d-lg-inline">Cambiar Modo</button>
            </a>
        </li>
        <!-- Icono de Carrito -->
        <li><a href="{{route('cart')}}" aria-label="Carrito de compras"><iconify-icon icon="lucide:shopping-cart"></iconify-icon></a></li>
        <!-- >>> FIN DE CONTENEDOR DE UTILIDADES <<< -->
      </ul>
    </nav>
  </header>

  <section class="hero">
    <h2>El Universo ARTEVO</h2>
    <p>Sumérgete en el diseño minimalista, la tecnología y las últimas tendencias que inspiran nuestros productos. Calidad, estilo y funcionalidad definen cada entrada.</p>
  </section>

  <section class="blog">
    <h3>Últimas Entradas</h3>
    <div class="posts">

      <!-- Post 1: Diseño & Cuidado -->
      <a href="#" class="post">
        <span class="post-meta">Diseño Minimalista · 18 Septiembre 2025</span>
        <h4>La Regla de Oro: 5 claves para el cuidado de tu producto ARTEVO</h4>
        <p>Descubre cómo alargar la vida útil de nuestros artículos con simples prácticas de mantenimiento diario. El lujo está en los detalles y la durabilidad.</p>
      </a>

      <!-- Post 2: Tendencias -->
      <a href="#" class="post">
        <span class="post-meta">Tendencias 2025 · 10 Septiembre 2025</span>
        <h4>Minimalismo Funcional: La evolución del estilo en la próxima década</h4>
        <p>El estilo minimalista sigue creciendo, pero ahora debe ser funcional. Te contamos cómo nuestros productos se adaptan a esta tendencia global y por qué es esencial.</p>
      </a>

      <!-- Post 3: Comunidad -->
      <a href="#" class="post">
        <span class="post-meta">Comunidad · 2 Septiembre 2025</span>
        <h4>Inspiración Real: Historias de clientes que usan ARTEVO a diario</h4>
        <p>Conoce cómo nuestros clientes de todo el mundo utilizan los productos ARTEVO en su día a día y transforman su estilo con simpleza y sofisticación.</p>
      </a>
      
      <!-- Post 4: Tecnología -->
      <a href="#" class="post">
        <span class="post-meta">Tecnología · 25 Agosto 2025</span>
        <h4>Materiales Inteligentes: ¿Por qué elegimos estos acabados?</h4>
        <p>Una mirada profunda a la ingeniería detrás de la sensación. Explicamos la selección de materiales que garantizan la calidad y el tacto premium de ARTEVO.</p>
      </a>
      
      <!-- Post 5: Tips -->
      <a href="#" class="post">
        <span class="post-meta">Tips y Guías · 15 Agosto 2025</span>
        <h4>Guía Definitiva: Cómo integrar ARTEVO en tu entorno de trabajo</h4>
        <p>Maximiza la productividad y la estética de tu espacio. Sigue nuestros consejos para crear un entorno limpio, enfocado y totalmente ARTEVO.</p>
      </a>

    </div>
  </section>

  <footer>
    <p>&copy; 2025 ARTEVO. Todos los derechos reservados.</p>
  </footer>
  
  <script>
    // --- LÓGICA DEL MODO OSCURO/CLARO ---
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

    // Nota: No se requiere lógica adicional de JS para las animaciones, ya que se manejan con CSS hover.
    
  </script>
</body>
</html>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sobre Nosotros</title>
    <!-- Incluimos Iconify para los iconos -->
    <script src="https://code.iconify.design/iconify-icon/1.0.8/iconify-icon.min.js"></script>
    
 <style>
    .navbar {
    padding-left: 20px;
    padding-right: 20px;
}

.navbar-nav {
    margin-right: 10px;
}

        /* ---------------------------------------------------------------------- */
        /* --- VARIABLES DE MODO OSCURO/CLARO (Base Azul Elegante) --- */
        /* ---------------------------------------------------------------------- */
        :root {
            /* Modo Claro (Default) */
            --body-bg-color: #ffffff;
            --text-color-primary: #1a1a1a;
            --text-color-secondary: #555555;
            --highlight-color: #0077b6; /* Azul profundo y elegante */
            --navbar-bg: #ffffff;
            --navbar-shadow: rgba(0, 0, 0, 0.08);
            --section-bg-even: #f5f5f5; /* Gris muy claro */
            --section-bg-odd: #ffffff;
            --card-bg: #ffffff;
            --card-border: #e0e0e0;
            --card-shadow: rgba(0, 0, 0, 0.05);
            --glow-color: #0096c7; /* Azul cian para el brillo */
        }

        .dark-mode {
            /* Modo Oscuro (Dramático) */
            --body-bg-color: #0c0c0c;
            --text-color-primary: #e0e0e0;
            --text-color-secondary: #aaaaaa;
            --highlight-color: #40e0d0; /* Azul cian claro para contraste */
            --navbar-bg: #0c0c0c;
            --navbar-shadow: rgba(255, 255, 255, 0.08);
            --section-bg-even: #1a1a1a;
            --section-bg-odd: #0c0c0c;
            --card-bg: #1f1f1f;
            --card-border: #333333;
            --card-shadow: rgba(0, 0, 0, 0.4);
            --glow-color: #40e0d0; /* Azul cian para el brillo */
        }

        /* ---------------------------------------------------------------------- */
        /* --- ESTILOS GENERALES Y TRANSICIONES SUAVES --- */
        /* ---------------------------------------------------------------------- */
        * {
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }
        
        body {
            background-color: var(--body-bg-color);
            color: var(--text-color-primary);
            /* Transición principal para el efecto COOL al cambiar de modo */
            transition: 
                background-color 0.8s cubic-bezier(0.4, 0, 0.2, 1), 
                color 0.8s cubic-bezier(0.4, 0, 0.2, 1);
            opacity: 0; /* Ocultar para prevenir FOUC */
            min-height: 100vh;
        }
        
        body * {
            /* Asegurar que el color del texto base se transiciona */
            transition: color 0.4s ease-in-out;
        }

        a {
            text-decoration: none;
            color: var(--text-color-primary);
        }

        /* Header / Navbar */
        header {
            background-color: var(--navbar-bg);
            padding: 10px 0 !important;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--card-border);
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 4px 20px var(--navbar-shadow);
            /* Transición del header más rápida para el scroll */
            transition: background-color 0.8s ease-in-out, box-shadow 0.4s ease, border-color 0.4s ease;
        }

        /* Efecto de sombra más marcado al hacer scroll (Elegancia) */
        header.scrolled {
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
            border-bottom-color: var(--highlight-color);
        }

        header h1 {
            font-size: 1.8rem;
            letter-spacing: 2px;
            font-weight: 800;
            color: var(--highlight-color) !important;
            transition: color 0.3s ease;
        }

        nav ul {
            list-style: none;
            display: flex;
            align-items: center;
            gap: 30px;
            margin: 0;
            padding: 0;
        }

        /* Enlaces de navegación con transiciones más suaves */
        nav ul li a {
            font-weight: 500;
            position: relative;
            padding: 5px 0;
            color: var(--text-color-primary) !important;
            transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        nav ul li a:hover {
            color: var(--highlight-color) !important;
            transform: scale(1.05); /* Pequeño zoom elegante */
            text-shadow: 0 0 10px var(--glow-color), 0 0 5px var(--glow-color); /* Doble brillo */
        }
        
        /* Estilo para los iconos de utilidad */
        .utility-icon {
            font-size: 1.5rem;
            vertical-align: middle;
            color: var(--text-color-primary) !important;
            transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
        }
        
        #mode-toggle:hover .utility-icon,
        a[aria-label="Carrito de compras"]:hover .utility-icon {
            color: var(--highlight-color) !important;
            text-shadow: 0 0 10px var(--glow-color), 0 0 5px var(--glow-color);
            transform: scale(1.1); /* Resalte en el icono */
        }

        /* Botón de texto de modo (solo desktop) */
        .toggle-btn-text {
            color: var(--text-color-primary);
            font-size: 0.95rem;
            font-weight: 500;
            margin-left: 8px;
            transition: color 0.3s ease;
        }

        /* Hero */
        .hero {
            background: linear-gradient(rgba(0,0,0,0.65), rgba(0,0,0,0.5)), url('https://placehold.co/1600x600/111/fff?text=ARTEVO+-+EVOLUCION+Y+ARTE') center/cover fixed;
            color: #fff;
            text-align: center;
            padding: 150px 20px;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.8);
            animation: fadeIn 1.5s ease forwards;
        }

        .hero h2 {
            font-size: 3.5rem;
            margin-bottom: 20px;
            letter-spacing: 4px;
            color: #fff !important;
            /* Animación más suave y con rebote para el H2 */
            animation: slideDown 1.5s cubic-bezier(0.23, 1, 0.32, 1) forwards;
        }

        .hero p {
            max-width: 800px;
            margin: 0 auto;
            font-size: 1.2rem;
            color: #eee !important;
            /* Animación del párrafo con un pequeño retraso */
            animation: fadeIn 2.5s ease 0.5s forwards;
        }

        /* Secciones */
        section {
            padding: 80px 20px;
            max-width: 1200px;
            margin: 60px auto;
            border-radius: 12px;
            box-shadow: 0 10px 30px var(--card-shadow);
            opacity: 0;
            transform: translateY(30px);
            /* Quitamos la animación de CSS, se activa por JS/Observer */
            transition: background-color 0.8s ease-in-out, box-shadow 0.8s ease-in-out;
            animation-fill-mode: forwards; /* Mantiene el estado final de la animación */
        }

        section:nth-of-type(even):not(.hero) {
            background: var(--section-bg-even);
        }

        section:nth-of-type(odd):not(.hero) {
            background: var(--section-bg-odd);
        }

        section h3 {
            font-size: 2.2rem;
            margin-bottom: 35px;
            text-transform: uppercase;
            text-align: center;
            letter-spacing: 4px;
            position: relative;
            display: block;
            color: var(--highlight-color) !important;
        }

        section p {
            max-width: 900px;
            margin: 0 auto 25px auto;
            text-align: center;
            color: var(--text-color-secondary) !important;
            font-size: 1.05rem;
            line-height: 1.7;
        }

        /* Features/Cards */
        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-top: 50px;
        }

        .feature {
            background: var(--card-bg);
            padding: 40px;
            text-align: center;
            border: 1px solid var(--card-border);
            border-radius: 15px;
            /* Transiciones mejoradas para el efecto cool */
            transition: 
                transform 0.5s cubic-bezier(0.25, 0.8, 0.25, 1), 
                box-shadow 0.5s cubic-bezier(0.25, 0.8, 0.25, 1),
                background 0.5s ease;
            box-shadow: 0 5px 15px var(--card-shadow);
            position: relative;
            overflow: hidden;
        }

        /* Pseudo-elemento para el sutil efecto de luz/fondo al hacer hover */
        .feature::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at center, var(--glow-color) 0%, transparent 70%);
            opacity: 0;
            transition: opacity 0.5s ease;
            z-index: 1; 
            pointer-events: none;
        }
        .navbar .container {
    display: flex;
    align-items: center;
}
.navbar-collapse {
    display: flex !important;
    justify-content: flex-end;
}


.navbar-nav {
    flex-direction: row;
    align-items: center;
}


        .feature:hover {
            transform: translateY(-12px);
            /* Sombra profunda y efecto de brillo más intenso */
            box-shadow: 
                0 20px 40px rgba(0, 0, 0, 0.3), 
                0 0 40px var(--glow-color);
        }
        
        .feature:hover::before {
            opacity: 0.08; /* Muy sutil, como un halo */
        }

        .feature * {
            position: relative;
            z-index: 2; /* Asegurar que el contenido está encima del halo */
        }

        .feature h4 {
            margin-bottom: 15px;
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--highlight-color) !important;
            letter-spacing: 1px;
        }
        
        /* Icono dentro de la feature */
        .feature iconify-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
            color: var(--highlight-color) !important;
            transition: transform 0.4s ease, color 0.4s ease;
        }
        
        .feature:hover iconify-icon {
             transform: scale(1.2) rotate(5deg); /* Efecto dinámico en el icono */
        }

        /* Footer */
        footer {
            background: #111;
            color: #f5f5f5;
            text-align: center;
            padding: 40px 15px;
            margin-top: 80px;
            font-size: 0.9rem;
            letter-spacing: 1px;
            box-shadow: inset 0 10px 20px rgba(0,0,0,0.5);
            border-top: 3px solid var(--highlight-color);
            transition: border-color 0.8s ease-in-out;
        }

        footer p {
            color: #f5f5f5 !important;
        }

        /* Animaciones Keyframes */
        @keyframes fadeIn {
            from {opacity: 0;}
            to {opacity: 1;}
        }

        @keyframes slideDown {
            from {transform: translateY(-80px); opacity: 0;}
            to {transform: translateY(0); opacity: 1;}
        }

        /* Animación de entrada de secciones refinada (Fade-up con blur) */
        @keyframes fadeUp {
            0% {opacity: 0; transform: translateY(50px) scale(0.98); filter: blur(3px);}
            100% {opacity: 1; transform: translateY(0) scale(1); filter: blur(0);}
        }
        #wa-floating:hover {
            transform: scale(1.15) rotate(5deg); /* Más dinámico */
            box-shadow: 0 15px 35px rgba(0,0,0,0.6);
        }
        #wa-floating svg { width: 28px; height: 28px; fill: white; }

        /* Media Queries */
        @media (max-width: 768px) {
            header {
                padding: 15px 20px;
                gap: 10px;
            }
            nav ul {
                gap: 15px;
            }
            .hero {
                padding: 100px 20px;
            }
            .hero h2 {
                font-size: 2.5rem;
            }
            .toggle-btn-text {
                display: none;
            }
            /* Esconder texto de navegación en móvil para dejar espacio a íconos */
            nav ul li a:not([aria-label]):not([id="mode-toggle"]) {
                font-size: 0;
            }
        }
    </style>
</head>
<body>

    <header>
  <nav class="navbar navbar-expand-lg fixed-top">
  <div class="container-fluid d-flex align-items-center">


      <!-- LOGO -->
      <a class="navbar-brand me-4" href="{{ url('/') }}">
        <img src="{{ asset('images/LOGO_SHAILA-01[1].png') }}" height="45">
      </a>

      <!-- MENÚ -->
      <div class="collapse navbar-collapse show">
        <ul class="navbar-nav align-items-center gap-4 ms-auto">

        

          <li class="nav-item">
            <a class="nav-link" href="{{ url('/') }}">Inicio</a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="{{ route('about') }}">Nosotros</a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="{{ route('shop') }}">Tienda</a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="{{ route('contact') }}">Contacto</a>
          </li>

          <!-- ICONOS -->
          <li class="nav-item ms-3">
            <a href="#" onclick="toggleMode(event)">
              <iconify-icon icon="lucide:sun-medium" class="utility-icon"></iconify-icon>
            </a>
          </li>

          <li class="nav-item">
            <a href="#">
              <iconify-icon icon="lucide:shopping-cart" class="utility-icon"></iconify-icon>
            </a>
          </li>

        </ul>
      </div>

    </div>
  </nav>
</header>


    <section class="hero">
        <h2>Fusión de Arte y Evolución.</h2>
        <p>En ARTEVO, creemos en la belleza del diseño minimalista y la funcionalidad innovadora.
        Somos más que una marca;  somos un movimiento creativo que busca trasnformas lo cotidiano
        en algo extraordinario. Cada pieza nace de la unión entre arte, tecnología y visión,
        reflejando una identidad moderna, elegante y atemporal</p>
    </section>

    <!-- La animación se activa al aparecer en el viewport gracias al Intersection Observer en JS -->
    <section>
        <h3>Nuestra Historia</h3>
         <p>
        Nuestra travesía comenzó con una idea clara: simplificar sin perder esencia. Observamos
        el mundo moderno, saturado de estímulos, y entendimos que el verdadero valor está en lo
        auténtico y funcional. Desde ese momento, ARTEVO nació como un proyecto creativo que
        busca equilibrio entre estética y utilidad.
        </p>
        <p>
        A lo largo del tiempo, hemos evolucionado sin perder nuestros principios. Pasamos de
        ser un pequeño taller con grandes sueños a una comunidad de diseñadores, creadores y
        personas que comparten una misma visión: crear productos que comuniquen identidad,
        emoción y calidad artesanal, siempre respetando la estética contemporánea.
        </p>

    </section>

    <section>
        <h3>Valores Fundamentales</h3>
        <div class="features">
            <div class="feature">
                <iconify-icon icon="lucide:zap"></iconify-icon>
                <h4>Innovación Imparable</h4>
                <p>
                Creemos en el cambio constante. Buscamos nuevas ideas, tecnologías y procesos
                que nos permitan evolucionar y mejorar continuamente, manteniéndonos siempre
                a la vanguardia del diseño moderno.
                </p>

            </div>
            <div class="feature">
                <iconify-icon icon="lucide:feather"></iconify-icon>
                <h4>Diseño Intencional</h4>
                 <p>
                Nada es casual. Cada forma, color y textura cumple una función específica.
                Diseñamos con intención, eliminando lo innecesario para resaltar lo esencial
                y lograr una estética limpia y significativa.
                </p>
            </div>
            <div class="feature">
                <iconify-icon icon="lucide:gem"></iconify-icon>
                <h4>Excelencia y Detalle</h4>
                <p>
                La calidad es parte de nuestra identidad. Cuidamos cada detalle en el proceso
                de creación, asegurándonos de que cada producto cumpla con los más altos
                estándares de durabilidad, precisión y acabado.
                </p>
            </div>
            <div class="feature">
                <iconify-icon icon="lucide:users-2"></iconify-icon>
                <h4>Impacto Positivo</h4>
                <p>
                Buscamos generar un impacto más allá del producto. Queremos inspirar creatividad,
                conciencia y conexión, creando experiencias que aporten valor real a la vida
                de quienes confían en ARTEVO.
                </p>
            </div>
        </div>
    </section>

    <section>
        <h3>Visión a Futuro</h3>
        <p>
        Aspiramos a consolidarnos como un referente global en el diseño contemporáneo.
        Nuestra visión se centra en expandir nuestra huella creativa, explorar nuevas
        colaboraciones con artistas emergentes y seguir integrando innovación en cada
        proyecto que desarrollamos.
        </p>
        <p>
        En ARTEVO, entendemos el futuro como un espacio donde el arte y la evolución
        conviven de manera natural. Seguiremos creando experiencias significativas que
        reflejen nuestra esencia: diseño con propósito, identidad y emoción.
        </p>
    </section>

    <footer>
        <p>ARTEVO &copy; 2025. Todos los derechos reservados.</p>
    </footer>

    <!-- Botón Flotante de WhatsApp -->
    <a id="wa-floating" href="https://wa.me/525646002581" target="_blank" aria-label="Chatea con nosotros por WhatsApp">
      <svg viewBox="0 0 24 24" fill="white">
        <path d="M12.0003 2.00227C6.47833 2.00227 2.00454 6.47605 2.00454 12.0001C2.00454 13.9242 2.53696 15.7402 3.53588 17.2965L2.08332 22.0001L6.99965 20.5752C8.5262 21.4925 10.2798 22.0001 12.0003 22.0001C17.5222 22.0001 22.0003 17.5263 22.0003 12.0001C22.0003 6.47605 17.5265 2.00227 12.0003 2.00227ZM17.1524 15.2281C17.0784 15.395 16.9405 15.5328 16.7656 15.6068C16.5907 15.6766 16.3986 15.6766 16.195 15.5784C15.9914 15.4802 15.7483 15.2635 15.2104 14.7471C14.6725 14.2307 14.1561 13.6823 14.0043 13.5154C13.8525 13.3485 13.7146 13.2359 13.5628 13.2359C13.411 13.2359 13.2361 13.2952 13.0487 13.5154C12.8613 13.7319 12.3831 14.3056 12.3092 14.4725C12.2352 14.6394 12.1814 14.7331 12.0296 14.7331C11.8777 14.7331 11.6611 14.6738 11.4589 14.5756C11.2553 14.4774 10.4287 14.1611 9.49757 13.3485C8.75051 12.6841 8.23410 11.8159 8.08226 11.5417C7.93041 11.2675 7.78255 11.0827 7.93440 10.9309C8.04207 10.8232 8.16912 10.6853 8.29616 10.5184C8.42321 10.3515 8.47228 10.2439 8.57042 10.0272C8.66856 9.81057 8.62365 9.71694 8.57042 9.61488C8.51719 9.51282 8.08226 8.35623 7.89487 7.93988C7.72793 7.56947 7.56545 7.56947 7.42759 7.56947C7.29415 7.56947 7.10676 7.56947 6.91937 7.56947C6.73198 7.56947 6.44517 7.64344 6.18042 7.95979C5.91567 8.27187 5.25126 8.91420 5.25126 10.2384C5.25126 11.5627 6.18042 12.8378 6.31828 13.0047C6.45613 13.1717 8.23410 16.0392 10.9571 17.2796C13.6802 18.5200 14.1952 18.3575 14.7331 18.3043C15.2709 18.2511 17.2526 17.5165 17.6570 16.3116C17.7551 16.0374 17.7551 15.8082 17.6852 15.6564C17.6153 15.5046 17.4026 15.3197 17.1524 15.2281Z"/>
      </svg>
    </a>

    <script>
        // Función para aplicar el modo de color
        function applyMode(mode) {
            const body = document.body;
            const icon = document.getElementById('mode-icon');
            const toggleBtnText = document.querySelector('.toggle-btn-text'); 
            const toggleLink = document.getElementById('mode-toggle');

            if (mode === 'dark') {
                body.classList.add('dark-mode');
                
                if (icon) {
                    // Lucide: Moon-to-Sun transition para Dark Mode
                    icon.setAttribute('icon', 'lucide:moon-star'); 
                }
                if (toggleLink) {
                    toggleLink.setAttribute('aria-label', 'Cambiar a Modo Claro');
                    toggleLink.setAttribute('title', 'Cambiar a Modo Claro');
                }
                if (toggleBtnText) {
                    toggleBtnText.textContent = 'Modo Claro';
                }
                localStorage.setItem('colorMode', 'dark');
            } else {
                body.classList.remove('dark-mode');
                
                if (icon) {
                    // Lucide: Sun-to-Moon transition para Light Mode
                    icon.setAttribute('icon', 'lucide:sun-medium');
                }
                if (toggleLink) {
                    toggleLink.setAttribute('aria-label', 'Cambiar a Modo Oscuro');
                    toggleLink.setAttribute('title', 'Cambiar a Modo Oscuro');
                }
                if (toggleBtnText) {
                    toggleBtnText.textContent = 'Modo Oscuro';
                }
                localStorage.setItem('colorMode', 'light');
            }
        }

        // Función para alternar el modo de color
        function toggleMode(event) {
            if (event) event.preventDefault(); 
            const currentMode = document.body.classList.contains('dark-mode') ? 'light' : 'dark';
            applyMode(currentMode);
        }

        // Inicialización al cargar la página
        document.addEventListener('DOMContentLoaded', () => {
            const storedMode = localStorage.getItem('colorMode');
            
            if (storedMode) {
                applyMode(storedMode);
            } else {
                const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
                applyMode(prefersDark ? 'dark' : 'light');
            }
            
            // Hacemos visible el body después de aplicar el modo para evitar el FOUC
            document.body.style.opacity = 1;

            // 1. Manejo del efecto de sombra en la navegación al hacer scroll (Elegancia)
            window.addEventListener('scroll', () => {
                const header = document.querySelector('header');
                if (window.scrollY > 50) {
                    header.classList.add('scrolled');
                } else {
                    header.classList.remove('scrolled');
                }
            });

            // 2. Observador para animaciones de entrada de secciones (FadeUp con Blur)
            const sections = document.querySelectorAll('section:not(.hero)');
            const observer = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        // Aplicamos el keyframe solo cuando está en el viewport
                        entry.target.style.animation = `fadeUp 1.2s cubic-bezier(0.23, 1, 0.32, 1) forwards`;
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                rootMargin: '0px',
                threshold: 0.1 
            });

            sections.forEach(section => {
                // Preparamos las secciones para la animación (estado inicial invisible)
                section.style.opacity = 0; 
                observer.observe(section);
            });
        });
    </script>
</body>
</html>




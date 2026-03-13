<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Deseos | ARTEVO</title>
    <!-- Importación de Bootstrap 5.3 -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet"
        xintegrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
    <!-- Google Font para estilo moderno -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    <style>
        /* ---------------------------------------------------------------------- */
        /* --- 1. Variables CSS y Temas (Modo Claro/Oscuro) --- */
        /* ---------------------------------------------------------------------- */
        :root {
            /* Colores Base (Modo Claro) */
            --body-bg-color: #f5f5f5; /* Fondo más claro y uniforme */
            --text-color: #1a1a1a;
            --link-color: #007bff;
            --primary-button-bg: #000;
            --primary-button-text: #fff;

            /* Navbar y Tarjetas */
            --navbar-bg-color: #ffffff;
            --card-bg-color: #ffffff;
            --card-shadow: 0 8px 30px rgba(0, 0, 0, 0.15); /* Sombra más fuerte y elevada */
            --navbar-link-color: #1a1a1a;
            
            /* Color LED/Innovador */
            --accent-color: #0088ff; 
            /* Brillo más intenso */
            --accent-glow: 0 0 10px rgba(0, 136, 255, 0.8), 0 0 30px rgba(0, 136, 255, 0.4); 
        }

        .dark-mode {
            /* Colores Base (Modo Oscuro) */
            --body-bg-color: #0a0a0a; /* Negro profundo y uniforme */
            --text-color: #f0f0f0;
            --link-color: #9cdbff;
            --primary-button-bg: #f0f0f0;
            --primary-button-text: #1a1a1a;

            /* Navbar y Tarjetas */
            --navbar-bg-color: #121212;
            --card-bg-color: #1e1e1e;
            --card-shadow: 0 10px 40px rgba(0, 0, 0, 0.8); /* Sombra pesada */
            --navbar-link-color: #f0f0f0;
            
            /* Color LED/Innovador (Ajuste para dark mode) */
            --accent-color: #00f0ff;
            /* Brillo más intenso */
            --accent-glow: 0 0 15px rgba(0, 240, 255, 0.7), 0 0 40px rgba(0, 240, 255, 0.2); 
        }

        /* ---------------------------------------------------------------------- */
        /* --- 2. Estilos Globales y Transición --- */
        /* ---------------------------------------------------------------------- */

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--body-bg-color); /* Fondo sólido */
            color: var(--text-color);
            /* Transición principal suave y formal */
            transition: background-color 0.6s ease-in-out, color 0.6s ease-in-out;
            min-height: 100vh;
        }
        
        /* Eliminamos el blur de transición para un cambio más limpio */
        .mode-transition-effect {
            animation: fade-in-scale 0.5s ease-out forwards;
        }

        @keyframes fade-in-scale {
            0% {
                opacity: 0.8;
                transform: scale(0.99);
            }
            100% {
                opacity: 1;
                transform: scale(1);
            }
        }

        a {
            color: var(--link-color);
            transition: color 0.3s ease;
            text-decoration: none;
        }

        h1, h3, p {
            color: var(--text-color);
            transition: color 0.6s ease;
        }

        /* ---------------------------------------------------------------------- */
        /* --- 3. Navbar Elegante y 3D/LED --- */
        /* ---------------------------------------------------------------------- */

        header {
            position: sticky;
            top: 0;
            z-index: 1020;
            /* Se mantiene el efecto 3D sutil en el header */
            transform: perspective(1000px) rotateX(0deg); 
            transition: transform 0.5s ease-out, background-color 0.6s ease, box-shadow 0.6s ease;
        }

        .navbar {
            background-color: var(--navbar-bg-color) !important;
            border-bottom: 1px solid rgba(var(--text-color), 0.1);
            padding: 15px 0;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }
        
        .navbar-brand {
            font-weight: 900 !important;
            color: var(--text-color) !important;
            letter-spacing: -1px;
            text-shadow: 0 0 8px var(--accent-color), 0 0 15px rgba(var(--accent-color), 0.5); 
            position: relative;
        }

        .led-dot {
            width: 8px;
            height: 8px;
            background-color: var(--accent-color);
            box-shadow: var(--accent-glow);
            animation: pulse 2s infinite alternate;
        }
        @keyframes pulse {
            0% { box-shadow: 0 0 4px var(--accent-color); opacity: 0.8; }
            100% { box-shadow: var(--accent-glow); opacity: 1; }
        }

        .navbar-nav .nav-link {
            color: var(--navbar-link-color) !important;
            font-weight: 600;
            padding: 8px 15px;
            margin: 0 5px;
            border-radius: 5px;
            transition: background-color 0.3s, color 0.3s, transform 0.2s;
        }

        .navbar-nav .nav-link:hover {
            color: var(--accent-color) !important;
            background-color: rgba(0, 136, 255, 0.1);
            transform: translateY(-2px);
        }
        
        .dark-mode .navbar-nav .nav-link:hover {
            background-color: rgba(0, 240, 255, 0.1);
        }

        /* ---------------------------------------------------------------------- */
        /* --- 4. Estilos de Lista de Deseos (Tarjetas Elegantes) --- */
        /* ---------------------------------------------------------------------- */

        .wishlist-container {
            max-width: 1200px;
            margin: 50px auto;
            padding: 20px;
        }
        
        .wishlist-container h1 {
            font-weight: 900;
            text-shadow: 0 0 5px var(--accent-color);
            transition: text-shadow 0.6s ease;
        }


        .wishlist-item {
            display: flex; /* Asegura el layout flexible */
            align-items: center; /* Centra verticalmente */
            background: var(--card-bg-color);
            box-shadow: var(--card-shadow);
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
            border: 2px solid transparent; 
        }

        .wishlist-item:hover {
            transform: translateY(-8px);
            /* Borde de resplandor LED, más pronunciado */
            border-color: var(--accent-color);
            box-shadow: var(--card-shadow), var(--accent-glow); 
        }

        .wishlist-item img {
            width: 160px;
            height: 160px;
            object-fit: cover;
            border-radius: 10px;
            margin-right: 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
            transition: transform 0.6s ease, filter 0.6s ease;
        }

        /* Animación en hover para la imagen (Giro sutil 3D) */
        .wishlist-item:hover img {
            transform: scale(1.05) rotateZ(1deg);
            filter: brightness(1.1);
        }

        .item-info {
            flex-grow: 1; /* Permite que la información ocupe el espacio restante */
        }
        
        .item-info p {
            font-size: 0.95rem;
            color: #777; 
            margin-bottom: 10px;
        }
        
        .dark-mode .item-info p {
            color: #b0b0b0;
        }

        .item-info .price {
            font-weight: 900;
            color: var(--accent-color);
            font-size: 1.2rem;
        }

        .item-actions {
            margin-top: 15px;
            display: flex;
            gap: 15px;
        }

        /* ---------------------------------------------------------------------- */
        /* --- 5. DINAMISMO Y EFECTO DE CLIC EN BOTONES (NUEVO) --- */
        /* ---------------------------------------------------------------------- */

        .btn {
            padding: 12px 25px; 
            border-radius: 50px; 
            transition: background 0.3s, transform 0.1s ease-out, box-shadow 0.3s, color 0.3s, border-color 0.3s;
            font-weight: 700;
            user-select: none; /* Previene selección de texto */
        }

        /* Efecto de CLIC / Presión */
        .btn:active {
            transform: scale(0.95) translateY(2px) !important; /* El botón se comprime y hunde */
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.3) !important; /* Sombra de presión */
        }

        .add-cart-btn {
            background: var(--primary-button-bg);
            color: var(--primary-button-text);
            border: 2px solid var(--primary-button-bg);
        }

        .add-cart-btn:hover {
            background: var(--accent-color);
            color: #fff;
            border-color: var(--accent-color);
            transform: scale(1.03); /* Escala más sutil en hover */
            box-shadow: 0 5px 15px rgba(var(--accent-color), 0.6);
        }

        .remove-btn {
            background: transparent;
            border: 2px solid #e74c3c; /* Color de peligro para el borde */
            color: #e74c3c;
        }

        .dark-mode .remove-btn {
            border-color: #f17b7b;
            color: #f17b7b;
        }

        .remove-btn:hover {
            background: #e74c3c;
            border-color: #e74c3c;
            color: #fff;
            transform: scale(1.03);
            box-shadow: 0 5px 15px rgba(231, 76, 60, 0.4);
        }

        /* ---------------------------------------------------------------------- */
        /* --- 6. Animaciones CSS On-Scroll (Se mantienen y mejoran) --- */
        /* ---------------------------------------------------------------------- */

        .animate-on-scroll {
            opacity: 0;
            transform: translateY(30px) scale(0.98);
            transition: opacity 1s ease-out, transform 1s ease-out;
        }

        .animated {
            opacity: 1;
            transform: translateY(0) scale(1);
        }

        /* ---------------------------------------------------------------------- */
        /* --- 7. Responsive y Footer --- */
        /* ---------------------------------------------------------------------- */

        footer {
            background: var(--navbar-bg-color);
            color: var(--text-color);
            text-align: center;
            padding: 30px;
            margin-top: 60px;
            font-size: 0.9rem;
            border-top: 1px solid rgba(var(--text-color), 0.1);
            transition: background-color 0.6s ease, color 0.6s ease;
        }
        
        footer p {
            color: var(--text-color); 
        }

        @media(max-width: 768px) {
            .wishlist-item {
                flex-direction: column;
                align-items: center;
                text-align: center;
                padding: 20px;
            }
            .wishlist-item img {
                margin-bottom: 20px;
                margin-right: 0;
                width: 100%;
                max-width: 150px;
                height: 150px;
            }
            .item-actions {
                justify-content: center;
                flex-direction: column;
                gap: 10px;
                width: 100%;
            }
            .btn {
                width: 100%; /* Botones ocupan todo el ancho en móvil */
            }
        }
    </style>
</head>

<body>

    <!-- =============================== HEADER (NAV 3D/LED) =============================== -->
    <header class="navbar navbar-expand-lg">
        <div class="container-fluid container">
            <!-- Logo con LED -->
            <a class="navbar-brand" href="#">
                ARTEVO
                <span class="led-dot d-inline-block"></span>
            </a>

            <!-- Toggler para móvil/menú -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- CONTENEDOR DE UTILIDADES (SIEMPRE VISIBLE) -->
            <ul class="d-flex align-items-center list-unstyled m-0 ms-lg-3">
              <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <!-- Enlaces de navegación -->
                    <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{route('shop')}}">Tienda</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{route('contact')}}">Contacto</a></li>
                </ul>
                <!-- Botón de Modo Oscuro/Claro -->
                <li>
                    <a href="#" id="mode-toggle" class="mx-3 d-flex align-items-center" aria-label="Cambiar Modo de Color">
                        <!-- Icono (Iconify-icon se carga en el script al final) -->
                        <iconify-icon id="mode-icon" icon="line-md:sun-to-moon-transition" class="fs-4"></iconify-icon>
                        <!-- Texto solo visible en PC -->
                        <button class="toggle-btn btn border-0 bg-transparent text-decoration-none p-0 d-none d-lg-inline"> Modo Oscuro</button>
                    </a>
                </li>
                <!-- Carrito de Compras -->
                <li><a href="#" class="mx-3" aria-label="Carrito de compras">
                    <iconify-icon icon="lucide:shopping-cart" class="fs-4"></iconify-icon>
                </a></li>
            </ul>
        </div>
    </header>
    <!-- =============================== FIN HEADER =============================== -->


    <!-- =============================== CONTENIDO PRINCIPAL ANIMADO =============================== -->
    <main class="wishlist-container">
        <!-- Título principal con animación y efecto neón -->
        <h1 class="text-center mb-5 animate-on-scroll">Tu Lista de Deseos ARTEVO</h1>

        <!-- Item 1 (con animación) -->
        <div class="wishlist-item animate-on-scroll">
            <img src="images/prendas/pijama cars.jpg" alt="Producto 1">
            <div class="item-info">
                <h3 class="animate-on-scroll">Pack 2 Conjuntos de Pijama (Cars)</h3>
                <p class="price animate-on-scroll">$550.00 MXN</p>
                <div class="item-actions animate-on-scroll">
                    <button class="btn add-cart-btn">Mover al carrito</button>
                    <button class="btn remove-btn">Eliminar</button>
                </div>
            </div>
        </div>

        <!-- Item 2 (con animación) -->
        <div class="wishlist-item animate-on-scroll">
            <img src="images/prendas/enjambre.jpg" alt="Producto 2">
            <div class="item-info">
                <h3 class="animate-on-scroll">Sudadera Hoodie Rels B</h3>
                <p class="price animate-on-scroll">$200.00</p>
                <div class="item-actions animate-on-scroll">
                    <button class="btn add-cart-btn">Mover al carrito</button>
                    <button class="btn remove-btn">Eliminar</button>
                </div>
            </div>
        </div>

        <!-- Item 3 (con animación) -->
        <div class="wishlist-item animate-on-scroll">
            <img src="images/prendas/playera.jpg" alt="Producto 3">
            <div class="item-info">
                <h3 class="animate-on-scroll">Playera LATIN MAFIA – Edición "Se Fue La Luz" Aesthetic Streetwear</h3>
                <p class="price animate-on-scroll">$280.00</p>
                <div class="item-actions animate-on-scroll">
                    <button class="btn add-cart-btn">Mover al carrito</button>
                    <button class="btn remove-btn">Eliminar</button>
                </div>
            </div>
        </div>
    </main>
    <!-- =============================== FIN CONTENIDO =============================== -->


    <!-- =============================== FOOTER =============================== -->
    <footer>
        <p>&copy; 2025 ARTEVO. Todos los derechos reservados.</p>
    </footer>
    <!-- =============================== FIN FOOTER =============================== -->


    <!-- JS de Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"
        xintegrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe" crossorigin="anonymous"></script>
    <!-- Necesario para los iconos -->
    <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>

    <!-- >>> SCRIPTS DE MODO OSCURO Y ANIMACIONES <<< -->
    <script>
        /* ==================== Lógica del Modo Oscuro con Animación Épica ==================== */
        const body = document.body;
        const icon = document.getElementById('mode-icon');
        const toggleBtn = document.querySelector('.toggle-btn');
        const toggleLink = document.getElementById('mode-toggle');
        const header = document.querySelector('header');

        function applyMode(mode) {
            
            // 1. Iniciar la animación de transición en el body
            body.classList.add('mode-transition-effect');
            
            // 2. Aplicar la lógica del modo (Claro/Oscuro)
            if (mode === 'dark') {
                body.classList.add('dark-mode');
                header.style.transform = 'perspective(1000px) rotateX(1deg)'; // Pequeño efecto 3D
                if (icon) {
                    icon.setAttribute('icon', 'line-md:moon-to-sun-transition');
                }
                if (toggleBtn) {
                    toggleBtn.textContent = 'Modo Claro';
                }
                localStorage.setItem('colorMode', 'dark');
            } else {
                body.classList.remove('dark-mode');
                header.style.transform = 'perspective(1000px) rotateX(0deg)';
                if (icon) {
                    icon.setAttribute('icon', 'line-md:sun-to-moon-transition');
                }
                if (toggleBtn) {
                    toggleBtn.textContent = 'Modo Oscuro';
                }
                localStorage.setItem('colorMode', 'light');
            }
            
            // 3. Remover la clase después de que termine la animación
            setTimeout(() => {
                body.classList.remove('mode-transition-effect');
            }, 500); // Coincide con la duración de 0.5s de la animación fade-in-scale

        }

        function toggleMode(event) {
            event.preventDefault(); // Prevenir el salto de ancla por defecto
            const currentMode = body.classList.contains('dark-mode') ? 'light' : 'dark';
            applyMode(currentMode);
        }
        
        // Asignar el evento al enlace después de que el DOM esté listo
        document.addEventListener('DOMContentLoaded', () => {
             // Asegurarse de que solo se llama a toggleMode
            if (toggleLink) {
                toggleLink.addEventListener('click', toggleMode);
            }
        });


        /* Aplicar el modo al cargar la página */
        document.addEventListener('DOMContentLoaded', () => {
            const storedMode = localStorage.getItem('colorMode');

            if (storedMode) {
                applyMode(storedMode);
            } else {
                // Detección de preferencia del sistema (solo si no hay preferencia guardada)
                const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
                applyMode(prefersDark ? 'dark' : 'light');
            }
        });


        /* ==================== Lógica de Animaciones On Scroll ==================== */
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animated');
                    observer.unobserve(entry.target); 
                }
            });
        }, {
            rootMargin: '0px',
            threshold: 0.15 // Se activa cuando el 15% del elemento es visible
        });

        // Aplicar el observador a todos los elementos con la clase
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.animate-on-scroll').forEach(el => {
                observer.observe(el);
            });
        });
        
    </script>
    <script>
        
    </script>
    <!-- >>> FIN SCRIPTS <<< -->









<script>
/* ==================== Lógica de Lista de Deseos y Carrito ==================== */
document.addEventListener("DOMContentLoaded", () => {
  const wishlistContainer = document.querySelector(".wishlist-container");

  // Crear contenedor de carrito si no existe
  let cartContainer = document.createElement("section");
  cartContainer.classList.add("cart-container", "mt-5");
  cartContainer.innerHTML = `
    <h2 class="text-center mb-4 animate-on-scroll">🛒 Tu Carrito</h2>
    <div class="cart-items"></div>
  `;
  wishlistContainer.parentNode.insertBefore(cartContainer, wishlistContainer.nextSibling);

  const cartItemsContainer = cartContainer.querySelector(".cart-items");

  // Delegación de eventos: detectar clics en botones dentro de wishlist
  wishlistContainer.addEventListener("click", (e) => {
    if (e.target.classList.contains("remove-btn")) {
      // Eliminar el producto de la lista de deseos
      const item = e.target.closest(".wishlist-item");
      item.remove();
    }

    if (e.target.classList.contains("add-cart-btn")) {
      // Mover producto al carrito
      const item = e.target.closest(".wishlist-item");

      // Clonar el elemento
      const clonedItem = item.cloneNode(true);
      clonedItem.querySelector(".add-cart-btn").remove(); // Quitar botón de "Mover al carrito"
      const removeBtn = clonedItem.querySelector(".remove-btn");
      removeBtn.textContent = "Eliminar del carrito";
      removeBtn.classList.add("cart-remove-btn");

      // Agregar al carrito
      cartItemsContainer.appendChild(clonedItem);

      // Eliminar del wishlist
      item.remove();
    }
  });

  // Delegación de eventos: eliminar del carrito
  cartItemsContainer.addEventListener("click", (e) => {
    if (e.target.classList.contains("cart-remove-btn")) {
      e.target.closest(".wishlist-item").remove();
    }
  });
});
</script>   
</body>

</html>

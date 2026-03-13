<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Carrito de Compras</title>
  <!-- Iconify para iconos de modo oscuro/claro -->
  <script src="https://code.iconify.design/iconify-icon/1.0.8/iconify-icon.min.js"></script>
  <style>
    /* ---------------------------------------------------------------------- */
    /* --- VARIABLES DE MODO (Grayscale y Dinámico) --- */
    /* ---------------------------------------------------------------------- */
    :root {
      /* Modo Claro (Valores por defecto) - Grayscale */
      --body-bg-color: #ffffff;
      --text-color: #1a1a1a;
      --link-color: #6b6b6b; /* Soft gray link */
      --highlight-color: #000000; /* Black for primary actions/borders */
      --table-header-bg: #f5f5f5;
      --table-border: #e5e5e5;
      --hero-bg-color: #333333;
    }

    .dark-mode {
      /* Modo Oscuro - Grayscale */
      --body-bg-color: #121212;
      --text-color: #e0e0e0;
      --link-color: #a0a0a0; /* Soft gray link */
      --highlight-color: #ffffff; /* White for primary actions/borders */
      --table-header-bg: #222222;
      --table-border: #333333;
      --hero-bg-color: #000000;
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
      transition: background-color 0.4s ease, color 0.4s ease;
    }

    /* Asegura que todo el texto herede el color dinámico, excepto los enlaces */
    body *, .product-name {
      color: var(--text-color);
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
      border-bottom: 1px solid var(--table-border);
      position: sticky;
      top: 0;
      z-index: 10;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
      transition: background 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;
    }

    .dark-mode header {
        box-shadow: 0 2px 10px rgba(255, 255, 255, 0.05);
    }

    header h1 {
      font-size: 1.8rem;
      letter-spacing: 2px;
      font-weight: bold;
      color: var(--highlight-color);
      transition: color 0.3s ease;
    }

    nav ul {
      list-style: none;
      display: flex;
      gap: 25px;
      align-items: center;
    }

    nav ul li a {
      text-decoration: none;
      color: var(--link-color);
      font-weight: 500;
      position: relative;
      transition: color 0.3s ease;
    }

    nav ul li a:not(.toggle-btn)::after {
      content: "";
      position: absolute;
      bottom: -5px;
      left: 0;
      width: 0;
      height: 2px;
      background: var(--highlight-color);
      transition: width 0.3s ease;
    }

    nav ul li a:hover::after {
      width: 100%;
    }
    
    /* Estilos del Toggle Button */
    #mode-toggle iconify-icon {
        color: var(--text-color);
        transition: color 0.3s ease;
        font-size: 1.5rem;
    }
    .toggle-btn {
        background: none;
        border: none;
        color: var(--text-color);
        cursor: pointer;
        font-size: 1rem;
        margin-left: 5px;
        transition: color 0.3s ease;
    }

    /* ---------------------------------------------------------------------- */
    /* --- HERO --- */
    /* ---------------------------------------------------------------------- */
    .hero {
      background: var(--hero-bg-color);
      color: var(--highlight-color);
      text-align: center;
      padding: 80px 20px;
      box-shadow: inset 0 0 40px rgba(0,0,0,0.5);
      transition: background 0.3s ease;
    }

    .hero h2, .hero p {
        color: var(--highlight-color); /* For high contrast */
    }

    .hero h2 {
      font-size: 2.8rem;
      margin-bottom: 10px;
      letter-spacing: 3px;
    }

    .hero p {
      font-size: 1.1rem;
      opacity: 0.8;
    }

    /* ---------------------------------------------------------------------- */
    /* --- CARRITO DE COMPRAS --- */
    /* ---------------------------------------------------------------------- */
    .cart {
      max-width: 1000px;
      margin: 60px auto;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.05);
      transition: box-shadow 0.3s ease;
    }

    .dark-mode .cart {
        box-shadow: 0 10px 30px rgba(255, 255, 255, 0.03);
    }

    .cart table {
      width: 100%;
      border-collapse: separate; /* Permite border-radius en las cabeceras */
      border-spacing: 0;
      overflow: hidden;
      border-radius: 8px;
    }

    /* Filas y celdas */
    .cart th, .cart td {
      padding: 18px;
      text-align: center;
    }

    .cart th {
      background: var(--table-header-bg);
      color: var(--text-color);
      text-transform: uppercase;
      font-weight: 700;
      letter-spacing: 1px;
    }

    .cart td {
      border-bottom: 1px solid var(--table-border);
      font-size: 1rem;
    }
    
    /* Estilo de fila de producto para un hover sutil */
    .cart-item-row {
        transition: background-color 0.3s ease;
    }
    .cart-item-row:hover {
        background-color: var(--table-header-bg); /* Use the header color for a subtle highlight */
    }

    /* PRODUCTOS E IMÁGENES CON ANIMACIÓN */
    .product-info {
        display: flex;
        align-items: center;
        gap: 15px;
        text-align: left;
        padding-left: 20px;
    }
    .product-image {
        width: 100px;
        height: 100px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid var(--table-border);
        /* ANIMATION: sutil efecto de hover */
        transition: transform 0.3s cubic-bezier(0.25, 0.8, 0.25, 1), box-shadow 0.3s ease;
        filter: grayscale(100%); /* Asegura el gris incluso si la URL no es 100% gris */
    }
    .product-image:hover {
        transform: scale(1.05) rotate(-1deg);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
    }
    .dark-mode .product-image:hover {
        box-shadow: 0 15px 30px rgba(255, 255, 255, 0.1);
    }
    .product-name {
        font-weight: 600;
    }


    /* Cantidad */
    .quantity {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 8px;
    }

    .quantity button {
      background: var(--highlight-color);
      color: var(--body-bg-color); /* Inverso al fondo para contraste */
      border: none;
      padding: 6px 10px;
      cursor: pointer;
      border-radius: 5px;
      font-weight: bold;
      transition: background 0.3s ease, transform 0.2s ease;
    }

    .quantity button:hover {
      background: var(--link-color); /* Un gris más claro/suave */
      transform: translateY(-1px);
    }

    .remove-btn {
      background: transparent;
      border: none;
      color: #900; /* Rojo sutil para la acción de eliminar */
      font-weight: bold;
      cursor: pointer;
      font-size: 1.2rem;
      transition: color 0.3s ease, transform 0.2s ease;
    }

    .remove-btn:hover {
      color: #c00;
      transform: scale(1.1);
    }

    /* Cart total */
    .cart-total {
      text-align: right;
      margin-top: 30px;
      padding-top: 15px;
      border-top: 2px solid var(--table-border);
      font-size: 1.6rem;
      font-weight: 800;
      color: var(--highlight-color);
    }

    /* Actions */
    .cart-actions {
      margin-top: 40px;
      display: flex;
      justify-content: space-between;
      gap: 15px;
    }

    .cart-actions a {
      flex: 1;
      text-align: center;
      padding: 16px;
      border-radius: 8px;
      text-decoration: none;
      font-weight: 700;
      letter-spacing: 1px;
      transition: all 0.3s ease, transform 0.2s ease;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    .cart-actions a:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 15px rgba(0, 0, 0, 0.15);
    }

    .cart-actions .continue {
      background: transparent;
      color: var(--text-color);
      border: 2px solid var(--text-color);
    }

    .cart-actions .continue:hover {
      background: var(--text-color);
      color: var(--body-bg-color);
      border-color: var(--text-color);
    }

    .cart-actions .checkout {
      background: var(--highlight-color);
      color: var(--body-bg-color);
      border: 2px solid var(--highlight-color);
    }

    .cart-actions .checkout:hover {
      background: var(--text-color);
      color: var(--body-bg-color);
      border-color: var(--text-color);
    }
    
    /* Footer */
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
    
    footer p {
        color: #f5f5f5; /* For footer text in dark background */
    }

    /* Responsive */
    @media (max-width: 768px) {
        header {
            padding: 20px;
        }
        nav ul {
            gap: 15px;
            flex-wrap: wrap;
            justify-content: center;
        }
        .cart th, .cart td {
            padding: 10px;
            font-size: 0.85rem;
        }
        .product-info {
            flex-direction: column;
            align-items: flex-start;
            padding-left: 0;
            text-align: center;
        }
        .product-image {
            width: 70px;
            height: 70px;
            margin-bottom: 5px;
        }
        .cart-actions {
            flex-direction: column;
        }
    }
  </style>
</head>
<body>

  <header>
    <h1>ARTEVO</h1>
    <nav>
      <ul>
        <li><a href="{{ route('home') }}">Inicio</a></li>
        <li><a href="{{ route('about') }}">Nosotros</a></li>
        <li><a href="{{ route('shop') }}">Tienda</a></li>
        <li><a href="{{ route('cart') }}">Carrito</a></li>
        <li><a href="{{ route('contact') }}">Contacto</a></li>

        
        <!-- >>> CONTENEDOR DE UTILIDADES <<< -->
        <li>
            <!-- Botón de Modo Oscuro/Claro -->
            <a href="#" id="mode-toggle" class="d-flex align-items-center" aria-label="Cambiar a Modo Oscuro" onclick="toggleMode()">
              <iconify-icon id="mode-icon" icon="line-md:sun-to-moon-transition"></iconify-icon>
              <!-- El botón de texto lo mostramos en PC -->
              <button class="toggle-btn d-none d-lg-inline">Cambiar Modo</button>
            </a>
        </li>
        <!-- Icono de Carrito (ya estamos en la página del carrito, pero lo mantenemos si es un enlace a otro lugar) -->
        <li><a href="{{route('cart')}}" aria-label="Carrito de compras"><iconify-icon icon="lucide:shopping-cart"></iconify-icon></a></li>
        <!-- >>> FIN DE CONTENEDOR DE UTILIDADES <<< -->
      </ul>
    </nav>
  </header>

  <section class="hero">
    <h2>Tu Carrito de Compras</h2>
    <p>La elegancia del diseño monocromático en cada detalle de tu selección.</p>
  </section>

  <section class="cart">
    <table>
      <thead>
        <tr>
          <th>Producto</th>
          <th>Precio</th>
          <th>Cantidad</th>
          <th>Total</th>
          <th>Acción</th>
        </tr> 
      </thead>
      <tbody>
        <!-- Producto 1 con Imagen y Animación -->
        <tr class="cart-item-row">
          <td>
            <div class="product-info">
              <!-- Placeholder de imagen en escala de grises con texto "Artevo" -->
              <img src="https://placehold.co/100x100/333/ccc?text=Minimal" class="product-image" alt="Imagen de Diseño Minimalista">
              <span class="product-name">Diseño Web Minimalista</span>
            </div>
          </td>
          <td>$500</td>
          <td>
            <div class="quantity">
              <button>-</button>
              <span>1</span>
              <button>+</button>
            </div>
          </td>
          <td>$500</td>
          <td><button class="remove-btn">X</button></td>
        </tr>
        
        <!-- Producto 2 con Imagen y Animación -->
        <tr class="cart-item-row">
          <td>
            <div class="product-info">
              <!-- Placeholder de imagen en escala de grises con texto "Artevo" -->
              <img src="https://placehold.co/100x100/444/ddd?text=UX/UI" class="product-image" alt="Imagen de Consultoría UX/UI">
              <span class="product-name">Consultoría UX/UI Avanzada</span>
            </div>
          </td>
          <td>$300</td>
          <td>
            <div class="quantity">
              <button>-</button>
              <span>2</span>
              <button>+</button>
            </div>
          </td>
          <td>$600</td>
          <td><button class="remove-btn">X</button></td>
        </tr>
      </tbody>
    </table>

    <div class="cart-total">
      Total de la Orden: $1,100
    </div>

    <div class="cart-actions">
      <a href="{{ route('shop') }}" class="continue">← Seguir Comprando</a>
      <a href="{{route('checkout')}}" class="checkout">Finalizar Compra →</a>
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

    // --- LÓGICA DEL CARRITO (Simulada) ---
    // Nota: Para implementar la funcionalidad real de cantidad y eliminación, 
    // se necesitaría un array de productos en JavaScript y re-renderizar la tabla.
    
    // Ejemplo de funcionalidad simulada para los botones de cantidad (solo para feedback visual)
    document.querySelectorAll('.quantity button').forEach(button => {
        button.addEventListener('click', function() {
            const span = this.closest('.quantity').querySelector('span');
            let quantity = parseInt(span.textContent);
            
            if (this.textContent === '+') {
                quantity++;
            } else if (this.textContent === '-' && quantity > 1) {
                quantity--;
            }
            span.textContent = quantity;
            
            // Aquí se actualizaría el precio total usando JS, pero lo omitimos por simplicidad.
            console.log(`Cantidad actualizada a: ${quantity}`);
        });
    });

    // Ejemplo de funcionalidad simulada para eliminar producto
    document.querySelectorAll('.remove-btn').forEach(button => {
        button.addEventListener('click', function() {
            const row = this.closest('.cart-item-row');
            // Usamos un modal o confirmación elegante en un entorno real
            if (confirm('¿Seguro que deseas eliminar este producto?')) {
                row.remove();
                console.log('Producto eliminado.');
                // Aquí se re-calcularía el total de la compra.
            }
        });
    });

  </script>
</body>
</html>

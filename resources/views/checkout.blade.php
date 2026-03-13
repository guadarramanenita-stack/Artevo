<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | ARTEVO - Finaliza tu compra</title>

    <!-- Carga de Iconify para los iconos -->
    <script src="https://code.iconify.design/iconify-icon/1.0.8/iconify-icon.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet">

    <style>
        /* ---------------------------------------------------------------------- */
        /* --- VARIABLES Y MODO OSCURO --- */
        /* ---------------------------------------------------------------------- */
        :root {
            --body-bg-color: #f5f5f5;
            --text-color: #1a1a1a;
            --secondary-text-color: #666;
            --link-color: #1a1a1a;
            --navbar-bg-color: #ffffff;
            --card-bg-color: #ffffff;
            --shadow-color: rgba(0, 0, 0, 0.1);
            --border-color: #e0e0e0;
            --primary-button-bg: #1a1a1a;
            --accent-color: #007bff; /* Azul primario para focus */
            --subtle-hover-color: #f0f0f0;
        }

        .dark-mode {
            --body-bg-color: #1a1a1a;
            --text-color: #f0f0f0;
            --secondary-text-color: #a0a0a0;
            --link-color: #f0f0f0;
            --navbar-bg-color: #121212;
            --card-bg-color: #1f1f1f;
            --shadow-color: rgba(0, 0, 0, 0.5);
            --border-color: #333333;
            --primary-button-bg: #f0f0f0;
            --accent-color: #7abaff; /* Azul claro para focus en dark mode */
            --subtle-hover-color: #2a2a2a;
        }

        /* ---------------------------------------------------------------------- */
        /* --- ANIMACIONES CSS (Elegancia) --- */
        /* ---------------------------------------------------------------------- */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .fade-in-content {
            animation: fadeIn 0.8s ease-out forwards;
        }

        /* ---------------------------------------------------------------------- */
        /* --- Estilos Base y Tipografía --- */
        /* ---------------------------------------------------------------------- */
        * { margin:0; padding:0; box-sizing:border-box; font-family:'Inter', sans-serif; }
        
        body {
            background-color: var(--body-bg-color);
            color: var(--text-color);
            transition: background-color 0.5s ease, color 0.5s ease;
            min-height: 100vh;
        }
        
        body, body h1, body h2, body p, body a {
            color: var(--text-color);
        }

        nav a {
            color: var(--secondary-text-color);
            transition: color 0.3s;
            text-decoration: none;
        }
        nav a:hover {
            color: var(--text-color);
        }
        
        /* ---------------------------------------------------------------------- */
        /* --- Header y Navegación (Ajustado) --- */
        /* ---------------------------------------------------------------------- */
        header {
            background-color: var(--navbar-bg-color);
            box-shadow: 0 4px 10px var(--shadow-color);
            padding: 16px 40px; 
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
            transition: background-color 0.5s ease, box-shadow 0.5s ease;
        }
        header h1 { 
            font-size: 28px; 
            font-weight: 800; 
            letter-spacing: 2px; 
            color: var(--text-color);
        }
        nav ul {list-style:none; display:flex; gap:25px; align-items: center; margin: 0;}
        
        .toggle-btn {
            background: none; border: none; cursor: pointer; padding: 0;
            margin-left: 8px; font-size: 15px; font-weight: 500;
            color: var(--secondary-text-color);
            transition: color 0.3s ease;
        }
        
        .util-icons iconify-icon {
            font-size: 24px;
            color: var(--secondary-text-color);
            transition: color 0.3s;
        }
        .util-icons iconify-icon:hover {
            color: var(--text-color);
        }

        /* ---------------------------------------------------------------------- */
        /* --- Hero Section --- */
        /* ---------------------------------------------------------------------- */
        .hero {
            background: var(--primary-button-bg); 
            color: var(--body-bg-color); 
            text-align: center; 
            padding: 80px 20px; 
            margin-bottom: 40px;
        }
        .hero h2 {
            font-size: 3rem; 
            margin-bottom: 15px; 
            font-weight: 800;
            color: var(--body-bg-color);
        }
        .hero p {
            font-size: 1.2rem; 
            color: rgba(255, 255, 255, 0.8); 
            max-width: 600px;
            margin: 0 auto;
        }
        .dark-mode .hero {
            background: #000000;
        }

        /* ---------------------------------------------------------------------- */
        /* --- Contenedor Principal de Checkout --- */
        /* ---------------------------------------------------------------------- */
        .checkout-container {
            max-width: 1200px;
            margin: 60px auto;
            display: grid;
            grid-template-columns: 2fr 1.5fr;
            gap: 40px;
            padding: 0 20px;
        }

        .checkout-form, .order-summary {
            background: var(--card-bg-color);
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 8px 25px var(--shadow-color);
            transition: background-color 0.5s ease, box-shadow 0.5s ease;
        }

        h3 {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 30px;
            color: var(--text-color);
            border-bottom: 2px solid var(--border-color);
            padding-bottom: 10px;
        }

        /* --- Estilos de Formulario con Animación de Foco --- */
        .form-group {margin-bottom: 25px;}
        .form-row {display: flex; gap: 20px;}
        .form-row > div {flex: 1;}

        label {display: block; margin-bottom: 8px; font-weight: 600; color: var(--text-color); font-size: 0.95rem;}
        
        input, select {
            width: 100%;
            padding: 14px 18px;
            border: 1px solid var(--border-color);
            border-radius: 10px;
            font-size: 1rem;
            background-color: var(--body-bg-color); 
            color: var(--text-color);
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }
        
        input:focus, select:focus {
            border-color: var(--accent-color);
            outline: none;
            box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.2); 
        }
        .dark-mode input:focus, .dark-mode select:focus {
            box-shadow: 0 0 0 3px rgba(122, 186, 255, 0.2);
        }

        .payment-methods {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 30px;
        }
        .payment-methods label {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            padding: 10px 15px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            transition: background-color 0.3s;
        }
        .payment-methods label:hover {
            background-color: var(--subtle-hover-color);
        }

        /* Descuento */
        .discount {
            display: flex;
            gap: 10px;
        }
        .discount button {
            padding: 14px 20px;
            background: var(--primary-button-bg);
            color: var(--body-bg-color);
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s ease, transform 0.2s ease;
            flex-shrink: 0;
        }
        .discount button:hover {
            background: #333;
            transform: translateY(-1px);
        }
        .dark-mode .discount button {
            background: var(--body-bg-color);
            color: var(--primary-button-bg);
        }
        .dark-mode .discount button:hover {
            background: #cccccc;
        }

        /* --- Resumen del Pedido --- */
        .order-summary ul {
            list-style: none;
            margin-bottom: 25px;
            padding-top: 10px;
        }
        .order-summary ul li {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            font-size: 1rem;
        }
        .order-summary .total {
            font-size: 1.4rem;
            font-weight: 800;
            border-top: 2px dashed var(--border-color);
            padding-top: 15px;
            margin-top: 15px;
        }
        
        /* Lista de Productos */
        .product-list {
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--border-color);
        }
        .order-item {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            padding: 10px;
            border-radius: 8px;
            transition: background-color 0.3s ease;
        }
        .order-item:hover {
            background-color: var(--subtle-hover-color);
        }
        .item-image {
            width: 70px;
            height: 70px;
            border-radius: 8px;
            overflow: hidden;
            margin-right: 15px;
        }
        .item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease; /* Animación de imagen */
        }
        .order-item:hover .item-image img {
            transform: scale(1.05); /* Zoom sutil al pasar el mouse */
        }
        .item-details {
            flex-grow: 1;
        }
        .item-details span {
            display: block;
            font-size: 0.95rem;
            color: var(--secondary-text-color);
        }
        .item-details strong {
            font-weight: 600;
            font-size: 1.05rem;
            color: var(--text-color);
        }
        .item-price {
            font-weight: 700;
            color: var(--text-color);
        }


        /* Botón Final */
        .checkout-btn {
            width: 100%;
            padding: 18px;
            background: var(--accent-color);
            color: white;
            font-size: 1.1rem;
            font-weight: bold;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(0, 123, 255, 0.3);
            transition: background 0.3s ease, transform 0.2s ease, box-shadow 0.3s ease;
            margin-top: 10px;
        }
        .checkout-btn:hover {
            background: #0056b3;
            transform: translateY(-2px) scale(1.01); 
            box-shadow: 0 6px 20px rgba(0, 123, 255, 0.4);
        }
        .dark-mode .checkout-btn {
             background: var(--accent-color);
             box-shadow: 0 4px 15px rgba(122, 186, 255, 0.2);
             color: var(--primary-button-bg);
        }
        .dark-mode .checkout-btn:hover {
            background: #60a8e6;
            box-shadow: 0 6px 20px rgba(122, 186, 255, 0.3);
        }

        /* Footer */
        footer {
            background-color: var(--navbar-bg-color);
            border-top: 1px solid var(--border-color);
            text-align: center;
            padding: 40px;
            margin-top: 60px;
            font-size: 0.9rem;
            transition: background-color 0.5s, border-color 0.5s;
        }
        footer p {
            color: var(--secondary-text-color);
        }

        /* ---------------------------------------------------------------------- */
        /* --- Responsive Design --- */
        /* ---------------------------------------------------------------------- */
        @media(max-width: 900px) {
            header { padding: 15px 25px; }
            .hero h2 { font-size: 2.2rem; }
            .checkout-container {
                grid-template-columns: 1fr;
                gap: 30px;
                margin-top: 30px;
            }
            .checkout-form, .order-summary {
                padding: 25px;
            }
            .order-summary {
                order: -1; /* Mover el resumen al inicio en móvil */
            }
            .form-row {
                flex-direction: column;
                gap: 0;
            }
        }
    </style>
</head>
<body>

<header>
    <h1>ARTEVO</h1>
    <nav>
        <!-- Navegación de escritorio (oculta en móvil) -->
        <ul class="hidden sm:flex">
            <li><a href="{{ url('/') }}">Inicio</a></li>
            <li><a href="{{ route('shop') }}">Tienda</a></li>
            <li><a href="{{route('route')}}">Carrito</a></li>
            <li><a href="{{route('checkout')}}" style="font-weight: 700; color: var(--accent-color);">Checkout</a></li>
        </ul>
        
        <!-- Contenedor de Utilidades -->
        <ul class="util-icons">
            <li>
                <a href="#" id="mode-toggle" class="d-flex align-items-center" aria-label="Cambiar a Modo Oscuro" onclick="event.preventDefault(); toggleMode();">
                    <iconify-icon id="mode-icon" icon="line-md:sun-to-moon-transition"></iconify-icon>
                    <button class="toggle-btn" onclick="toggleMode()"> Modo Oscuro</button>
                </a>
            </li>
            <li><a href="{{route('cart')}}" aria-label="Carrito de compras"><iconify-icon icon="lucide:shopping-cart"></iconify-icon></a></li>
        </ul>
    </nav>
</header>

<section class="hero">
    <h2>Paso Final: Finalizar Compra</h2>
    <p>Revisa tu pedido y completa la información de envío de forma segura.</p>
</section>

<!-- Aplicamos la animación de fade-in al contenedor principal -->
<div class="checkout-container fade-in-content">

    <!-- RESUMEN DEL PEDIDO (Columna Derecha, arriba en móvil) -->
    <div class="order-summary">
        <h3>Resumen del Pedido</h3>
        
        <div class="product-list">
            <div class="order-item">
                <div class="item-image">
                    <img src="https://placehold.co/70x70/1a1a1a/ffffff?text=P1" alt="Placeholder Producto 1">
                </div>
                <div class="item-details">
                    <strong>Cuadro Abstracto "Vortex"</strong>
                    <span>Cantidad: 1</span>
                </div>
                <span class="item-price">$500.00</span>
            </div>
            
            <div class="order-item">
                <div class="item-image">
                    <img src="https://placehold.co/70x70/1a1a1a/ffffff?text=P2" alt="Placeholder Producto 2">
                </div>
                <div class="item-details">
                    <strong>Escultura Minimalista</strong>
                    <span>Cantidad: 2</span>
                </div>
                <span class="item-price">$600.00</span>
            </div>
        </div>

        <!-- Totales de la compra -->
        <ul>
            <li><span>Subtotal Productos</span><span>$1,100.00</span></li>
            <li><span>Costo de Envío</span><span>$100.00</span></li>
            <li><span>Descuento Aplicado</span><span style="color: #28a745;">-$50.00</span></li>
            <li class="total"><span>Total a Pagar</span><span>$1,150.00</span></li>
        </ul>
        
        <!-- Botón de Compra Final -->
        <button class="checkout-btn" onclick="showConfirmation()">Confirmar Compra</button>
        
        <!-- Mensaje de Confirmación (Oculto por defecto) -->
        <div id="confirmation-message" style="display: none; margin-top: 20px; padding: 15px; background: #28a745; color: white; border-radius: 8px; text-align: center; font-weight: 500;">
            ¡Felicidades! Tu compra ha sido confirmada. Revisa tu correo.
        </div>
    </div>


    <!-- FORMULARIO DE PAGO Y ENVÍO (Columna Izquierda) -->
    <div class="checkout-form">
        <form onsubmit="event.preventDefault(); showConfirmation();">
            
            <h3>Datos de Envío</h3>
            <div class="form-group">
                <label for="name">Nombre Completo</label>
                <input type="text" id="name" placeholder="Juan Pérez" required>
            </div>
            <div class="form-group">
                <label for="email">Correo Electrónico</label>
                <input type="email" id="email" placeholder="correo@ejemplo.com" required>
            </div>
            <div class="form-group">
                <label for="address">Dirección de Calle</label>
                <input type="text" id="address" placeholder="Calle, número, colonia" required>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="city">Ciudad</label>
                    <input type="text" id="city" placeholder="Ciudad" required>
                </div>
                <div class="form-group">
                    <label for="zip">Código Postal</label>
                    <input type="text" id="zip" placeholder="12345" required>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="country">País</label>
                    <select id="country" required>
                        <option value="" disabled selected>Selecciona un país</option>
                        <option>México</option>
                        <option>Argentina</option>
                        <option>España</option>
                        <option>Chile</option>
                        <option>Otro</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="phone">Teléfono</label>
                    <input type="tel" id="phone" placeholder="+52 555-555-5555" required>
                </div>
            </div>

            <h3 style="margin-top: 40px;">Método de Pago</h3>
            <div class="payment-methods">
                <label><input type="radio" name="payment" checked> <iconify-icon icon="lucide:credit-card"></iconify-icon> Tarjeta de Crédito/Débito</label>
                <label><input type="radio" name="payment"> <iconify-icon icon="lucide:paypal"></iconify-icon> PayPal</label>
                <label><input type="radio" name="payment"> <iconify-icon icon="lucide:banknote"></iconify-icon> Transferencia Bancaria</label>
            </div>

            <div class="form-group">
                <label for="card-number">Número de Tarjeta</label>
                <input type="text" id="card-number" placeholder="XXXX XXXX XXXX XXXX">
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="expiry">Vencimiento (MM/AA)</label>
                    <input type="text" id="expiry" placeholder="MM/AA">
                </div>
                <div class="form-group">
                    <label for="cvv">CVV</label>
                    <input type="text" id="cvv" placeholder="123">
                </div>
            </div>

            <h3 style="margin-top: 40px;">Código de Descuento</h3>
            <div class="discount">
                <input type="text" placeholder="Ingrese su código promocional">
                <button type="button">Aplicar</button>
            </div>
        </form>
    </div>

</div>

<footer>
    <p>&copy; 2025 ARTEVO. Todos los derechos reservados. | Pago Seguro</p>
</footer>

<!-- WHATSAPP FLOATING BUTTON (Conservado del anterior) -->
<a href="https://wa.me/XXXXXXXXXX" target="_blank" id="wa-floating" aria-label="Chatea con nosotros por WhatsApp">
    <svg viewBox="0 0 24 24" preserveAspectRatio="xMidYMid meet" version="1.1" x="0px" y="0px" enable-background="new 0 0 24 24" xml:space="preserve" fill="white"><path d="M12 2C6.5 2 2 6.5 2 12c0 1.5 0.4 2.9 1 4.2L2.1 22l6.2-1.7c1.2 0.4 2.5 0.7 3.7 0.7 5.5 0 10-4.5 10-10S17.5 2 12 2zm3.3 14.8c-.3.8-1.5 1.4-2.2 1.5-.7.1-1.3.1-2.1-.2-2.1-.9-3.5-3.3-3.6-3.3-.3-.4-.7-.9-.7-1.3-.2-.4-.2-.8 0-1.1.2-.4.7-.6 1.1-.8.4-.2.9-.2 1.3-.2.3 0 .6 0 .9.1.4.1.7.2.9.4.2.3.4.7.6 1.1.2.4.3.7.1 1.1-.2.4-.4.7-.7 1-.3.3-.6.6-.9.8-.3.2-.5.3-.8.4-.4.1-.7 0-1-.1-.3-.1-.5-.2-.7-.4-.3-.3-.5-.7-.7-1.1l-.1-.2c-.3-.7-.6-1.4-.6-2.2.3-.7.7-1.4 1-2.1.3-.7.6-1.3.8-1.8.2-.5.5-1 .7-1.4.3-.6.6-1.1 1-1.5.4-.5.8-.8 1.3-1.1.5-.3 1-.5 1.5-.6.5-.1 1.1-.1 1.6 0 .5 0 1 .1 1.4.3.4.2.8.5 1.1.8.3.3.6.7.8 1.1.2.5.3 1 .3 1.5 0 .5-.1 1-.3 1.5-.2.5-.5 1-.8 1.4-.3.4-.6.8-1 1.1-.4.3-.8.6-1.2.8-.4.2-.8.3-1.2.3-.5 0-.9-.1-1.3-.3-.4-.2-.7-.4-1-.7zm.9-8.4c-.1 0-.2 0-.3.1-.1 0-.2.1-.3.2-.1.1-.1.2-.2.3-.1.1-.1.2-.1.3s0 .2.1.3c.1.1.2.2.3.3.1.1.2.1.3.1.1 0 .2 0 .3-.1.1-.1.2-.2.3-.3.1-.1.1-.2.1-.3s0-.2-.1-.3c-.1-.1-.2-.2-.3-.2-.1-.1-.2-.1-.3-.1z"/></svg>
</a>


<script>
    // --- LÓGICA DE MODO OSCURO ---
    function applyMode(mode) {
        const body = document.body;
        const icon = document.getElementById('mode-icon');
        const toggleBtn = document.querySelector('.toggle-btn');
        const toggleLink = document.getElementById('mode-toggle');

        if (mode === 'dark') {
            body.classList.add('dark-mode');
            if (icon) icon.setAttribute('icon', 'line-md:moon-to-sun-transition');
            if (toggleLink) toggleLink.setAttribute('aria-label', 'Cambiar a Modo Claro');
            if (toggleBtn) toggleBtn.textContent = 'Modo Claro';
            localStorage.setItem('colorMode', 'dark');
        } else {
            body.classList.remove('dark-mode');
            if (icon) icon.setAttribute('icon', 'line-md:sun-to-moon-transition');
            if (toggleLink) toggleLink.setAttribute('aria-label', 'Cambiar a Modo Oscuro');
            if (toggleBtn) toggleBtn.textContent = 'Modo Oscuro';
            localStorage.setItem('colorMode', 'light');
        }
    }

    function toggleMode() {
        const currentMode = document.body.classList.contains('dark-mode') ? 'light' : 'dark';
        applyMode(currentMode);
    }

    /* Aplicar el modo al cargar la página */
    document.addEventListener('DOMContentLoaded', () => {
        const storedMode = localStorage.getItem('colorMode');
        const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
        applyMode(storedMode || (prefersDark ? 'dark' : 'light'));
    });
    
    // --- LÓGICA DEL FORMULARIO (Simulación de Compra) ---
    function showConfirmation() {
        const form = document.querySelector('.checkout-form form');
        // Validar campos de formulario de forma simple (solo para el ejemplo)
        if (!form.checkValidity()) {
             // Si el formulario no es válido, el navegador ya muestra sus mensajes de error.
             return;
        }

        const messageBox = document.getElementById('confirmation-message');
        
        // Simular el proceso de envío
        console.log("Compra Confirmada (simulación)");
        
        // Mostrar mensaje de confirmación
        messageBox.style.display = 'block';
        
        // Opcional: Ocultar el mensaje después de 5 segundos
        setTimeout(() => {
            messageBox.style.display = 'none';
        }, 5000);
        
        // Evitar el envío real del formulario si es necesario
        // Aquí iría la lógica real de procesamiento de pago
    }
</script>
</body>
</html>

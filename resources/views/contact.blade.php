<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto | ARTEVO - Conéctate con nosotros</title>

    <!-- Carga de Iconify para los iconos -->
    <script src="https://code.iconify.design/iconify-icon/1.0.8/iconify-icon.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet">

    <style>
        /* ---------------------------------------------------------------------- */
        /* --- VARIABLES Y MODO OSCURO --- */
        /* ---------------------------------------------------------------------- */
        :root {
            --body-bg-color: #f8f8f8;
            --text-color: #1a1a1a;
            --secondary-text-color: #666;
            --link-color: #000000;
            --navbar-bg-color: #ffffff;
            --card-bg-color: #ffffff;
            --shadow-color: rgba(0, 0, 0, 0.08);
            --border-color: #e0e0e0;
            --primary-button-bg: #1a1a1a;
            --accent-color: #007bff; /* Azul para el focus del formulario */
        }

        .dark-mode {
            --body-bg-color: #121212;
            --text-color: #f0f0f0;
            --secondary-text-color: #a0a0a0;
            --link-color: #f0f0f0;
            --navbar-bg-color: #1a1a1a;
            --card-bg-color: #1a1a1a;
            --shadow-color: rgba(255, 255, 255, 0.05);
            --border-color: #333333;
            --primary-button-bg: #f0f0f0;
            --accent-color: #7abaff; /* Azul claro para el focus en dark mode */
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
        }
        nav a:hover {
            color: var(--text-color);
        }
        
        /* ---------------------------------------------------------------------- */
        /* --- Header y Navegación --- */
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
        /* --- Contenedor Principal de Contacto (Tarjeta Central) --- */
        /* ---------------------------------------------------------------------- */
        .contact-container {
            max-width: 1100px;
            margin: 60px auto;
            padding: 0 20px;
        }

        .contact-card {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 40px;
            background: var(--card-bg-color);
            border-radius: 20px;
            box-shadow: 0 10px 30px var(--shadow-color);
            padding: 40px;
            transition: background-color 0.5s ease, box-shadow 0.5s ease;
        }

        h3 {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 30px;
            color: var(--text-color);
        }

        /* --- Estilos de Formulario con Animación --- */
        .form-group {margin-bottom: 25px;}
        label {display: block; margin-bottom: 8px; font-weight: 600; color: var(--text-color); font-size: 0.95rem;}
        
        input, textarea {
            width: 100%;
            padding: 14px 18px;
            border: 1px solid var(--border-color);
            border-radius: 10px;
            font-size: 1rem;
            background-color: var(--body-bg-color); /* Para que el fondo del input se adapte */
            color: var(--text-color);
            /* Transiciones elegantes */
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }
        
        input:focus, textarea:focus {
            border-color: var(--accent-color);
            outline: none;
            /* Sombra sutil que imita un glow */
            box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.2); 
        }
        .dark-mode input:focus, .dark-mode textarea:focus {
            box-shadow: 0 0 0 3px rgba(122, 186, 255, 0.2);
        }

        textarea {resize: vertical; min-height: 150px;}

        /* --- Estilos del Botón --- */
        .submit-btn {
            padding: 16px 30px;
            background: var(--primary-button-bg);
            color: var(--body-bg-color);
            border: none;
            border-radius: 10px;
            font-weight: bold;
            font-size: 1rem;
            cursor: pointer;
            transition: background 0.3s ease, transform 0.2s ease, box-shadow 0.3s ease;
            width: 100%;
        }
        .dark-mode .submit-btn {
            color: var(--primary-button-bg);
            background: var(--body-bg-color);
        }

        .submit-btn:hover {
            background: #333333;
            transform: translateY(-2px) scale(1.01); /* Leve elevación y escala */
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.15);
        }
        .dark-mode .submit-btn:hover {
            background: #cccccc;
        }
        
        /* --- Estilos de Información de Contacto --- */
        .contact-info {
            padding: 30px;
            border-left: 1px solid var(--border-color); /* Separador elegante */
        }
        .dark-mode .contact-info {
            border-left: 1px solid #333333;
        }

        .info-item {
            display: flex;
            align-items: center;
            margin-bottom: 25px;
            font-size: 1rem;
        }
        .info-item iconify-icon {
            font-size: 24px;
            color: var(--accent-color);
            margin-right: 15px;
            flex-shrink: 0; /* Asegura que el ícono no se encoja */
        }
        .info-item strong {
            font-weight: 600;
            color: var(--text-color);
            display: block;
            margin-bottom: 2px;
        }
        .info-item span {
            color: var(--secondary-text-color);
            font-size: 0.9rem;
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
            header nav { display: none; } /* Ocultar nav de escritorio en móvil */
            .hero h2 { font-size: 2.2rem; }
            .contact-card {
                grid-template-columns: 1fr;
                padding: 30px;
            }
            .contact-info {
                border-left: none;
                border-top: 1px solid var(--border-color);
                padding-top: 30px;
                margin-top: 20px;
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
            <li><a href="{{route('about')}}">Nosotros</a></li>
            <li><a href="{{route('shop')}}">Tienda</a></li>
            <li><a href="{{route('contact')}}">Contacto</a></li>
            <li><a href="{{route('faqs')}}">FAQs</a></li>
        </ul>
        
        <!-- Contenedor de Utilidades -->
        <ul class="util-icons">
            <li>
                <a href="#" id="mode-toggle" class="d-flex align-items-center" aria-label="Cambiar a Modo Oscuro" onclick="event.preventDefault(); toggleMode();">
                    <iconify-icon id="mode-icon" icon="line-md:sun-to-moon-transition"></iconify-icon>
                    <button class="toggle-btn" onclick="toggleMode()"> Modo Oscuro</button>
                </a>
            </li>
            <li><a href="#" aria-label="Carrito de compras"><iconify-icon icon="lucide:shopping-cart"></iconify-icon></a></li>
        </ul>
    </nav>
</header>

<section class="hero">
    <h2>Conéctate con ARTEVO</h2>
    <p>Estamos a tu disposición para resolver cualquier duda, consulta o solicitud especial. ¡Escríbenos!</p>
</section>

<div class="contact-container">
    <div class="contact-card">
        <!-- Columna del Formulario -->
        <div class="contact-form">
            <h3>Envíanos un mensaje</h3>
            <form onsubmit="event.preventDefault(); showConfirmation();">
                <div class="form-group">
                    <label for="name">Nombre Completo</label>
                    <input type="text" id="name" placeholder="Juan Pérez" required>
                </div>
                <div class="form-group">
                    <label for="email">Correo Electrónico</label>
                    <input type="email" id="email" placeholder="correo@ejemplo.com" required>
                </div>
                <div class="form-group">
                    <label for="subject">Asunto</label>
                    <input type="text" id="subject" placeholder="Consulta sobre pedido / Solicitud de cotización" required>
                </div>
                <div class="form-group">
                    <label for="message">Mensaje</label>
                    <textarea id="message" placeholder="Describe tu consulta detalladamente aquí..." required></textarea>
                </div>
                <button type="submit" class="submit-btn">Enviar Mensaje</button>
            </form>
            
            <!-- Mensaje de Confirmación (Oculto por defecto) -->
            <div id="confirmation-message" style="display: none; margin-top: 20px; padding: 15px; background: var(--accent-color); color: white; border-radius: 8px; text-align: center; font-weight: 500;">
                ¡Gracias! Tu mensaje ha sido enviado. Te responderemos en menos de 24 horas.
            </div>

        </div>

        <!-- Columna de Información de contacto -->
        <div class="contact-info">
            <h3>Información de contacto</h3>

            <div class="info-item">
                <iconify-icon icon="lucide:mail"></iconify-icon>
                <div>
                    <strong>Correo Electrónico</strong>
                    <span>soporte@artevo.com</span>
                </div>
            </div>

            <div class="info-item">
                <iconify-icon icon="lucide:phone"></iconify-icon>
                <div>
                    <strong>Llámanos</strong>
                    <span>+52 555-555-5555</span>
                </div>
            </div>

            <div class="info-item">
                <iconify-icon icon="lucide:map-pin"></iconify-icon>
                <div>
                    <strong>Ubicación Central</strong>
                    <span>Av. Ejemplo 123, Ciudad, País</span>
                </div>
            </div>

            <div class="info-item">
                <iconify-icon icon="lucide:clock"></iconify-icon>
                <div>
                    <strong>Horario de Atención</strong>
                    <span>Lunes a Viernes, 9:00 - 18:00 (GMT-6)</span>
                </div>
            </div>
        </div>
    </div>
</div>

<footer>
    <p>&copy; 2025 ARTEVO. Todos los derechos reservados.</p>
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
    
    // --- LÓGICA DEL FORMULARIO (Simulación de Envío) ---
    function showConfirmation() {
        const messageBox = document.getElementById('confirmation-message');
        
        // Simular el proceso de envío
        console.log("Formulario enviado (simulación)");
        
        // Mostrar mensaje de confirmación
        messageBox.style.display = 'block';
        
        // Opcional: Ocultar el mensaje después de 5 segundos
        setTimeout(() => {
            messageBox.style.display = 'none';
        }, 5000);
        
        // Aquí iría la lógica real para enviar los datos (fetch, AJAX, etc.)
    }
</script>
</body>
</html>
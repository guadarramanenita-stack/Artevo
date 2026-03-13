<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQs | ARTEVO - Respuestas Rápidas</title>

    <!-- Carga de Iconify para los iconos -->
    <script src="https://code.iconify.design/iconify-icon/1.0.8/iconify-icon.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet">

    <style>
        /* ---------------------------------------------------------------------- */
        /* --- VARIABLES Y MODO OSCURO (Minimalista) --- */
        /* ---------------------------------------------------------------------- */
        :root {
            --body-bg-color: #f8f8f8; /* Fondo muy claro */
            --text-color: #1a1a1a;
            --secondary-text-color: #666;
            --link-color: #000000;
            --navbar-bg-color: #ffffff;
            --card-bg-color: #ffffff;
            --shadow-color: rgba(0, 0, 0, 0.08);
            --border-color: #e0e0e0;
            --primary-button-bg: #1a1a1a;
            --accent-color: #333;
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
            --accent-color: #b3b3b3;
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
        /* --- Hero Section (Añade Contraste) --- */
        /* ---------------------------------------------------------------------- */
        .hero {
            background: var(--primary-button-bg); /* Usa el color principal para contraste */
            color: var(--body-bg-color); 
            text-align: center; 
            padding: 80px 20px; 
            margin-bottom: 40px;
        }
        .dark-mode .hero {
             background: var(--primary-button-hover); 
             color: var(--primary-button-bg); 
        }
        .hero h2 {
            font-size: 3rem; 
            margin-bottom: 15px; 
            font-weight: 800;
            color: inherit; /* Hereda el color del hero (blanco en modo claro, oscuro en dark) */
        }
        .hero p {
            font-size: 1.2rem; 
            color: inherit; 
            opacity: 0.8;
            max-width: 600px;
            margin: 0 auto;
        }

        /* ---------------------------------------------------------------------- */
        /* --- Acordeón Elegante con Animación --- */
        /* ---------------------------------------------------------------------- */

        .faq-container {
            max-width: 1000px;
            margin: 50px auto 80px;
            padding: 0 20px;
        }

        .faq-item {
            background-color: var(--card-bg-color);
            margin-bottom: 25px; /* Más espacio entre elementos */
            border-radius: 16px; /* Bordes suaves */
            box-shadow: 0 6px 20px var(--shadow-color);
            overflow: hidden;
            border: 1px solid var(--border-color);
            transition: box-shadow 0.3s ease, border-color 0.3s ease;
        }
        .faq-item:hover {
            box-shadow: 0 10px 30px var(--shadow-color);
        }

        .faq-question {
            padding: 22px 30px; /* Más padding */
            cursor: pointer;
            font-weight: 600;
            font-size: 1.1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            user-select: none;
            color: var(--text-color);
            transition: background-color 0.3s ease;
        }
        .faq-question:hover {
            background-color: var(--border-color); /* Hover sutil */
        }
        .dark-mode .faq-question:hover {
            background-color: #2a2a2a;
        }

        /* Ícono de Más/Menos con Animación de Rotación */
        .faq-question::after {
            content: '\002B'; /* Símbolo Más (+) */
            font-size: 1.8rem;
            font-weight: 300;
            color: var(--accent-color); /* Color de acento para el ícono */
            transition: transform 0.3s ease;
            line-height: 1;
        }

        .faq-question.active::after {
            content: '\2212'; /* Símbolo Menos (-) */
            transform: rotate(0deg); /* No necesitamos rotar el menos, solo cambiar el símbolo */
        }

        /* La magia de la animación: transiciona el max-height */
        .faq-answer {
            /* Inicialmente invisible, pero preparado para expandirse */
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.5s ease-in-out; /* Transición suave */
            padding: 0 30px;
        }

        .faq-answer-content {
            padding-bottom: 22px;
            font-size: 1rem;
            line-height: 1.6;
            color: var(--secondary-text-color);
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
        /* --- Estilos Flotantes (WA - Conservados del anterior) --- */
        /* ---------------------------------------------------------------------- */
        #wa-floating {
            position: fixed; left: 20px; bottom: 20px; width: 60px; height: 60px;
            display: inline-flex; align-items: center; justify-content: center;
            background: linear-gradient(135deg, #25D366 0%, #128C7E 100%);
            color: white; border-radius: 50%; box-shadow: 0 8px 20px rgba(0,0,0,0.25);
            text-decoration: none; z-index: 1000; transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        #wa-floating:hover {
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 15px 30px rgba(0,0,0,0.3);
        }
        #wa-floating svg { width: 30px; height: 30px; fill: white; }

        @media(max-width: 768px) {
            header { padding: 15px 25px; }
            header nav { display: none; }
            .hero h2 { font-size: 2.2rem; }
            .faq-question { padding: 18px 20px; font-size: 1rem; }
            .faq-answer-content { padding-bottom: 18px; }
        }
        
    </style>
</head>
<body>
<script></script>
<header>
    <h1>ARTEVO</h1>
    <nav>
        <!-- Navegación de escritorio (oculta en móvil) -->
        <ul class="hidden sm:flex">
            <li><a href="{{ url('/') }}">Inicio</a></li>
            <li><a href="{{route('about')}}">Nosotros</a></li>
            <li><a href="{{ route('shop') }}">Tien da</a></li>
            <li><a href="{{route ('contact')}}">Contacto</a></li>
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
    <h2>Preguntas Frecuentes</h2>
    <p>Encuentra respuestas rápidas y claras sobre envíos, devoluciones y personalización de productos ARTEVO.</p>
</section>

<div class="faq-container">
    <div class="faq-item">
        <div class="faq-question" data-target="answer-1">¿Cuánto tiempo tarda en llegar mi pedido?</div>
        <div class="faq-answer" id="answer-1">
            <div class="faq-answer-content">
                El tiempo de procesamiento es de 24 a 48 horas. Una vez enviado, la entrega estándar tarda entre <strong>3 a 7 días hábiles</strong>. Recibirás una notificación por correo electrónico con tu número de seguimiento tan pronto como el paquete salga de nuestro almacén.
            </div>
        </div>
    </div>
    <div class="faq-item">
        <div class="faq-question" data-target="answer-2">¿Puedo personalizar todos los productos?</div>
        <div class="faq-answer" id="answer-2">
            <div class="faq-answer-content">
                La personalización está disponible para artículos específicos indicados con la etiqueta "Personalizable". Puedes elegir tallas, colores y añadir texto o diseños en escala de grises directamente en la página del producto.
            </div>
        </div>
    </div>t
    <div class="faq-item">
        <div class="faq-question" data-target="answer-3">¿Qué métodos de pago aceptan?</div>
        <div class="faq-answer" id="answer-3">
            <div class="faq-answer-content">
                Aceptamos todas las principales tarjetas de crédito y débito (Visa,  Mastercard, Amex), así como pagos seguros a través de <strong>PayPal</strong>. Próximamente incorporaremos opciones de pago a plazos.
            </div>
        </div>
    </div>
    <div class="faq-item">
        <div class="faq-question" data-target="answer-4">¿Cuál es su política de devoluciones y cambios?</div>
        <div class="faq-answer" id="answer-4">
            <div class="faq-answer-content">
                Aceptamos devoluciones o cambios dentro de los <strong>30 días posteriores a la compra</strong>, siempre y cuando los artículos no hayan sido usados, lavados y conserven sus etiquetas originales. Los productos personalizados no son elegibles para devolución, salvo por defectos de fábrica.
            </div>
        </div>
    </div>
    <div class="faq-item">
        <div class="faq-question" data-target="answer-5">¿Cómo puedo contactar al soporte técnico?</div>
        <div class="faq-answer" id="answer-5">
            <div class="faq-answer-content">
                Puedes contactarnos de tres maneras: 
                <ol>
                    <li>Usando nuestro formulario de contacto en la sección 'Contacto'.</li>
                    <li>Enviando un correo electrónico a <strong>soporte@artevo.com</strong>.</li>
                    <li>Usando el botón flotante de WhatsApp en la esquina inferior izquierda para atención inmediata.</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<footer>
    <p>&copy; 2025 ARTEVO. Todos los derechos reservados.</p>
</footer>

<!-- WHATSAPP FLOATING BUTTON -->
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
    

    // --- LÓGICA DEL ACORDEÓN CON TRANSICIÓN (Elegante) ---

    function setupAccordion() {
        const faqQuestions = document.querySelectorAll('.faq-question');

        faqQuestions.forEach(q => {
            q.addEventListener('click', () => {
                const answer = q.nextElementSibling;
                const isActive = q.classList.contains('active');

                // 1. Cerrar todos los demás acordeones
                faqQuestions.forEach(otherQ => {
                    if (otherQ !== q && otherQ.classList.contains('active')) {
                        otherQ.classList.remove('active');
                        otherQ.nextElementSibling.style.maxHeight = 0;
                    }
                });

                // 2. Abrir o cerrar el acordeón actual
                q.classList.toggle('active');

                if (isActive) {
                    // Si estaba activo, lo cerramos
                    answer.style.maxHeight = 0;
                } else {
                    // Si no estaba activo, lo abrimos
                    // Usamos scrollHeight para obtener la altura real y permitir la transición
                    answer.style.maxHeight = answer.scrollHeight + "px";
                }
            });
        });
    }

    // --- INICIALIZACIÓN GENERAL ---
    document.addEventListener('DOMContentLoaded', () => {
        // Inicializar Modo Oscuro
        const storedMode = localStorage.getItem('colorMode');
        const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
        applyMode(storedMode || (prefersDark ? 'dark' : 'light'));

        // Configurar Acordeón
        setupAccordion();
    });
</script>
</body>
</html>

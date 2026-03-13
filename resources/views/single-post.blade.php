<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mochila Minimalista: La Evolución del Estilo | ARTEVO</title>
  
  <!-- Carga de Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Fuente Inter -->
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap');
    
    /* Configuración de Transición de Modo OscurO */
    body {
      font-family: 'Inter', sans-serif;
      transition: background-color 0.5s ease; /* Transición suave del fondo */
      /* Fondo base claro */
      background-color: #f8fafc; /* Tailwind: bg-slate-50 */
    }
    
    /* Clase principal para el modo oscuro */
    .dark-mode {
      background-color: #0f172a; /* Tailwind: bg-slate-900 */
    }

    /* Estilos para el Hero con Overlay Dramático */
    .hero-image-overlay {
        background-image: linear-gradient(to top, rgba(15, 23, 42, 0.9) 0%, rgba(15, 23, 42, 0) 100%);
    }
    .dark-mode .hero-image-overlay {
        background-image: linear-gradient(to top, rgba(15, 23, 42, 1) 0%, rgba(15, 23, 42, 0) 100%);
    }

    /* Scroll Reveal Animation */
    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .scroll-reveal {
      opacity: 0;
      transform: translateY(50px);
      transition: opacity 1s cubic-bezier(0.25, 0.46, 0.45, 0.94), transform 1s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    }
    .scroll-reveal.is-visible {
      opacity: 1;
      transform: translateY(0);
    }

    /* Estilos del Contenido (Prose) para Modo Oscuro/Claro */
    /* Aseguramos que el contenido tipográfico se vea bien en ambos modos */
    .post-content-area :is(h1, h2, h3, h4, strong) {
      color: #1f2937; /* Gris oscuro para claro */
      transition: color 0.5s;
    }
    .dark-mode .post-content-area :is(h1, h2, h3, h4, strong) {
      color: #f3f4f6; /* Casi blanco para oscuro */
    }
    .post-content-area p, .post-content-area li {
        color: #4b5563; /* Gris medio para claro */
        transition: color 0.5s;
    }
    .dark-mode .post-content-area p, .dark-mode .post-content-area li {
        color: #9ca3af; /* Gris claro para oscuro */
    }
    
  </style>
  <!-- Carga de Iconify para los iconos -->
  <script src="https://code.iconify.design/iconify-icon/1.0.8/iconify-icon.min.js"></script>
</head>

<body class="transition duration-500">

<!-- HEADER / NAVBAR (Mejorado con Tailwind) -->
<header class="sticky top-0 z-40 bg-white/95 dark-mode:bg-slate-900/95 backdrop-blur-md shadow-xl transition duration-500 border-b border-gray-100 dark-mode:border-slate-800">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center h-16">
      <a href="#" class="text-2xl font-extrabold text-gray-900 dark-mode:text-white transition duration-500">ARTEVO</a>
      
      <!-- Menú y Utilidades -->
      <div class="flex items-center space-x-4">
        <nav class="hidden lg:flex lg:space-x-8">
            <a href="#" class="text-gray-600 dark-mode:text-gray-400 hover:text-black dark-mode:hover:text-white px-3 py-2 text-sm font-medium transition duration-300">Tienda</a>
            <a href="#" class="text-black dark-mode:text-white px-3 py-2 text-sm font-bold border-b-2 border-black dark:border-white transition duration-300">Blog</a>
        </nav>
        
        <!-- Botón Modo Oscuro/Claro -->
        <button id="mode-toggle" onclick="toggleMode()" class="flex items-center text-gray-600 dark-mode:text-gray-400 hover:text-black dark-mode:hover:text-white transition duration-500" aria-label="Cambiar Modo">
          <iconify-icon id="mode-icon" icon="line-md:sun-to-moon-transition" class="text-2xl"></iconify-icon>
          <span class="hidden lg:inline text-sm font-medium ml-2">Modo Oscuro</span>
        </button>
        
        <!-- Icono Carrito -->
        <a href="#" class="text-gray-600 dark-mode:text-gray-400 hover:text-black dark-mode:hover:text-white transition duration-300" aria-label="Carrito de compras">
          <iconify-icon icon="lucide:shopping-cart" class="text-2xl"></iconify-icon>
        </a>
      </div>
    </div>
  </div>
</header>

<!-- HERO SECTION: IMAGEN DESTACADA Y TÍTULO DRAMÁTICO -->
<section class="relative h-[450px] md:h-[600px] overflow-hidden">
    <!-- Imagen de Fondo (Placeholder) -->
    <img src="images/DAM-068-N_1.jpg" 
         alt="Mochila Minimalista ARTEVO en acción" 
         class="absolute inset-0 w-full h-full object-cover filter brightness-75">
    
    <!-- Overlay Oscuro con Degradado (Efecto dramático) -->
    <div class="hero-image-overlay absolute inset-0 transition duration-500"></div>
    
    <!-- Contenido del Título Centrado -->
    <div class="relative z-10 flex items-end justify-center h-full max-w-5xl mx-auto p-8 text-center">
        <div class="scroll-reveal is-visible" style="transition-delay: 0.1s;">
            <p class="text-xs uppercase tracking-widest text-teal-400 font-semibold mb-2">PRODUCTOS / INNOVACIÓN</p>
            <h1 class="text-5xl md:text-7xl font-extrabold text-white leading-tight mb-4 shadow-text">
                Mochila Minimalista ARTEVO: La Evolución del Estilo Diario
            </h1>
            <div class="text-lg text-gray-300 font-medium">
                Publicado por <span class="text-white font-bold">ARTEVO TEAM</span> el 20 de septiembre de 2025
            </div>
        </div>
    </div>
</section>

<!-- POST CONTENT CONTAINER -->
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 -mt-20 md:-mt-32 relative z-20">
  
  <!-- Cuerpo del Post (Fondo Blanco/Oscuro, Esquina Redondeada) -->
  <article class="bg-white dark-mode:bg-gray-800 rounded-3xl p-6 md:p-10 shadow-2xl dark-mode:shadow-none border border-gray-100 dark-mode:border-gray-700 transition duration-500">
    
    <!-- Metadatos de lectura -->
    <div class="flex justify-between items-center text-sm text-gray-500 dark-mode:text-gray-400 mb-8 border-b pb-4 dark-mode:border-gray-700 scroll-reveal" style="transition-delay: 0.2s;">
        <span class="flex items-center space-x-2"><iconify-icon icon="lucide:clock" class="text-lg"></iconify-icon><span>5 min de lectura</span></span>
        <span class="flex items-center space-x-2"><iconify-icon icon="lucide:calendar" class="text-lg"></iconify-icon><span>Última actualización: 22/09/2025</span></span>
    </div>

    <!-- Contenido Principal (Usando Tailwind Prose para tipografía limpia) -->
    <div class="post-content-area space-y-8 scroll-reveal" style="transition-delay: 0.3s;">

        <p class="text-xl font-serif leading-relaxed text-gray-700 dark-mode:text-gray-300 first-letter:text-6xl first-letter:font-bold first-letter:text-black dark-mode:first-letter:text-white">
            En un mundo donde la eficiencia y el estilo deben coexistir, la Mochila Minimalista ARTEVO no es solo un accesorio, es una declaración. Hemos escuchado las peticiones de nuestra comunidad y hemos diseñado un producto que elimina lo superfluo para destacar solo lo esencial: **durabilidad, seguridad y una estética impecable**.
        </p>

        <h2 class="text-3xl font-extrabold mt-12 mb-4 pt-4 border-t border-gray-200 dark-mode:border-gray-700">El Arte de la Simplicidad</h2>
        <p>Nuestro enfoque minimalista se centra en la función. Cada bolsillo, cada costura y cada cierre ha sido meticulosamente planeado para servir a un propósito. Atrás quedaron los días de mochilas abultadas y desorganizadas. Con ARTEVO, cada objeto tiene su lugar.</p>
        
        <blockquote class="border-l-4 border-black dark-mode:border-white pl-6 italic text-gray-600 dark-mode:text-gray-400">
            "El minimalismo no es la ausencia de algo, sino la cantidad perfecta de algo." - Nicholas Burroughs
        </blockquote>

        <h3 class="text-2xl font-bold mt-10 mb-4">Características de Vanguardia</h3>
        <ul class="list-disc list-inside space-y-2 ml-4">
            <li><strong class="font-semibold">Material Balístico:</strong> Resistencia superior a la abrasión y el agua.</li>
            <li><strong class="font-semibold">Compartimento 'Stealth':</strong> Bolsillo oculto con RFID blocking para tarjetas y pasaporte.</li>
            <li><strong class="font-semibold">Confort Ergonómico:</strong> Correas acolchadas con ventilación de malla para uso prolongado.</li>
        </ul>

        <div class="my-10 text-center">
            <img src="https://placehold.co/900x500/d1d5db/4b5563?text=ARTEVO+en+uso+Urbano" alt="Mochila ARTEVO en un entorno urbano" class="w-full h-auto rounded-xl shadow-lg scroll-reveal" style="transition-delay: 0.4s;">
            <p class="text-sm text-gray-400 mt-3 italic">Fotografía: Llevando solo lo esencial. Diseño que se adapta a ti.</p>
        </div>

        <p>Ya sea que te dirijas a una reunión importante, a la universidad o a un viaje de fin de semana, la Mochila ARTEVO está diseñada para acompañarte con discreción y confianza. Te invitamos a experimentar la diferencia.</p>
    </div>

    <!-- Sección de Llama a la Acción (CTA) -->
    <div class="mt-12 pt-8 border-t border-gray-200 dark-mode:border-gray-700 text-center scroll-reveal" style="transition-delay: 0.5s;">
        <h3 class="text-3xl font-extrabold text-black dark-mode:text-white mb-4">¿Listo para mejorar tu estilo?</h3>
        <p class="text-gray-600 dark-mode:text-gray-400 mb-6">Explora todos los colores y detalles técnicos en nuestra tienda.</p>
        <a href="{{route('productos')}}" class="inline-flex items-center px-8 py-3 text-lg font-bold text-white bg-black rounded-full shadow-2xl hover:bg-gray-700 transition duration-300 transform hover:scale-105 active:scale-95">
            Comprar Mochila ARTEVO
            <iconify-icon icon="lucide:arrow-right" class="ml-3 text-xl"></iconify-icon>
        </a>
    </div>

  </article>


  <!-- Sección de Comentarios (Sigue un diseño más moderno) -->
  <section class="mt-16 mb-10 p-6 md:p-8 bg-white dark-mode:bg-gray-800 rounded-3xl shadow-xl dark-mode:shadow-none border border-gray-100 dark-mode:border-gray-700 transition duration-500 scroll-reveal" style="transition-delay: 0.6s;">
    <h3 class="text-2xl font-extrabold text-gray-900 dark-mode:text-white mb-8">Comentarios (2)</h3>
    
    <!-- Lista de Comentarios -->
    <div class="space-y-6">
      <div class="comment border-b border-gray-200 dark-mode:border-gray-700 pb-4">
        <div class="flex items-center mb-2">
            <div class="w-10 h-10 bg-black text-white rounded-full flex items-center justify-center font-bold mr-3">LF</div>
            <div>
                <div class="comment-author font-bold text-gray-900 dark-mode:text-white">Luis F.</div>
                <p class="text-xs text-gray-500 dark-mode:text-gray-400">Hace 3 días</p>
            </div>
        </div>
        <p class="text-gray-700 dark-mode:text-gray-300 pl-12">Excelente producto, cómodo y elegante. Lo uso todos los días.</p>
      </div>
      <div class="comment border-b border-gray-200 dark-mode:border-gray-700 pb-4">
        <div class="flex items-center mb-2">
            <div class="w-10 h-10 bg-teal-600 text-white rounded-full flex items-center justify-center font-bold mr-3">MG</div>
            <div>
                <div class="comment-author font-bold text-gray-900 dark-mode:text-white">María G.</div>
                <p class="text-xs text-gray-500 dark-mode:text-gray-400">Hace 1 semana</p>
            </div>
        </div>
        <p class="text-gray-700 dark-mode:text-gray-300 pl-12">Me encantó, muy bien distribuido y resistente. ¡Vale cada peso!</p>
      </div>
    </div>

    <!-- Formulario de Comentarios -->
    <div class="comment-form mt-10 pt-6 border-t border-gray-200 dark-mode:border-gray-700">
      <h4 class="text-xl font-bold text-gray-900 dark-mode:text-white mb-5">Deja tu comentario</h4>
      <input type="text" placeholder="Nombre (Requerido)" required class="w-full p-3 mb-4 border border-gray-300 dark-mode:border-gray-600 rounded-lg bg-gray-50 dark-mode:bg-gray-700 text-gray-900 dark-mode:text-gray-100 focus:ring-2 focus:ring-black focus:border-black transition duration-150">
      <input type="email" placeholder="Correo (No será publicado)" required class="w-full p-3 mb-4 border border-gray-300 dark-mode:border-gray-600 rounded-lg bg-gray-50 dark-mode:bg-gray-700 text-gray-900 dark-mode:text-gray-100 focus:ring-2 focus:ring-black focus:border-black transition duration-150">
      <textarea placeholder="Escribe tu comentario aquí..." rows="5" required class="w-full p-3 mb-6 border border-gray-300 dark-mode:border-gray-600 rounded-lg bg-gray-50 dark-mode:bg-gray-700 text-gray-900 dark-mode:text-gray-100 focus:ring-2 focus:ring-black focus:border-black transition duration-150"></textarea>
      <button class="submit-btn px-6 py-3 bg-black text-white font-bold rounded-lg shadow-md hover:bg-gray-700 transition duration-300">
        Enviar Comentario
      </button>
    </div>
  </section>
</div>

<!-- FOOTER -->
<footer class="bg-gray-900 dark-mode:bg-black text-white py-8 mt-16 transition duration-500">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
    <p class="text-sm text-gray-400">&copy; 2025 ARTEVO. Todos los derechos reservados.</p>
  </div>
</footer>

<!-- WHATSAPP FLOATING BUTTON (Mantenido) -->
<a href="https://wa.me/XXXXXXXXXX" target="_blank" id="wa-floating" aria-label="Chatea con nosotros por WhatsApp"
    class="fixed left-4 bottom-4 w-14 h-14 flex items-center justify-center bg-gradient-to-br from-green-500 to-teal-600 text-white rounded-xl shadow-2xl transition duration-200 hover:scale-[1.05] z-50">
    <!-- Icono de WhatsApp SVG -->
    <svg viewBox="0 0 24 24" height="26px" width="26px" preserveAspectRatio="xMidYMid meet" version="1.1" x="0px" y="0px" enable-background="new 0 0 24 24" xml:space="preserve"><path d="M12 2C6.5 2 2 6.5 2 12c0 1.5 0.4 2.9 1 4.2L2.1 22l6.2-1.7c1.2 0.4 2.5 0.7 3.7 0.7 5.5 0 10-4.5 10-10S17.5 2 12 2zm3.3 14.8c-.3.8-1.5 1.4-2.2 1.5-.7.1-1.3.1-2.1-.2-2.1-.9-3.5-3.3-3.6-3.3-.3-.4-.7-.9-.7-1.3-.2-.4-.2-.8 0-1.1.2-.4.7-.6 1.1-.8.4-.2.9-.2 1.3-.2.3 0 .6 0 .9.1.4.1.7.2.9.4.2.3.4.7.6 1.1.2.4.3.7.1 1.1-.2.4-.4.7-.7 1-.3.3-.6.6-.9.8-.3.2-.5.3-.8.4-.4.1-.7 0-1-.1-.3-.1-.5-.2-.7-.4-.3-.3-.5-.7-.7-1.1l-.1-.2c-.3-.7-.6-1.4-.6-2.2.3-.7.7-1.4 1-2.1.3-.7.6-1.3.8-1.8.2-.5.5-1 .7-1.4.3-.6.6-1.1 1-1.5.4-.5.8-.8 1.3-1.1.5-.3 1-.5 1.5-.6.5-.1 1.1-.1 1.6 0 .5 0 1 .1 1.4.3.4.2.8.5 1.1.8.3.3.6.7.8 1.1.2.5.3 1 .3 1.5 0 .5-.1 1-.3 1.5-.2.5-.5 1-.8 1.4-.3.4-.6.8-1 1.1-.4.3-.8.6-1.2.8-.4.2-.8.3-1.2.3-.5 0-.9-.1-1.3-.3-.4-.2-.7-.4-1-.7zm.9-8.4c-.1 0-.2 0-.3.1-.1 0-.2.1-.3.2-.1.1-.1.2-.2.3-.1.1-.1.2-.1.3s0 .2.1.3c.1.1.2.2.3.3.1.1.2.1.3.1.1 0 .2 0 .3-.1.1-.1.2-.2.3-.3.1-.1.1-.2.1-.3s0-.2-.1-.3c-.1-.1-.2-.2-.3-.2-.1-.1-.2-.1-.3-.1z"/></svg>
</a>


<script>
  // --- MODO OSCURO (Refinado para Tailwind) ---

  function applyMode(mode) {
    const body = document.body;
    const icon = document.getElementById('mode-icon');
    const toggleBtnText = document.querySelector('#mode-toggle span');
    
    if (mode === 'dark') {
      body.classList.add('dark-mode');
      if (icon) icon.setAttribute('icon', 'line-md:moon-to-sun-transition');
      if (toggleBtnText) toggleBtnText.textContent = 'Modo Claro';
      localStorage.setItem('colorMode', 'dark');
    } else {
      body.classList.remove('dark-mode');
      if (icon) icon.setAttribute('icon', 'line-md:sun-to-moon-transition');
      if (toggleBtnText) toggleBtnText.textContent = 'Modo Oscuro';
      localStorage.setItem('colorMode', 'light');
    }
  }

  function toggleMode() {
    const currentMode = document.body.classList.contains('dark-mode') ? 'light' : 'dark';
    applyMode(currentMode);
  }

  // --- SCROLL REVEAL / ANIMACIÓN CASCADA ---
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target); // Detiene la observación una vez visible
        }
    });
  }, {
    rootMargin: '0px',
    threshold: 0.1 // Se activa cuando el 10% del elemento es visible
  });


  // --- INICIALIZACIÓN ---

  document.addEventListener('DOMContentLoaded', () => {
    // 1. Inicializar Modo Oscuro (Usa preferencia guardada o sistema)
    const storedMode = localStorage.getItem('colorMode');
    const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
    applyMode(storedMode || (prefersDark ? 'dark' : 'light'));

    // 2. Aplicar Scroll Reveal a todos los elementos con la clase
    const scrollRevealElements = document.querySelectorAll('.scroll-reveal');
    scrollRevealElements.forEach(el => observer.observe(el));
    
    // El elemento del título ya está visible por defecto, lo marcamos para que no lo anime el observer
    document.querySelector('.hero .scroll-reveal').classList.add('is-visible');
  });
</script>
</body>
</html>
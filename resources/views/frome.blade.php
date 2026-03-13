<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mochila de Viaje Frome</title>
  <script type="module" src="https://unpkg.com/@google/model-viewer/dist/model-viewer.min.js"></script>

  
  <!-- Carga de Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Fuente Inter y Estilos Personalizados para animaciones -->
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap');
    
    /* Configuración de Transición de Modo Oscuro */
    body {
      font-family: 'Inter', sans-serif;
      transition: background-color 0.5s ease, color 0.5s ease; /* Transición suave */
      background-color: #ffffff; /* Modo Claro: Blanco Puro */
      color: #1f2937;
    }
    
    /* Modo Oscuro personalizado */
    .dark-mode {
      background-color: #121212;
      color: #e0e0e0;
    }
    .dark-mode .text-gray-900 { color: #ffffff !important; }
    .dark-mode .text-gray-600 { color: #d1d5db !important; }
    .dark-mode .bg-white { background-color: #1f2937 !important; }
    .dark-mode .border-gray-200 { border-color: #374151 !important; }
    .dark-mode .shadow-lg { box-shadow: none !important; }
    .dark-mode .add-cart-btn { background-color: #f3f4f6 !important; color: #1f2937 !important; }
    .dark-mode .add-cart-btn:hover { background-color: #d1d5db !important; }

    /* Animación CTA: Añadir al Carrito (Pulse Effect) */
    @keyframes pulse-shadow {
      0%, 100% { box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05); }
      50% { box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.2), 0 10px 10px -5px rgba(0, 0, 0, 0.1); }
    }
    .add-cart-btn {
      transition: all 0.2s ease-out;
      animation: none; /* Desactivado por defecto */
    }
    .add-cart-btn:hover {
        transform: scale(1.02);
        animation: pulse-shadow 1s ease-in-out infinite alternate;
    }

    /* Animación de entrada de producto (Fade-in-Up) */
    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .animate-fadeInUp {
      animation: fadeInUp 0.5s ease-out both;
    }
    
    /* Animación Scroll Reveal (Cascada) */
    .detail-block.is-visible {
      transition: opacity 1s ease-out, transform 1s ease-out;
      opacity: 1;
      transform: translateY(0);
    }
    .detail-block {
      opacity: 0;
      transform: translateY(50px);
      transition: opacity 0.5s, transform 0.5s;
    }

    /* Carrusel de Imagenes */
    .image-slide {
        opacity: 0;
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        transition: opacity 1s ease-in-out;
    }
    .image-slide.active {
        opacity: 1;
        z-index: 10;
    }

    /* 🔹 CONTENEDOR CON PROFUNDIDAD */
.perspective{
  perspective: 1200px;
}

/* 🔹 TARJETA BASE 3D */
.card-3d,
.card-3d-mouse{
  transform-style: preserve-3d;
  transition: transform .5s ease, box-shadow .5s ease;
  will-change: transform;
}

/* 🔹 EFECTO HOVER SIMPLE */
.card-3d:hover{
  transform: rotateX(8deg) rotateY(-12deg) scale(1.03);
  box-shadow: 0 40px 80px rgba(0,0,0,0.25);
}

/* 🔹 BRILLO DINÁMICO */
.card-3d-mouse::before{
  content: "";
  position: absolute;
  inset: 0;
  border-radius: inherit;
  background: radial-gradient(
    circle at var(--x, 50%) var(--y, 50%),
    rgba(255,255,255,0.25),
    transparent 40%
  );
  opacity: 0;
  transition: opacity .2s ease;
  pointer-events: none;
}

.card-3d-mouse:hover::before{
  opacity: 1;
}

/* 🔹 SOMBRA MÁS REALISTA */
.shadow-3xl{
  box-shadow:
    0 10px 25px rgba(0,0,0,0.15),
    0 25px 60px rgba(0,0,0,0.25);
}

/* 🔹 MEJOR RENDIMIENTO EN MÓVIL */
@media (max-width: 768px){
  .card-3d:hover{
    transform: none;
  }
}

  </style>
  <!-- Carga de Iconify para los iconos -->
  <script src="https://code.iconify.design/iconify-icon/1.0.8/iconify-icon.min.js"></script>
</head>

<body class="transition duration-500">

<!-- HEADER / NAVBAR -->
<header class="sticky top-0 z-40 bg-white dark-mode:bg-[#121212] shadow-lg transition duration-500 border-b border-gray-100 dark-mode:border-gray-800">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center h-16">
      <a href="#" class="text-2xl font-extrabold text-gray-900 dark-mode:text-white transition duration-500">ARTEVO</a>
      
      <!-- Menú y Utilidades -->
      <div class="flex items-center space-x-4">
        <!-- Enlaces Principales (Ocultos en móvil, solo visibles en desktop por simplicidad) -->
        <nav class="hidden lg:flex lg:space-x-8">
            <a href="#" class="text-gray-600 dark-mode:text-gray-400 hover:text-black dark-mode:hover:text-white px-3 py-2 text-sm font-medium transition duration-300">Tienda</a>
            <a href="#" class="text-gray-600 dark-mode:text-gray-400 hover:text-black dark-mode:hover:text-white px-3 py-2 text-sm font-medium transition duration-300">Blog</a>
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

<!-- MAIN PRODUCT CONTAINER (Sección de Compra) -->
<section id="buy-section" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 md:py-16">
  <div class="bg-white dark-mode:bg-gray-800 rounded-3xl p-6 md:p-10 transition duration-500 shadow-xl dark-mode:shadow-none border border-gray-100 dark-mode:border-gray-700">
    
    <!-- PRODUCT LAYOUT -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-16">
      
      <!-- COLUMNA 1: IMAGEN PRINCIPAL (Carrusel Animado) -->
      <div class="w-full">
        <!-- Contenedor del Carrusel con Auto-Play -->
        <div id="image-carousel-container" 
             class="relative overflow-hidden rounded-xl shadow-2xl dark-mode:shadow-xl h-[400px] md:h-[550px]"
             onmouseenter="pauseCarousel()" onmouseleave="resumeCarousel()"
             ontouchstart="pauseCarousel()" ontouchend="resumeCarousel()">
            
            <!-- Las imágenes se renderizan por JS y se animan con la clase .image-slide -->
            <!-- Nota: Usamos imágenes de placeholder universales y sustituimos las rutas locales -->
            <div id="image-slides">
                <!-- Slides se insertan aquí -->
            </div>

            <!-- Botones de Navegación -->
            <button class="arrow prev absolute top-1/2 left-3 transform -translate-y-1/2 bg-black/40 text-white p-3 rounded-full hover:bg-black/80 transition z-20" onclick="prevImage()">
                <iconify-icon icon="lucide:chevron-left" class="text-2xl"></iconify-icon>
            </button>
            <button class="arrow next absolute top-1/2 right-3 transform -translate-y-1/2 bg-black/40 text-white p-3 rounded-full hover:bg-black/80 transition z-20" onclick="nextImage()">
                <iconify-icon icon="lucide:chevron-right" class="text-2xl"></iconify-icon>
            </button>
        </div>

        <!-- Galería de Miniaturas (Selector de vista) -->
        <div id="thumbnailGallery" class="flex flex-wrap gap-3 justify-center mt-5">
          <!-- Las miniaturas se insertarán aquí por JS -->
        </div>
      </div>
      
      <!-- COLUMNA 2: INFORMACIÓN DEL PRODUCTO Y COMPRA -->
      <div class="product-info pt-8 lg:pt-0 space-y-6">
        <h1 class="text-3xl md:text-5xl font-extrabold text-gray-900 dark-mode:text-white animate-fadeInUp">
          Mochila de Viaje Frome
        </h1>
        <div class="text-3xl font-bold text-black dark-mode:text-gray-200 animate-fadeInUp" style="animation-delay: 0.1s;">
          $1,499 <span class="text-xl font-normal text-gray-500 dark-mode:text-gray-400">MXN</span>
        </div>
        
        <!-- Descripción y Puntos Clave -->
        <div class="text-gray-600 dark-mode:text-gray-300 leading-relaxed py-6 border-y border-gray-200 dark-mode:border-gray-700 animate-fadeInUp" style="animation-delay: 0.2s;">
          <ul class="list-none space-y-3">
            <li class="flex items-center"><iconify-icon icon="lucide:laptop" class="text-xl mr-3 text-black dark-mode:text-white flex-shrink-0"></iconify-icon> Compartimento acolchado para laptop 16".</li>
            <li class="flex items-center"><iconify-icon icon="lucide:zap" class="text-xl mr-3 text-black dark-mode:text-white flex-shrink-0"></iconify-icon> Cierre invisible y bolsillo oculto antirrobo.</li>
            <li class="flex items-center"><iconify-icon icon="lucide:droplets" class="text-xl mr-3 text-black dark-mode:text-white flex-shrink-0"></iconify-icon> Materiales resistentes al agua (Nylon Balístico).</li>
          </ul>
        </div>

        <!-- Opciones de Selección (Animadas) -->
        <div class="options space-y-5 animate-fadeInUp" style="animation-delay: 0.3s;">
          
          <!-- Selector de Color con Swatches -->
          <div>
            <label class="block text-sm font-medium mb-3 text-gray-700 dark-mode:text-gray-300">Selecciona Color:</label>
            <div id="color-options" class="flex space-x-4">
                <button data-color="negro" class="color-swatch w-10 h-10 rounded-full bg-black border-4 border-black ring-2 ring-transparent transition duration-300 hover:ring-gray-400" title="Negro Intenso"></button>
                <button data-color="gris" class="color-swatch w-10 h-10 rounded-full bg-gray-500 border-4 border-transparent ring-2 ring-transparent transition duration-300 hover:ring-gray-400" title="Gris Cósmico"></button>
                <button data-color="blanco" class="color-swatch w-10 h-10 rounded-full bg-gray-100 border-4 border-transparent ring-2 ring-transparent transition duration-300 hover:ring-gray-400" title="Blanco Lunar"></button>
            </div>
            <input type="hidden" id="selectedColor" value="negro">
          </div>

          <!-- Selectores de Capacidad y Cantidad -->
          <div>
            <label for="size" class="block text-sm font-medium mb-2 text-gray-700 dark-mode:text-gray-300">Capacidad:</label>
            <select id="size" class="w-full p-4 border border-gray-300 dark-mode:border-gray-600 rounded-xl bg-gray-50 dark-mode:bg-gray-700 text-gray-900 dark-mode:text-gray-100 focus:ring-2 focus:ring-black focus:border-black transition duration-150">
              <option value="mediano">28 Litros (Estándar)</option>
              <option value="pequeño">20 Litros (Compacta)</option>
              <option value="grande">35 Litros (Expandible)</option>
            </select>
          </div>
        </div>

        <!-- Botón de Acción Principal (Animación Llamativa) -->
        <button class="add-cart-btn w-full py-4 text-xl bg-black text-white font-extrabold rounded-xl shadow-xl hover:shadow-2xl transition duration-300 active:scale-98 tracking-wider animate-fadeInUp" style="animation-delay: 0.4s;">
          AÑADIR AL CARRITO | $1,499 MXN
        </button>
      </div>
    </div>
  </div>
</section>

<!-- SECCIÓN DE DETALLE DE IMÁGENES EN CASCADA (SCROLL REVEAL) -->
<section id="cascade-gallery" class="py-16 md:py-24 bg-white dark-mode:bg-[#121212] transition duration-500">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-20 md:space-y-32">
        
        <!-- Detalle 1: Primer Plano y Contexto -->
        <div class="detail-block">
    <h2 class="text-3xl md:text-4xl font-extrabold text-center mb-10 text-gray-900 dark-mode:text-white">
        Diseño Urbano, Hecho para Durar
    </h2>

    <model-viewer 
        src="models/mochilas viaje frome sin-777/Frome negro.glb"
        alt="Mochila 3D"
        auto-rotate
        camera-controls
        shadow-intensity="1"
        exposure="1"
        style="width:100%; height:500px;"
        class="rounded-2xl shadow-2xl bg-gray-100">
    </model-viewer>

    <p class="mt-8 text-center max-w-3xl mx-auto text-gray-600 dark-mode:text-gray-400">
        La construcción minimalista esconde una durabilidad industrial. 
        Resistencia al agua y al desgaste para tu día a día.
    </p>
</div>


        <!-- Detalle 2: Funcionalidad de Compartimentos -->
        <div class="detail-block">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
                <div class="order-2 md:order-1">
                    <h2 class="text-3xl md:text-4xl font-extrabold mb-5 text-gray-900 dark-mode:text-white">Organización Sin Estrés</h2>
                    <ul class="space-y-4 text-lg text-gray-700 dark-mode:text-gray-300">
                        <li class="flex items-center"><iconify-icon icon="lucide:battery-charging" class="text-2xl mr-3 text-black dark-mode:text-white"></iconify-icon> Puerto de carga USB (interno/externo).</li>
                        <li class="flex items-center"><iconify-icon icon="lucide:key-round" class="text-2xl mr-3 text-black dark-mode:text-white"></iconify-icon> Bolsillo secreto en el panel trasero para seguridad.</li>
                        <li class="flex items-center"><iconify-icon icon="lucide:luggage" class="text-2xl mr-3 text-black dark-mode:text-white"></iconify-icon> Correa de equipaje para viajar con facilidad.</li>
                    </ul>
                </div>
               <div class="order-1 md:order-2">
    <model-viewer 
        src="models/mochilas viaje frome sin-777/Frome negro.glb"
        alt="Compartimentos internos de la mochila"
        camera-controls
        auto-rotate
        shadow-intensity="1"
        exposure="1"
        style="width:100%; height:500px;"
        class="rounded-2xl shadow-2xl bg-gray-100">
    </model-viewer>
</div>

            </div>
        </div>
        
        <!-- Detalle 3: Material y Textura (Full Width) -->
        <div class="detail-block perspective">
    <div class="card-3d relative overflow-hidden rounded-2xl shadow-3xl min-h-[500px] flex items-center justify-center bg-gray-100 dark-mode:bg-gray-700">

        <img src="models/mochilas viaje frome sin-777/Frome negro.glb"
             alt="Primer plano de la textura del material"
             class="absolute inset-0 w-full h-full object-cover opacity-70">

        <div class="relative z-10 p-8 text-center max-w-xl">
            <h2 class="text-4xl md:text-5xl font-extrabold text-white drop-shadow-lg">
                Material Inigualable
            </h2>
            <p class="mt-4 text-xl text-gray-200">
                Nylon de triple capa, resistente al corte y 100% libre de PVC.
            </p>
        </div>

    </div>
</div>

    </div>
</section>
<!-- FOOTER -->
<footer class="bg-gray-900 dark-mode:bg-black text-white py-8 mt-12 transition duration-500">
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
  // --- PRODUCT DATA (Imágenes relacionadas con el color) ---
  const productData = {
  negro: [
    'models/mochila/mochila.jpgmodels/mochilas viaje frome sin-777/Frome negro.glb'
  ],

  gris: [
    '/images/termos/mochi1.png',
    '/images/termos/mochi2.png',
    '/images/termos/mochi3.png'
  ],

  blanco: [
    '/images/termos/mochi1.png',
    '/images/termos/mochi2.png',
    '/images/termos/mochi3.png'
  ]
};

  
  // --- ESTADO GLOBAL ---
  let currentIndex = 0;
  let carouselInterval;
  const AUTOPLAY_DELAY = 4000; // 4 segundos para reactivar
  
  // --- ELEMENTOS DOM ---
  const slidesContainer = document.getElementById('image-slides');
  const gallery = document.getElementById('thumbnailGallery');
  const colorInput = document.getElementById('selectedColor');
  const colorSwatches = document.querySelectorAll('.color-swatch');
  const detailBlocks = document.querySelectorAll('.detail-block');


  // --- CAROUSEL: AUTO-PLAY Y CONTROL DE PAUSA ---

  /** Inicia el carrusel en modo auto-play */
  function startCarousel() {
    // Si ya está corriendo, lo detenemos primero para evitar duplicados
    clearInterval(carouselInterval);
    carouselInterval = setInterval(nextImage, AUTOPLAY_DELAY);
  }

  /** Pausa el carrusel (llamado en hover/touch) */
  function pauseCarousel() {
    clearInterval(carouselInterval);
  }

  /** Reinicia el carrusel (llamado al dejar de interactuar) */
  function resumeCarousel() {
    // Esperamos 2 segundos antes de reactivar para evitar parpadeos
    setTimeout(startCarousel, 2000);
  }

  /** Muestra la imagen y actualiza el estado */
  function showImage(index) {
    const slides = slidesContainer.querySelectorAll('.image-slide');
    const thumbnails = gallery.querySelectorAll('img');
    const selectedColor = colorInput.value;

    if (!slides.length) return; 

    // Asegura que el índice esté dentro de los límites
    currentIndex = (index + slides.length) % slides.length;
    
    // Transición de las slides
    slides.forEach((slide, i) => {
        slide.classList.remove('active');
        if (i === currentIndex) {
            slide.classList.add('active');
        }
    });

    // Resaltar miniatura activa
    const activeBorderClass = selectedColor === 'blanco' ? 'border-gray-800' : 'border-black'; 
    
    thumbnails.forEach((img, i) => {
      img.classList.remove('border-black', 'dark-mode:border-white', 'border-gray-800', 'opacity-100');
      img.classList.add('border-transparent', 'opacity-60');
      if (i === currentIndex) {
        img.classList.add(activeBorderClass, 'dark-mode:border-white', 'opacity-100');
        img.classList.remove('opacity-60');
      }
    });
  }

  /** Muestra la siguiente imagen */
  function nextImage() {
    showImage(currentIndex + 1);
  }

  /** Muestra la imagen anterior */
  function prevImage() {
    showImage(currentIndex - 1);
  }

  // --- GALERÍA Y OPCIONES DE COLOR ---

  /** Inicializa las slides y la galería de miniaturas para el color seleccionado */
  function setupProductView(color) {
    slidesContainer.innerHTML = '';
    gallery.innerHTML = '';
    const images = productData[color];

    images.forEach((url, index) => {
      // Crear Slide Principal
      const slide = document.createElement('img');
      slide.src = url;
      slide.alt = `Vista ${index + 1} de la mochila ${color}`;
      slide.className = 'image-slide w-full h-full object-cover rounded-xl';
      slidesContainer.appendChild(slide);

      // Crear Miniatura
      const img = document.createElement('img');
      img.src = url;
      img.alt = `Miniatura ${index + 1}`;
      img.className = 'w-16 h-16 md:w-20 md:h-20 object-cover rounded-xl cursor-pointer border-2 transition duration-200 shadow-md';
      
      // Detener carrusel al hacer clic en la miniatura
      img.addEventListener('click', () => {
          pauseCarousel(); // Pausa
          showImage(index);
          resumeCarousel(); // Reactiva después de un tiempo
      });
      gallery.appendChild(img);
    });

    // Muestra la primera imagen para el nuevo color y arranca el carrusel
    showImage(0);
    startCarousel();
  }

  /** Maneja el cambio de color */
  function changeColor(event) {
      const selectedColor = event.currentTarget.getAttribute('data-color');
      colorInput.value = selectedColor;
      
      // Resalta el color seleccionado
      colorSwatches.forEach(swatch => {
          swatch.classList.remove('ring-black', 'dark-mode:ring-white', 'ring-2', 'border-black', 'border-gray-500', 'border-gray-100');
          swatch.classList.add('border-transparent');
          
          if (swatch.getAttribute('data-color') === selectedColor) {
              const border = selectedColor === 'blanco' ? 'border-gray-500' : 'border-black';
              swatch.classList.add(border, 'ring-2', 'ring-black/50', 'dark-mode:ring-white/50');
              swatch.classList.remove('border-transparent');
          }
      });

      // Renderiza la vista del producto
      setupProductView(selectedColor);
  }

  // --- SCROLL REVEAL (CASCADA) ---
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target); // Detiene la observación una vez visible
        }
    });
  }, {
    rootMargin: '0px',
    threshold: 0.2 // Se activa cuando el 20% del elemento es visible
  });

  // --- MODO OSCURO (Transición Cool) ---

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


  // --- INICIALIZACIÓN ---

  document.addEventListener('DOMContentLoaded', () => {
    // 1. Inicializar Modo Oscuro (Usa preferencia guardada o sistema)
    const storedMode = localStorage.getItem('colorMode');
    const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
    applyMode(storedMode || (prefersDark ? 'dark' : 'light'));

    // 2. Inicializar Event Listeners para Color
    colorSwatches.forEach(swatch => {
        swatch.addEventListener('click', changeColor);
    });

    // 3. Inicializar el producto por defecto (Negro) y arrancar carrusel
    document.querySelector('.color-swatch[data-color="negro"]').click();
    
    // 4. Iniciar Observación para la Cascada
    detailBlocks.forEach(block => observer.observe(block));
  });
  card.addEventListener('mousemove', e => {
  const rect = card.getBoundingClientRect();
  const x = e.clientX - rect.left;
  const y = e.clientY - rect.top;

  card.style.setProperty('--x', `${x}px`);
  card.style.setProperty('--y', `${y}px`);
});

</script>
</body>
</html>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mochila De Viaje Froome - ARTEVO</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.iconify.design/iconify-icon/1.0.8/iconify-icon.min.js"></script>
    <script type="module" src="https://unpkg.com/@google/model-viewer/dist/model-viewer.min.js"></script>
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap');
        body {
            font-family: 'Inter', sans-serif;
            transition: background-color 0.5s ease, color 0.5s ease;
            background-color: #f7f7f7;
            color: #1f2937;
        }
        /* Estilos Modo Oscuro */
        .dark-mode {
            background-color: #121212;
            color: #e0e0e0;
        }
        .dark-mode .bg-white { background-color: #1f2937 !important; }
        .dark-mode .text-gray-900 { color: #ffffff !important; }
        .dark-mode .text-gray-600 { color: #d1d5db !important; }
        .dark-mode .border-gray-200 { border-color: #374151 !important; }
        .dark-mode .add-cart-btn { background-color: #f3f4f6 !important; color: #1f2937 !important; }

        /* Estilos Específicos para el Visor 3D y Contenedor */
        model-viewer {
            width: 100%;
            height: 100%;
            border-radius: 1.5rem; /* rounded-3xl */
            background-color: #f3f4f6;
            display: block; /* Por defecto, visible */
        }
        .dark-mode model-viewer {
             background-color: #374151;
        }
        .product-view-main img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 1.5rem;
            display: none; /* Por defecto, oculto */
        }
        .color-swatch, .thumbnail-btn {
            cursor: pointer;
        }
        .thumbnail-btn.active {
            border-color: #000;
            box-shadow: 0 0 0 2px #000;
        }
        .dark-mode .thumbnail-btn.active {
            border-color: #fff;
            box-shadow: 0 0 0 2px #fff;
        }
    </style>
</head>

<body class="transition duration-500">

    <header class="sticky top-0 z-40 bg-white dark-mode:bg-[#121212] shadow-md transition duration-500 border-b border-gray-100 dark-mode:border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <a href="{{ url('/') }}" class="text-2xl font-extrabold text-gray-900 dark-mode:text-white transition duration-500">ARTEVO</a>
                
                <div class="flex items-center space-x-4">
                    <nav class="hidden lg:flex lg:space-x-8">
                        <a href="" class="text-gray-600 dark-mode:text-gray-400 hover:text-black dark-mode:hover:text-white px-3 py-2 text-sm font-medium transition duration-300">Catálogo</a>
                        <a href="#" class="text-gray-600 dark-mode:text-gray-400 hover:text-black dark-mode:hover:text-white px-3 py-2 text-sm font-medium transition duration-300">Blog</a>
                    </nav>
                    
                    <button id="mode-toggle" onclick="toggleMode()" class="flex items-center text-gray-600 dark-mode:text-gray-400 hover:text-black dark-mode:hover:text-white transition duration-500" aria-label="Cambiar Modo">
                        <iconify-icon id="mode-icon" icon="line-md:sun-to-moon-transition" class="text-2xl"></iconify-icon>
                    </button>
                    
                    <a href="#" class="text-gray-600 dark-mode:text-gray-400 hover:text-black dark-mode:hover:text-white transition duration-300" aria-label="Carrito de compras">
                        <iconify-icon icon="lucide:shopping-cart" class="text-2xl"></iconify-icon>
                    </a>
                </div>
            </div>
        </div>
    </header>

    ---

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 md:py-16">
        
        <div class="mb-8 text-sm text-gray-500 dark-mode:text-gray-400">
            <a href="" class="hover:underline">Catálogo</a> / 
            <span class="font-semibold text-gray-700 dark-mode:text-gray-300">Mochila Froome</span>
        </div>

        <div class="bg-white dark-mode:bg-gray-800 rounded-3xl p-6 md:p-10 transition duration-500 shadow-xl dark-mode:shadow-none border border-gray-100 dark-mode:border-gray-700">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-16 items-start">
                
                <div class="w-full flex space-x-4">
                    
                    <div id="thumbnail-gallery" class="flex flex-col space-y-3 w-20">
                        <button class="thumbnail-btn active w-full h-20 rounded-lg overflow-hidden border-2 border-transparent bg-gray-200 dark-mode:bg-gray-700 flex items-center justify-center transition duration-200" 
                            data-view="3d" data-index="0" title="Vista 3D Interactiva">
                            <iconify-icon icon="lucide:cube" class="text-3xl text-gray-600 dark-mode:text-gray-300"></iconify-icon>
                        </button>
                        
                        <button class="thumbnail-btn w-full h-20 rounded-lg overflow-hidden border-2 border-transparent transition duration-200" 
                            data-view="image" data-index="1" title="Vista Frontal">
                            <img src="images/froome-negro-1.jpg" alt="Vista Frontal" class="w-full h-full object-cover" id="thumb-img-1">
                        </button>

                        <button class="thumbnail-btn w-full h-20 rounded-lg overflow-hidden border-2 border-transparent transition duration-200" 
                            data-view="image" data-index="2" title="Vista con Laptop">
                            <img src="images/froome-negro-2.jpg" alt="Vista con Laptop" class="w-full h-full object-cover" id="thumb-img-2">
                        </button>

                        <button class="thumbnail-btn w-full h-20 rounded-lg overflow-hidden border-2 border-transparent transition duration-200" 
                            data-view="image" data-index="3" title="Detalle USB">
                            <img src="images/froome-negro-3.jpg" alt="Detalle USB" class="w-full h-full object-cover" id="thumb-img-3">
                        </button>
                    </div>

                    <div class="relative overflow-hidden shadow-2xl dark-mode:shadow-xl flex-grow h-[400px] md:h-[600px]">
                        <div id="product-view-main" class="product-view-main w-full h-full">
                            
                            <model-viewer 
                                id="product-model-froome"
                                src="models/black_backpack.glb" 
                                alt="Mochila De Viaje Froome en 3D"
                                shadow-intensity="1"
                                camera-controls 
                                auto-rotate 
                                ar 
                                ios-src="models/blackpack_backpack.usdz" 
                            >
                                <div slot="poster" class="w-full h-full bg-gray-200 flex items-center justify-center">
                                    <iconify-icon icon="lucide:loader-2" class="animate-spin text-4xl text-gray-600"></iconify-icon>
                                </div>
                            </model-viewer>
                            
                            <img src="images/froome-negro-1.jpg" alt="Vista Frontal" id="main-img-1" class="w-full h-full object-cover hidden">
                            <img src="images/froome-negro-2.jpg" alt="Vista con Laptop" id="main-img-2" class="w-full h-full object-cover hidden">
                            <img src="images/froome-negro-3.jpg" alt="Detalle USB" id="main-img-3" class="w-full h-full object-cover hidden">
                            
                        </div>
                    </div>
                </div>
                
                <div class="product-info pt-8 lg:pt-0 space-y-6">
                    <h2 class="text-3xl md:text-5xl font-extrabold text-gray-900 dark-mode:text-white">Mochila De Viaje Froome</h2>
                    
                    <div class="flex items-center text-yellow-500">
                        <iconify-icon icon="ic:round-star" class="text-2xl"></iconify-icon>
                        <iconify-icon icon="ic:round-star" class="text-2xl"></iconify-icon>
                        <iconify-icon icon="ic:round-star" class="text-2xl"></iconify-icon>
                        <iconify-icon icon="ic:round-star" class="text-2xl"></iconify-icon>
                        <iconify-icon icon="ic:round-star-half" class="text-2xl"></iconify-icon>
                        <span class="ml-2 text-sm text-gray-600 dark-mode:text-gray-400">(4.7 estrellas, 150 opiniones)</span>
                    </div>

                    <div class="text-4xl font-bold text-black dark-mode:text-gray-200 border-b border-gray-200 dark-mode:border-gray-700 pb-4">
                        $1,499 <span class="text-xl font-normal text-gray-500 dark-mode:text-gray-400">MXN</span>
                    </div>
                    
                    <p class="text-gray-700 dark-mode:text-gray-300 leading-relaxed">
                        Nuestra mochila más vendida, diseñada para viajeros urbanos. Cuenta con compartimento acolchado para laptop de 15", puerto de carga USB y material resistente al agua.
                    </p>

                    <div class="options space-y-5 border-y border-gray-200 dark-mode:border-gray-700 py-6">
                        <div>
                            <label class="block text-sm font-medium mb-3 text-gray-700 dark-mode:text-gray-300">Selecciona Color:</label>
                            <div data-model="froome" class="color-options flex space-x-4">
                                <button data-color="negro" class="color-swatch w-10 h-10 rounded-full bg-black border-4 border-black ring-2 ring-black/50 dark-mode:ring-white/50 transition duration-300" title="Negro Intenso"></button>
                                <button data-color="gris" class="color-swatch w-10 h-10 rounded-full bg-gray-500 border-4 border-transparent ring-2 ring-transparent transition duration-300 hover:ring-gray-400" title="Gris Cósmico"></button>
                            </div>
                            <input type="hidden" id="selectedColor" value="negro">
                        </div>

                        <div>
                            <label for="size" class="block text-sm font-medium mb-2 text-gray-700 dark-mode:text-gray-300">Capacidad:</label>
                            <select id="size" class="w-full p-3 border border-gray-300 dark-mode:border-gray-600 rounded-xl bg-gray-50 dark-mode:bg-gray-700 text-gray-900 dark-mode:text-gray-100 focus:ring-2 focus:ring-black focus:border-black transition duration-150">
                                <option value="mediano">28 Litros (Estándar)</option>
                                <option value="pequeño">20 Litros (Compacta)</option>
                                <option value="grande">35 Litros (Expandido)</option>
                            </select>
                        </div>
                    </div>

                    <button class="add-cart-btn w-full py-4 text-xl bg-black text-white font-extrabold rounded-xl shadow-xl hover:shadow-2xl transition duration-300 active:scale-98 tracking-wider">
                        AÑADIR AL CARRITO
                    </button>
                    
                    <div class="flex justify-around text-sm text-gray-600 dark-mode:text-gray-400 pt-2">
                        <div class="flex items-center">
                            <iconify-icon icon="lucide:check-circle" class="text-green-500 mr-1"></iconify-icon> Envío Rápido
                        </div>
                        <div class="flex items-center">
                            <iconify-icon icon="lucide:shield" class="text-blue-500 mr-1"></iconify-icon> 5 Años de Garantía
                        </div>
                    </div>
                </div>
            </div>
        </div>

        ---

        <div class="mt-20">
            <h2 class="text-3xl font-extrabold text-gray-900 dark-mode:text-white mb-8">Especificaciones Técnicas</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <div class="bg-white dark-mode:bg-gray-800 p-6 rounded-xl shadow-md dark-mode:shadow-none border border-gray-100 dark-mode:border-gray-700">
                    <iconify-icon icon="lucide:hard-hat" class="text-3xl text-black dark-mode:text-white mb-3"></iconify-icon>
                    <h3 class="font-bold text-lg text-gray-900 dark-mode:text-white mb-2">Material</h3>
                    <p class="text-gray-600 dark-mode:text-gray-400">Poliéster 600D de alta densidad con revestimiento anti-rasgado. Cierres YKK impermeables.</p>
                </div>
                <div class="bg-white dark-mode:bg-gray-800 p-6 rounded-xl shadow-md dark-mode:shadow-none border border-gray-100 dark-mode:border-gray-700">
                    <iconify-icon icon="lucide:maximize" class="text-3xl text-black dark-mode:text-white mb-3"></iconify-icon>
                    <h3 class="font-bold text-lg text-gray-900 dark-mode:text-white mb-2">Dimensiones</h3>
                    <p class="text-gray-600 dark-mode:text-gray-400">48 cm (alto) x 30 cm (ancho) x 18 cm (profundidad). Apta para cabina de avión.</p>
                </div>
                <div class="bg-white dark-mode:bg-gray-800 p-6 rounded-xl shadow-md dark-mode:shadow-none border border-gray-100 dark-mode:border-gray-700">
                    <iconify-icon icon="lucide:laptop-2" class="text-3xl text-black dark-mode:text-white mb-3"></iconify-icon>
                    <h3 class="font-bold text-lg text-gray-900 dark-mode:text-white mb-2">Conectividad</h3>
                    <p class="text-gray-600 dark-mode:text-gray-400">Puerto USB-A externo para cargar dispositivos (batería externa no incluida).</p>
                </div>
            </div>
        </div>

    </main>
    
    ---

    <footer class="bg-gray-900 dark-mode:bg-black text-white py-8 mt-12 transition duration-500">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <p class="text-sm text-gray-400">&copy; 2025 ARTEVO. Todos los derechos reservados.</p>
        </div>
    </footer>

    <a href="https://wa.me/XXXXXXXXXX" target="_blank" id="wa-floating" aria-label="Chatea con nosotros por WhatsApp"
        class="fixed left-4 bottom-4 w-14 h-14 flex items-center justify-center bg-gradient-to-br from-green-500 to-teal-600 text-white rounded-xl shadow-2xl transition duration-200 hover:scale-[1.05] z-50">
        <svg viewBox="0 0 24 24" height="26px" width="26px" preserveAspectRatio="xMidYMid meet" version="1.1" x="0px" y="0px" enable-background="new 0 0 24 24" xml:space="preserve"><path d="M12 2C6.5 2 2 6.5 2 12c0 1.5 0.4 2.9 1 4.2L2.1 22l6.2-1.7c1.2 0.4 2.5 0.7 3.7 0.7 5.5 0 10-4.5 10-10S17.5 2 12 2zm3.3 14.8c-.3.8-1.5 1.4-2.2 1.5-.7.1-1.3.1-2.1-.2-2.1-.9-3.5-3.3-3.6-3.3-.3-.4-.7-.9-.7-1.3-.2-.4-.2-.8 0-1.1.2-.4.7-.6 1.1-.8.4-.2.9-.2 1.3-.2.3 0 .6 0 .9.1.4.1.7.2.9.4.2.3.4.7.6 1.1.2.4.3.7.1 1.1-.2.4-.4.7-.7 1-.3.3-.6.6-.9.8-.3.2-.5.3-.8.4-.4.1-.7 0-1-.1-.3-.1-.5-.2-.7-.4-.3-.3-.5-.7-.7-1.1l-.1-.2c-.3-.7-.6-1.4-.6-2.2.3-.7.7-1.4 1-2.1.3-.7.6-1.3.8-1.8.2-.5.5-1 .7-1.4.3-.6.6-1.1 1-1.5.4-.5.8-.8 1.3-1.1.5-.3 1-.5 1.5-.6.5-.1 1.1-.1 1.6 0 .5 0 1 .1 1.4.3.4.2.8.5 1.1.8.3.3.6.7.8 1.1.2.5.3 1 .3 1.5 0 .5-.1 1-.3 1.5-.2.5-.5 1-.8 1.4-.3.4-.6.8-1 1.1-.4.3-.8.6-1.2.8-.4.2-.8.3-1.2.3-.5 0-.9-.1-1.3-.3-.4-.2-.7-.4-1-.7zm.9-8.4c-.1 0-.2 0-.3.1-.1 0-.2.1-.3.2-.1.1-.1.2-.2.3-.1.1-.1.2-.1.3s0 .2.1.3c.1.1.2.2.3.3.1.1.2.1.3.1.1 0 .2 0 .3-.1.1-.1.2-.2.3-.3.1-.1.1-.2.1-.3s0-.2-.1-.3c-.1-.1-.2-.2-.3-.2-.1-.1-.2-.1-.3-.1z"/></svg>
    </a>


    <script>
        // --- DATA DE MODELOS 3D Y RUTAS DE IMAGEN POR COLOR ---
        const productData = {
            froome: {
                // Rutas de modelos 3D
                models: {
                    negro: 'models/black_backpack.glb', 
                    gris: 'models/backpack_gray.glb', 
                },
                // Rutas de imágenes estáticas por color
                images: {
                    negro: [
                        'images/froome-negro-1.jpg', 
                        'images/froome-negro-2.jpg', 
                        'images/froome-negro-3.jpg'
                    ],
                    gris: [
                        'images/froome-gris-1.jpg', 
                        'images/froome-gris-2.jpg', 
                        'images/froome-gris-3.jpg'
                    ]
                }
            },
        };

        // --- ELEMENTOS DOM ---
        const modelViewer = document.getElementById('product-model-froome');
        const colorSwatches = document.querySelectorAll('.color-swatch');
        const thumbnailButtons = document.querySelectorAll('.thumbnail-btn');
        const mainImageElements = {
            1: document.getElementById('main-img-1'),
            2: document.getElementById('main-img-2'),
            3: document.getElementById('main-img-3')
        };
        const thumbImageElements = {
            1: document.getElementById('thumb-img-1'),
            2: document.getElementById('thumb-img-2'),
            3: document.getElementById('thumb-img-3')
        };
        let currentColor = 'negro'; // Estado inicial
        let currentView = '3d'; // Estado inicial

        // --- FUNCIÓN PRINCIPAL DE VISUALIZACIÓN ---
        function showProductView(viewType, index = 0) {
            currentView = viewType;
            const allViews = [modelViewer, mainImageElements[1], mainImageElements[2], mainImageElements[3]].filter(el => el);

            // 1. Ocultar todas las vistas
            allViews.forEach(view => view.style.display = 'none');
            
            // 2. Activar la vista seleccionada
            if (viewType === '3d') {
                modelViewer.style.display = 'block';
                // Asegurar que el modelo tenga la fuente del color actual
                modelViewer.setAttribute('src', productData.froome.models[currentColor]); 
            } else if (index > 0) {
                mainImageElements[index].style.display = 'block';
            }

            // 3. Resaltar la miniatura activa
            thumbnailButtons.forEach(btn => btn.classList.remove('active'));
            document.querySelector(`.thumbnail-btn[data-index="${index}"]`).classList.add('active');
        }


        // --- FUNCIÓN DE CAMBIO DE COLOR (3D + Imágenes Estáticas) ---
        function changeColor(event) {
            event.preventDefault(); 
            
            const newColor = event.currentTarget.getAttribute('data-color');
            currentColor = newColor; // Actualizar estado

            // 1. Resaltar el nuevo color
            const colorContainer = event.currentTarget.closest('.color-options');
            colorContainer.querySelectorAll('.color-swatch').forEach(swatch => {
                swatch.classList.remove('border-black', 'ring-2', 'ring-black/50', 'dark-mode:ring-white/50');
                swatch.classList.add('border-transparent', 'ring-2', 'ring-transparent', 'hover:ring-gray-400');
                
                if (swatch.getAttribute('data-color') === newColor) {
                    swatch.classList.add('border-black', 'ring-2', 'ring-black/50', 'dark-mode:ring-white/50');
                    swatch.classList.remove('border-transparent', 'ring-transparent', 'hover:ring-gray-400');
                }
            });

            // 2. Actualizar RUTAS de las imágenes
            const colorImages = productData.froome.images[newColor];
            for (let i = 1; i <= colorImages.length; i++) {
                const src = colorImages[i - 1];
                mainImageElements[i].setAttribute('src', src);
                thumbImageElements[i].setAttribute('src', src);
            }
            
            // 3. Actualizar la vista principal (3D o Imagen)
            if (currentView === '3d') {
                showProductView('3d', 0);
            } else {
                // Si estaba en una imagen estática, recargar esa misma imagen con el nuevo color
                const activeIndex = document.querySelector('.thumbnail-btn.active').getAttribute('data-index');
                showProductView('image', parseInt(activeIndex));
            }
        }


        // --- FUNCIONES DE MODO OSCURO/CLARO (Mantenidas) ---

        function applyMode(mode) {
            const body = document.body;
            const icon = document.getElementById('mode-icon');
            
            if (mode === 'dark') {
                body.classList.add('dark-mode');
                if (icon) icon.setAttribute('icon', 'line-md:moon-to-sun-transition');
                localStorage.setItem('colorMode', 'dark');
            } else {
                body.classList.remove('dark-mode');
                if (icon) icon.setAttribute('icon', 'line-md:sun-to-moon-transition');
                localStorage.setItem('colorMode', 'light');
            }
        }

        function toggleMode() {
            const currentMode = document.body.classList.contains('dark-mode') ? 'light' : 'dark';
            applyMode(currentMode);
        }
        
        // --- INICIALIZACIÓN ---

        document.addEventListener('DOMContentLoaded', () => {
            // 1. Inicializar Modo Oscuro
            const storedMode = localStorage.getItem('colorMode');
            const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
            applyMode(storedMode || (prefersDark ? 'dark' : 'light'));

            // 2. Inicializar Event Listeners para Color
            colorSwatches.forEach(swatch => {
                swatch.addEventListener('click', changeColor);
            });

            // 3. Inicializar Event Listeners para Miniaturas (Carrusel)
            thumbnailButtons.forEach(btn => {
                btn.addEventListener('click', () => {
                    const viewType = btn.getAttribute('data-view');
                    const index = parseInt(btn.getAttribute('data-index'));
                    showProductView(viewType, index);
                });
            });

            // 4. Simular la selección de color por defecto (Negro)
            const defaultSwatch = document.querySelector('.color-swatch[data-color="negro"]');
            if (defaultSwatch) {
                const initialEvent = { currentTarget: defaultSwatch, preventDefault: () => {} };
                changeColor(initialEvent);
            }
            
            // 5. Mostrar la vista 3D por defecto
            showProductView('3d', 0);
        });
    </script>

</body>
</html>
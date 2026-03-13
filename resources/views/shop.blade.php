<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda Oficial | ARTEVO - Diseño & Evolución</title>
    
    <!-- Carga de Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Fuente Inter y transición global -->
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap');
        
        /* Configuración base para el modo oscuro/claro y la fuente */
        body {
            font-family: 'Inter', sans-serif;
            /* La transición de 0.5s hace que el cambio de modo sea muy elegante */
            transition: background-color 0.5s ease, color 0.5s ease;
            background-color: #f8fafc; /* Color de fondo claro (slate-50) */
            color: #1e293b; /* Color de texto oscuro (slate-800) */
        }
        
        /* Clase para el modo oscuro */
        .dark-mode {
            background-color: #0f172a; /* Color de fondo oscuro (slate-900) */
            color: #e2e8f0; /* Color de texto claro (slate-200) */
        }

        /* Configuración para que todos los elementos hereden el color de texto en modo oscuro */
        .dark-mode * {
            color: inherit;
        }
        
        /* Ajuste manual para el color del logo en modo oscuro */
        .dark-mode .logo-text {
            color: #ffffff !important;
        }

        /* Scroll Reveal Animation */
        .scroll-reveal {
            opacity: 0;
            transform: translateY(50px);
            transition: opacity 1s cubic-bezier(0.25, 0.46, 0.45, 0.94), transform 1s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        .scroll-reveal.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* Estilos para el botón de filtro móvil */
        #filter-panel {
            transition: transform 0.4s ease-in-out;
            transform: translateX(-100%); /* Inicialmente oculto a la izquierda */
        }
        #filter-panel.open {
            transform: translateX(0);
        }

        /* Animación para botones y filtros (bounce) */
        .filter-btn:active {
            animation: bounce-sm 0.3s ease-in-out;
        }
        @keyframes bounce-sm {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(0.95); }
        }

    </style>
    <!-- Carga de Iconify para los iconos -->
    <script src="https://code.iconify.design/iconify-icon/1.0.8/iconify-icon.min.js"></script>
</head>

<body class="transition duration-500">

<!-- HEADER / NAVBAR (Sleek and Sticky) -->
<header class="sticky top-0 z-40 bg-white/95 dark-mode:bg-slate-900/95 backdrop-blur-md shadow-lg transition duration-500 border-b border-gray-100 dark-mode:border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <a href="#" class="logo-text text-2xl font-extrabold text-gray-900 dark-mode:text-white transition duration-500 hover:scale-105">ARTEVO</a>
            
            <!-- Menú y Utilidades -->
            <div class="flex items-center space-x-4">
                <nav class="hidden lg:flex lg:space-x-8">
                    <a href="{{ url('/') }}" class="text-gray-600 dark-mode:text-gray-400 hover:text-black dark-mode:hover:text-white px-3 py-2 text-sm font-medium transition duration-300">Inicio</a>
                    <a href="{{route('shop')}}" class="text-black dark-mode:text-white px-3 py-2 text-sm font-bold border-b-2 border-black dark:border-white transition duration-300">Tienda</a>
                    <a href="#" class="text-gray-600 dark-mode:text-gray-400 hover:text-black dark-mode:hover:text-white px-3 py-2 text-sm font-medium transition duration-300">Blog</a>
                </nav>
                
                <!-- Botón Modo Oscuro/Claro -->
                <button id="mode-toggle" onclick="toggleMode()" class="flex items-center text-gray-600 dark-mode:text-gray-400 hover:text-black dark-mode:hover:text-white transition duration-500 transform hover:scale-110" aria-label="Cambiar Modo">
                    <iconify-icon id="mode-icon" icon="line-md:sun-to-moon-transition" class="text-2xl"></iconify-icon>
                    <span class="hidden lg:inline text-sm font-medium ml-2">Modo Oscuro</span>
                </button>
                
                <!-- Icono Carrito -->
                <a href="#" class="text-gray-600 dark-mode:text-gray-400 hover:text-black dark-mode:hover:text-white transition duration-300 transform hover:scale-110" aria-label="Carrito de compras">
                    <iconify-icon icon="lucide:shopping-cart" class="text-2xl"></iconify-icon>
                </a>
            </div>
        </div>
    </div>
</header>

<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14"> <!-- Incrementado el padding vertical (py-14) -->

    <!-- HERO DE LA TIENDA -->
    <section class="text-center py-10 md:py-20 scroll-reveal"> <!-- Incrementado el padding vertical (py-20) -->
        <h1 class="text-5xl md:text-7xl font-extrabold mb-4 text-gray-900 dark-mode:text-white transition duration-500 tracking-tight">
            Explora la Colección
        </h1>
        <p class="text-xl md:text-2xl text-gray-500 dark-mode:text-gray-400 max-w-4xl mx-auto mt-4">
            Productos diseñados con propósito, donde la forma y la función se encuentran en perfecta armonía.
        </p>
    </section>

    <!-- CONTENEDOR PRINCIPAL: FILTROS + PRODUCTOS -->
    <div class="lg:flex lg:space-x-12 mt-10"> <!-- Incrementado el espacio lateral (space-x-12) y el margen superior -->

        <!-- Sidebar de Filtros (Oculto en móvil, visible en LG+) -->
        <aside class="hidden lg:block lg:w-1/4 scroll-reveal" style="transition-delay: 0.2s;">
            <div class="sticky top-20 p-8 rounded-2xl bg-white dark-mode:bg-gray-800 shadow-xl transition duration-500 border border-gray-100 dark-mode:border-gray-700"> <!-- Incrementado el padding interno (p-8) -->
                <h3 class="text-2xl font-bold mb-8 text-gray-900 dark-mode:text-white">Filtrar</h3> <!-- Título más grande -->
                
                <!-- Categorías -->
                <div class="mb-8"> <!-- Más espacio inferior -->
                    <label class="block text-base font-semibold mb-4 text-gray-700 dark-mode:text-gray-300">Categoría</label>
                    <div class="space-y-3"> <!-- Más espacio entre botones -->
                        <button class="filter-btn w-full text-left px-4 py-2 rounded-xl bg-gray-100 dark-mode:bg-gray-700 hover:bg-gray-200 dark-mode:hover:bg-gray-600 transition duration-300 transform hover:scale-[1.02] active:scale-95">Mochilas</button>
                        <button class="filter-btn w-full text-left px-4 py-2 rounded-xl hover:bg-gray-100 dark-mode:hover:bg-gray-700 transition duration-300 active:scale-95">Accesorios</button>
                        <button class="filter-btn w-full text-left px-4 py-2 rounded-xl hover:bg-gray-100 dark-mode:hover:bg-gray-700 transition duration-300 active:scale-95">Ropa</button>
                    </div>
                </div>

                <!-- Rango de Precio (Simulado) -->
                <div class="mb-8"> <!-- Más espacio inferior -->
                    <label class="block text-base font-semibold mb-4 text-gray-700 dark-mode:text-gray-300">Precio</label>
                    <input type="range" class="w-full h-1 bg-gray-300 dark-mode:bg-gray-600 rounded-lg appearance-none cursor-pointer range-sm" value="50" min="0" max="100">
                    <div class="flex justify-between text-sm mt-3 text-gray-500 dark-mode:text-gray-400">
                        <span>$0</span>
                        <span>$500+</span>
                    </div>
                </div>

                <!-- Tallas (Selección animada) -->
                <div>
                    <label class="block text-base font-semibold mb-4 text-gray-700 dark-mode:text-gray-300">Talla</label>
                    <div class="flex flex-wrap gap-3"> <!-- Incrementado el gap (gap-3) -->
                        <button class="filter-btn text-sm px-4 py-2 border-2 border-gray-300 dark-mode:border-gray-600 rounded-full hover:bg-black hover:text-white dark-mode:hover:bg-white dark-mode:hover:text-black transition duration-300 active:scale-95">S</button>
                        <button class="filter-btn text-sm px-4 py-2 border-2 border-gray-300 dark-mode:border-gray-600 rounded-full bg-black text-white dark-mode:bg-white dark-mode:text-black transition duration-300 active:scale-95">M</button>
                        <button class="filter-btn text-sm px-4 py-2 border-2 border-gray-300 dark-mode:border-gray-600 rounded-full hover:bg-black hover:text-white dark-mode:hover:bg-white dark-mode:hover:text-black transition duration-300 active:scale-95">L</button>
                        <button class="filter-btn text-sm px-4 py-2 border-2 border-gray-300 dark-mode:border-gray-600 rounded-full hover:bg-black hover:text-white dark-mode:hover:bg-white dark-mode:hover:text-black transition duration-300 active:scale-95">XL</button>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Contenedor de Productos -->
        <div class="w-full lg:w-3/4">
            
            <!-- Barra de Ordenamiento y Botón de Filtro Móvil -->
            <div class="flex justify-between items-center mb-10 scroll-reveal" style="transition-delay: 0.3s;"> <!-- Más espacio inferior (mb-10) -->
                <p class="text-base text-gray-500 dark-mode:text-gray-400">Mostrando 8 de 32 resultados</p>
                
                <div class="flex items-center space-x-4">
                    <!-- Botón de filtro móvil -->
                    <button onclick="toggleFilterPanel()" class="lg:hidden p-3 rounded-full bg-black text-white dark-mode:bg-white dark-mode:text-black hover:scale-105 transition duration-300 active:scale-95 shadow-lg" aria-label="Abrir filtros">
                        <iconify-icon icon="lucide:sliders" class="text-xl"></iconify-icon>
                    </button>
                    
                    <!-- Dropdown de Ordenamiento -->
                    <div class="relative">
                        <select class="appearance-none p-3 border border-gray-300 dark-mode:border-gray-600 rounded-xl text-base bg-white dark-mode:bg-gray-800 hover:ring-2 hover:ring-black dark-mode:hover:ring-white transition duration-300 cursor-pointer">
                            <option>Recomendados</option>
                            <option>Más nuevos</option>
                            <option>Precio: Menor a Mayor</option>
                            <option>Precio: Mayor a Menor</option>
                        </select>
                        <iconify-icon icon="lucide:chevron-down" class="absolute right-3 top-1/2 transform -translate-y-1/2 pointer-events-none text-gray-500 dark-mode:text-gray-400"></iconify-icon>
                    </div>
                </div>
            </div>

            <!-- GRID DE PRODUCTOS (4 Columnas en Desktop) -->
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-8"> <!-- Incrementado el gap (gap-8) -->

                <!-- Producto 1: Mochila Minimalista -->
                <div class="product-card bg-white dark-mode:bg-gray-800 rounded-2xl overflow-hidden shadow-2xl hover:shadow-4xl transition duration-500 transform hover:-translate-y-2 scroll-reveal" style="transition-delay: 0.4s;">
                    <a href="#">
                        <div class="relative overflow-hidden">
                            <img src="{{ asset('images/termos/mochi3.png') }}"-alt="img" class="w-full h-auto object-cover transition duration-500 hover:scale-105">
                            <!-- Badge de novedad/descuento -->
                            <span class="absolute top-4 left-4 bg-teal-500 text-white text-sm font-bold px-4 py-1 rounded-full shadow-lg">NUEVO</span>
                        </div>
                    </a>
                    <div class="p-6 text-center"> <!-- Incrementado el padding (p-6) -->
                        <a href="#" class="text-xl font-bold text-gray-900 dark-mode:text-white hover:text-teal-500 transition duration-300">Mochila V1 Pro</a>
                        <p class="text-sm text-gray-500 dark-mode:text-gray-400 mt-2">Accesorios</p>
                        <p class="text-2xl font-extrabold text-black dark-mode:text-white mt-3">$99.99</p> <!-- Precio más grande -->
                        <button class="w-full mt-5 py-3 bg-black text-white rounded-xl font-bold hover:bg-gray-700 transition duration-300 transform hover:scale-[1.02] active:scale-95 filter-btn shadow-md">
                            Añadir al Carrito
                        </button>
                    </div>
                </div>

                <!-- Producto 2: Billetera de Cuero -->
                <div class="product-card bg-white dark-mode:bg-gray-800 rounded-2xl overflow-hidden shadow-2xl hover:shadow-4xl transition duration-500 transform hover:-translate-y-2 scroll-reveal" style="transition-delay: 0.5s;">
                    <a href="#">
                        <div class="relative overflow-hidden">
                            <img src="https://placehold.co/600x600/374151/f8fafc?text=Billetera+Minimalista" alt="Billetera Minimalista ARTEVO" class="w-full h-auto object-cover transition duration-500 hover:scale-105">
                        </div>
                    </a>
                    <div class="p-6 text-center"> <!-- Incrementado el padding (p-6) -->
                        <a href="#" class="text-xl font-bold text-gray-900 dark-mode:text-white hover:text-teal-500 transition duration-300">Billetera Slim</a>
                        <p class="text-sm text-gray-500 dark-mode:text-gray-400 mt-2">Accesorios</p>
                        <p class="text-2xl font-extrabold text-black dark-mode:text-white mt-3">$29.99</p>
                        <button class="w-full mt-5 py-3 bg-black text-white rounded-xl font-bold hover:bg-gray-700 transition duration-300 transform hover:scale-[1.02] active:scale-95 filter-btn shadow-md">
                            Añadir al Carrito
                        </button>
                    </div>
                </div>
                
                <!-- Producto 3: Camiseta Gráfica -->
                <div class="product-card bg-white dark-mode:bg-gray-800 rounded-2xl overflow-hidden shadow-2xl hover:shadow-4xl transition duration-500 transform hover:-translate-y-2 scroll-reveal" style="transition-delay: 0.6s;">
                    <a href="#">
                        <div class="relative overflow-hidden">
                            <img src="https://placehold.co/600x600/94a3b8/f8fafc?text=Camiseta+Elegante" alt="Camiseta Gráfica ARTEVO" class="w-full h-auto object-cover transition duration-500 hover:scale-105">
                            <span class="absolute top-4 right-4 bg-red-600 text-white text-sm font-bold px-4 py-1 rounded-full shadow-lg">-20%</span>
                        </div>
                    </a>
                    <div class="p-6 text-center"> <!-- Incrementado el padding (p-6) -->
                        <a href="#" class="text-xl font-bold text-gray-900 dark-mode:text-white hover:text-teal-500 transition duration-300">Camiseta "Evolution"</a>
                        <p class="text-sm text-gray-500 dark-mode:text-gray-400 mt-2">Ropa</p>
                        <p class="text-2xl font-extrabold text-black dark-mode:text-white mt-3">
                            <span class="text-gray-400 line-through text-lg mr-2">$49.99</span>
                            $39.99
                        </p>
                        <button class="w-full mt-5 py-3 bg-black text-white rounded-xl font-bold hover:bg-gray-700 transition duration-300 transform hover:scale-[1.02] active:scale-95 filter-btn shadow-md">
                            Añadir al Carrito
                        </button>
                    </div>
                </div>

                <!-- Producto 4: Taza de Cerámica -->
                <div class="product-card bg-white dark-mode:bg-gray-800 rounded-2xl overflow-hidden shadow-2xl hover:shadow-4xl transition duration-500 transform hover:-translate-y-2 scroll-reveal" style="transition-delay: 0.7s;">
                    <a href="#">
                        <div class="relative overflow-hidden">
                            <img src="https://placehold.co/600x600/94a3b8/1e293b?text=Taza+Minimalista" alt="Taza de Cerámica ARTEVO" class="w-full h-auto object-cover transition duration-500 hover:scale-105">
                        </div>
                    </a>
                    <div class="p-6 text-center"> <!-- Incrementado el padding (p-6) -->
                        <a href="#" class="text-xl font-bold text-gray-900 dark-mode:text-white hover:text-teal-500 transition duration-300">Taza Logo Negro</a>
                        <p class="text-sm text-gray-500 dark-mode:text-gray-400 mt-2">Hogar</p>
                        <p class="text-2xl font-extrabold text-black dark-mode:text-white mt-3">$14.99</p>
                        <button class="w-full mt-5 py-3 bg-black text-white rounded-xl font-bold hover:bg-gray-700 transition duration-300 transform hover:scale-[1.02] active:scale-95 filter-btn shadow-md">
                            Añadir al Carrito
                        </button>
                    </div>
                </div>

                 <!-- Producto 5: Reloj de Pared -->
                 <div class="product-card bg-white dark-mode:bg-gray-800 rounded-2xl overflow-hidden shadow-2xl hover:shadow-4xl transition duration-500 transform hover:-translate-y-2 scroll-reveal" style="transition-delay: 0.8s;">
                    <a href="#">
                        <div class="relative overflow-hidden">
                            <img src="https://placehold.co/600x600/1e293b/f8fafc?text=Reloj+ARTEVO" alt="Reloj de Pared ARTEVO" class="w-full h-auto object-cover transition duration-500 hover:scale-105">
                        </div>
                    </a>
                    <div class="p-6 text-center">
                        <a href="#" class="text-xl font-bold text-gray-900 dark-mode:text-white hover:text-teal-500 transition duration-300">Reloj de Pared Cero</a>
                        <p class="text-sm text-gray-500 dark-mode:text-gray-400 mt-2">Hogar</p>
                        <p class="text-2xl font-extrabold text-black dark-mode:text-white mt-3">$59.99</p>
                        <button class="w-full mt-5 py-3 bg-black text-white rounded-xl font-bold hover:bg-gray-700 transition duration-300 transform hover:scale-[1.02] active:scale-95 filter-btn shadow-md">
                            Añadir al Carrito
                        </button>
                    </div>
                </div>

                <!-- Producto 6: Libreta Ejecutiva -->
                <div class="product-card bg-white dark-mode:bg-gray-800 rounded-2xl overflow-hidden shadow-2xl hover:shadow-4xl transition duration-500 transform hover:-translate-y-2 scroll-reveal" style="transition-delay: 0.9s;">
                    <a href="#">
                        <div class="relative overflow-hidden">
                            <img src="https://placehold.co/600x600/374151/f8fafc?text=Libreta+Ejecutiva" alt="Libreta Ejecutiva ARTEVO" class="w-full h-auto object-cover transition duration-500 hover:scale-105">
                        </div>
                    </a>
                    <div class="p-6 text-center">
                        <a href="#" class="text-xl font-bold text-gray-900 dark-mode:text-white hover:text-teal-500 transition duration-300">Libreta Zero</a>
                        <p class="text-sm text-gray-500 dark-mode:text-gray-400 mt-2">Papelería</p>
                        <p class="text-2xl font-extrabold text-black dark-mode:text-white mt-3">$19.99</p>
                        <button class="w-full mt-5 py-3 bg-black text-white rounded-xl font-bold hover:bg-gray-700 transition duration-300 transform hover:scale-[1.02] active:scale-95 filter-btn shadow-md">
                            Añadir al Carrito
                        </button>
                    </div>
                </div>

                <!-- Producto 7: Hoodie Arte -->
                <div class="product-card bg-white dark-mode:bg-gray-800 rounded-2xl overflow-hidden shadow-2xl hover:shadow-4xl transition duration-500 transform hover:-translate-y-2 scroll-reveal" style="transition-delay: 1.0s;">
                    <a href="#">
                        <div class="relative overflow-hidden">
                            <img src="https://placehold.co/600x600/94a3b8/f8fafc?text=Sudadera+Minimalista" alt="Hoodie Arte ARTEVO" class="w-full h-auto object-cover transition duration-500 hover:scale-105">
                            <span class="absolute top-4 left-4 bg-teal-500 text-white text-sm font-bold px-4 py-1 rounded-full shadow-lg">CALIENTE</span>
                        </div>
                    </a>
                    <div class="p-6 text-center">
                        <a href="#" class="text-xl font-bold text-gray-900 dark-mode:text-white hover:text-teal-500 transition duration-300">Sudadera Minimal</a>
                        <p class="text-sm text-gray-500 dark-mode:text-gray-400 mt-2">Ropa</p>
                        <p class="text-2xl font-extrabold text-black dark-mode:text-white mt-3">$79.99</p>
                        <button class="w-full mt-5 py-3 bg-black text-white rounded-xl font-bold hover:bg-gray-700 transition duration-300 transform hover:scale-[1.02] active:scale-95 filter-btn shadow-md">
                            Añadir al Carrito
                        </button>
                    </div>
                </div>

                <!-- Producto 8: Llavero de Diseño -->
                <div class="product-card bg-white dark-mode:bg-gray-800 rounded-2xl overflow-hidden shadow-2xl hover:shadow-4xl transition duration-500 transform hover:-translate-y-2 scroll-reveal" style="transition-delay: 1.1s;">
                    <a href="#">
                        <div class="relative overflow-hidden">
                            <img src="https://placehold.co/600x600/94a3b8/1e293b?text=Llavero+Diseño" alt="Llavero de Diseño ARTEVO" class="w-full h-auto object-cover transition duration-500 hover:scale-105">
                        </div>
                    </a>
                    <div class="p-6 text-center">
                        <a href="#" class="text-xl font-bold text-gray-900 dark-mode:text-white hover:text-teal-500 transition duration-300">Llavero Element</a>
                        <p class="text-sm text-gray-500 dark-mode:text-gray-400 mt-2">Accesorios</p>
                        <p class="text-2xl font-extrabold text-black dark-mode:text-white mt-3">$9.99</p>
                        <button class="w-full mt-5 py-3 bg-black text-white rounded-xl font-bold hover:bg-gray-700 transition duration-300 transform hover:scale-[1.02] active:scale-95 filter-btn shadow-md">
                            Añadir al Carrito
                        </button>
                    </div>
                </div>
                
            </div>
            
            <!-- PAGINACIÓN -->
            <div class="flex justify-center mt-16 scroll-reveal" style="transition-delay: 1.2s;"> <!-- Más margen superior (mt-16) -->
                <nav class="flex space-x-3 rounded-xl p-3 bg-white dark-mode:bg-gray-800 shadow-xl">
                    <a href="#" class="p-3 px-5 rounded-xl bg-black text-white font-bold transition duration-300 hover:scale-105 shadow-lg">1</a>
                    <a href="#" class="p-3 px-5 rounded-xl text-gray-600 dark-mode:text-gray-300 hover:bg-gray-100 dark-mode:hover:bg-gray-700 transition duration-300 hover:scale-105">2</a>
                    <a href="#" class="p-3 px-5 rounded-xl text-gray-600 dark-mode:text-gray-300 hover:bg-gray-100 dark-mode:hover:bg-gray-700 transition duration-300 hover:scale-105">3</a>
                    <span class="p-3 text-gray-400 dark-mode:text-gray-500">...</span>
                    <a href="#" class="p-3 px-5 rounded-xl text-gray-600 dark-mode:text-gray-300 hover:bg-gray-100 dark-mode:hover:bg-gray-700 transition duration-300 hover:scale-105">8</a>
                </nav>
            </div>

        </div>
    </div>
</main>

<!-- Panel de Filtro Móvil (Aparece desde la izquierda) -->
<div id="filter-panel" class="fixed top-0 left-0 h-full w-3/4 bg-white dark-mode:bg-gray-900 z-50 shadow-2xl p-8 lg:hidden">
    <div class="flex justify-between items-center mb-6">
        <h3 class="text-2xl font-bold">Filtros</h3>
        <button onclick="toggleFilterPanel()" class="p-2 rounded-full hover:bg-gray-100 dark-mode:hover:bg-gray-700 transition duration-300" aria-label="Cerrar filtros">
            <iconify-icon icon="lucide:x" class="text-2xl"></iconify-icon>
        </button>
    </div>
    <!-- Contenido de los filtros (Mismo que el sidebar) -->
    <div class="space-y-6">
        <!-- Categorías -->
        <div class="mb-8">
            <label class="block text-base font-semibold mb-4 text-gray-700 dark-mode:text-gray-300">Categoría</label>
            <div class="space-y-3">
                <button class="filter-btn w-full text-left px-4 py-2 rounded-xl bg-gray-100 dark-mode:bg-gray-700 hover:bg-gray-200 dark-mode:hover:bg-gray-600 transition duration-300 active:scale-95">Mochilas</button>
                <button class="filter-btn w-full text-left px-4 py-2 rounded-xl hover:bg-gray-100 dark-mode:hover:bg-gray-700 transition duration-300 active:scale-95">Accesorios</button>
                <button class="filter-btn w-full text-left px-4 py-2 rounded-xl hover:bg-gray-100 dark-mode:hover:bg-gray-700 transition duration-300 active:scale-95">Ropa</button>
            </div>
        </div>

        <!-- Rango de Precio (Simulado) -->
        <div class="mb-8">
            <label class="block text-base font-semibold mb-4 text-gray-700 dark-mode:text-gray-300">Precio</label>
            <input type="range" class="w-full h-1 bg-gray-300 dark-mode:bg-gray-600 rounded-lg appearance-none cursor-pointer range-sm" value="50" min="0" max="100">
            <div class="flex justify-between text-sm mt-3 text-gray-500 dark-mode:text-gray-400">
                <span>$0</span>
                <span>$500+</span>
            </div>
        </div>
        
        <!-- Tallas (Selección animada) -->
        <div>
            <label class="block text-base font-semibold mb-4 text-gray-700 dark-mode:text-gray-300">Talla</label>
            <div class="flex flex-wrap gap-3">
                <button class="filter-btn text-sm px-4 py-2 border-2 border-gray-300 dark-mode:border-gray-600 rounded-full hover:bg-black hover:text-white dark-mode:hover:bg-white dark-mode:hover:text-black transition duration-300 active:scale-95">S</button>
                <button class="filter-btn text-sm px-4 py-2 border-2 border-gray-300 dark-mode:border-gray-600 rounded-full bg-black text-white dark-mode:bg-white dark-mode:text-black transition duration-300 active:scale-95">M</button>
                <button class="filter-btn text-sm px-4 py-2 border-2 border-gray-300 dark-mode:border-gray-600 rounded-full hover:bg-black hover:text-white dark-mode:hover:bg-white dark-mode:hover:text-black transition duration-300 active:scale-95">L</button>
                <button class="filter-btn text-sm px-4 py-2 border-2 border-gray-300 dark-mode:border-gray-600 rounded-full hover:bg-black hover:text-white dark-mode:hover:bg-white dark-mode:hover:text-black transition duration-300 active:scale-95">XL</button>
            </div>
        </div>
    </div>
</div>
<!-- Overlay para el panel móvil -->
<div id="filter-overlay" class="fixed inset-0 bg-black/50 z-40 hidden lg:hidden" onclick="toggleFilterPanel()"></div>


<!-- FOOTER -->
<footer class="bg-gray-900 dark-mode:bg-black text-white py-10 mt-20 transition duration-500">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <p class="text-base text-gray-400">&copy; 2025 ARTEVO. Todos los derechos reservados.</p>
    </div>
</footer>

<!-- WHATSAPP FLOATING BUTTON (Mantenido) -->
<a href="https://wa.me/XXXXXXXXXX" target="_blank" id="wa-floating" aria-label="Chatea con nosotros por WhatsApp"
    class="fixed left-4 bottom-4 w-14 h-14 flex items-center justify-center bg-gradient-to-br from-green-500 to-teal-600 text-white rounded-xl shadow-2xl transition duration-200 hover:scale-[1.05] z-50">
    <svg viewBox="0 0 24 24" height="26px" width="26px" preserveAspectRatio="xMidYMid meet" version="1.1" x="0px" y="0px" enable-background="new 0 0 24 24" xml:space="preserve" fill="white"><path d="M12 2C6.5 2 2 6.5 2 12c0 1.5 0.4 2.9 1 4.2L2.1 22l6.2-1.7c1.2 0.4 2.5 0.7 3.7 0.7 5.5 0 10-4.5 10-10S17.5 2 12 2zm3.3 14.8c-.3.8-1.5 1.4-2.2 1.5-.7.1-1.3.1-2.1-.2-2.1-.9-3.5-3.3-3.6-3.3-.3-.4-.7-.9-.7-1.3-.2-.4-.2-.8 0-1.1.2-.4.7-.6 1.1-.8.4-.2.9-.2 1.3-.2.3 0 .6 0 .9.1.4.1.7.2.9.4.2.3.4.7.6 1.1.2.4.3.7.1 1.1-.2.4-.4.7-.7 1-.3.3-.6.6-.9.8-.3.2-.5.3-.8.4-.4.1-.7 0-1-.1-.3-.1-.5-.2-.7-.4-.3-.3-.5-.7-.7-1.1l-.1-.2c-.3-.7-.6-1.4-.6-2.2.3-.7.7-1.4 1-2.1.3-.7.6-1.3.8-1.8.2-.5.5-1 .7-1.4.3-.6.6-1.1 1-1.5.4-.5.8-.8 1.3-1.1.5-.3 1-.5 1.5-.6.5-.1 1.1-.1 1.6 0 .5 0 1 .1 1.4.3.4.2.8.5 1.1.8.3.3.6.7.8 1.1.2.5.3 1 .3 1.5 0 .5-.1 1-.3 1.5-.2.5-.5 1-.8 1.4-.3.4-.6.8-1 1.1-.4.3-.8.6-1.2.8-.4.2-.8.3-1.2.3-.5 0-.9-.1-1.3-.3-.4-.2-.7-.4-1-.7zm.9-8.4c-.1 0-.2 0-.3.1-.1 0-.2.1-.3.2-.1.1-.1.2-.2.3-.1.1-.1.2-.1.3s0 .2.1.3c.1.1.2.2.3.3.1.1.2.1.3.1.1 0 .2 0 .3-.1.1-.1.2-.2.3-.3.1-.1.1-.2.1-.3s0-.2-.1-.3c-.1-.1-.2-.2-.3-.2-.1-.1-.2-.1-.3-.1z"/></svg>
</a>


<script>
    // --- MODO OSCURO (Optimizado para suavidad) ---

    function applyMode(mode) {
        const body = document.body;
        const icon = document.getElementById('mode-icon');
        const toggleBtnText = document.querySelector('#mode-toggle span');
        
        // La clase 'dark-mode' controla todos los estilos definidos en CSS y Tailwind dark:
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

    // --- FUNCIONALIDAD DE FILTRO MÓVIL ---
    function toggleFilterPanel() {
        const panel = document.getElementById('filter-panel');
        const overlay = document.getElementById('filter-overlay');
        panel.classList.toggle('open');
        overlay.classList.toggle('hidden');
    }


    // --- INICIALIZACIÓN ---

    document.addEventListener('DOMContentLoaded', () => {
        // 1. Inicializar Modo Oscuro (Usa preferencia guardada o sistema)
        const storedMode = localStorage.getItem('colorMode');
        const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
        applyMode(storedMode || (prefersDark ? 'dark' : 'light'));

        // 2. Aplicar Scroll Reveal
        const scrollRevealElements = document.querySelectorAll('.scroll-reveal');
        scrollRevealElements.forEach(el => observer.observe(el));
    });
</script>
</body>
</html>


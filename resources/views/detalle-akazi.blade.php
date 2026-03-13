<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mochila De Viaje Froome - ARTEVO</title>

<script src="https://cdn.tailwindcss.com"></script>
<script src="https://code.iconify.design/iconify-icon/1.0.8/iconify-icon.min.js"></script>
<script type="module" src="https://unpkg.com/@google/model-viewer/dist/model-viewer.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrious/4.0.2/qrious.min.js"></script>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap');
    body { font-family: 'Inter', sans-serif; transition: background-color 0.5s ease, color 0.5s ease; background-color: #f7f7f7; color: #1f2937; }
    .dark-mode { background-color: #121212; color: #e0e0e0; }
    .dark-mode .bg-white { background-color: #1f2937 !important; }
    .dark-mode .text-gray-900 { color: #ffffff !important; }
    .dark-mode .text-gray-600 { color: #d1d5db !important; }
    .dark-mode .border-gray-200 { border-color: #374151 !important; }
    .dark-mode .add-cart-btn { background-color: #f3f4f6 !important; color: #1f2937 !important; }

    model-viewer { width: 100%; height: 100%; border-radius: 1.5rem; background-color: #f3f4f6; display: block; }
    .dark-mode model-viewer { background-color: #374151; }
    .product-view-main img { width: 100%; height: 100%; object-fit: cover; border-radius: 1.5rem; display: none; }
    .color-swatch, .thumbnail-btn { cursor: pointer; }
    .thumbnail-btn.active { border-color: #000; box-shadow: 0 0 0 2px #000; }
    .dark-mode .thumbnail-btn.active { border-color: #fff; box-shadow: 0 0 0 2px #fff; }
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
                        ar-modes="webxr scene-viewer quick-look"
                        ios-src="models/blackpack_backpack.usdz">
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

        <!-- Info del producto -->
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

            <!-- QR -->
            <div id="qr-container" class="mt-6 text-center">
                <h3 class="text-lg font-semibold mb-2">Escanea para ver en tu móvil</h3>
                <img id="qr-code" alt="Código QR" class="mx-auto">
            </div>

        </div>
    </div>
</div>
</main>

<footer class="bg-gray-900 dark-mode:bg-black text-white py-8 mt-12 transition duration-500">
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
    <p class="text-sm text-gray-400">&copy; 2025 ARTEVO. Todos los derechos reservados.</p>
</div>
</footer>

<script>
    const productData = {
        froome: {
            models: { negro: 'models/black_backpack.glb', gris: 'models/backpack_gray.glb' },
            images: { 
                negro: ['images/froome-negro-1.jpg','images/froome-negro-2.jpg','images/froome-negro-3.jpg'],
                gris: ['images/froome-gris-1.jpg','images/froome-gris-2.jpg','images/froome-gris-3.jpg']
            }
        },
    };

    const modelViewer = document.getElementById('product-model-froome');
    const colorSwatches = document.querySelectorAll('.color-swatch');
    const thumbnailButtons = document.querySelectorAll('.thumbnail-btn');
    const mainImageElements = {1: document.getElementById('main-img-1'),2: document.getElementById('main-img-2'),3: document.getElementById('main-img-3')};
    const thumbImageElements = {1: document.getElementById('thumb-img-1'),2: document.getElementById('thumb-img-2'),3: document.getElementById('thumb-img-3')};
    let currentColor = 'negro';
    let currentView = '3d';

    function showProductView(viewType, index = 0) {
        currentView = viewType;
        const allViews = [modelViewer, mainImageElements[1], mainImageElements[2], mainImageElements[3]].filter(el => el);
        allViews.forEach(view => view.style.display = 'none');
        if(viewType==='3d'){modelViewer.style.display='block'; modelViewer.setAttribute('src', productData.froome.models[currentColor]);}
        else if(index>0){mainImageElements[index].style.display='block';}
        thumbnailButtons.forEach(btn=>btn.classList.remove('active'));
        document.querySelector(`.thumbnail-btn[data-index="${index}"]`).classList.add('active');
    }

    function changeColor(event){
        event.preventDefault();
        const newColor = event.currentTarget.getAttribute('data-color');
        currentColor = newColor;
        const colorContainer = event.currentTarget.closest('.color-options');
        colorContainer.querySelectorAll('.color-swatch').forEach(swatch=>{
            swatch.classList.remove('border-black','ring-2','ring-black/50','dark-mode:ring-white/50');
            swatch.classList.add('border-transparent','ring-2','ring-transparent','hover:ring-gray-400');
            if(swatch.getAttribute('data-color')===newColor){
                swatch.classList.add('border-black','ring-2','ring-black/50','dark-mode:ring-white/50');
                swatch.classList.remove('border-transparent','ring-transparent','hover:ring-gray-400');
            }
        });
        const colorImages = productData.froome.images[newColor];
        for(let i=1;i<=colorImages.length;i++){mainImageElements[i].setAttribute('src',colorImages[i-1]);thumbImageElements[i].setAttribute('src',colorImages[i-1]);}
        if(currentView==='3d'){showProductView('3d',0);} 
        else{const activeIndex=parseInt(document.querySelector('.thumbnail-btn.active').getAttribute('data-index')); showProductView('image',activeIndex);}
    }

    function applyMode(mode){
        const body=document.body;
        const icon=document.getElementById('mode-icon');
        if(mode==='dark'){body.classList.add('dark-mode');if(icon)icon.setAttribute('icon','line-md:moon-to-sun-transition'); localStorage.setItem('colorMode','dark');}
        else{body.classList.remove('dark-mode');if(icon)icon.setAttribute('icon','line-md:sun-to-moon-transition'); localStorage.setItem('colorMode','light');}
    }

    function toggleMode(){applyMode(document.body.classList.contains('dark-mode')?'light':'dark');}

    document.addEventListener('DOMContentLoaded',()=>{
        const storedMode=localStorage.getItem('colorMode');
        const prefersDark=window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
        applyMode(storedMode||(prefersDark?'dark':'light'));
        colorSwatches.forEach(swatch=>{swatch.addEventListener('click',changeColor);});
        thumbnailButtons.forEach(btn=>{btn.addEventListener('click',()=>{const viewType=btn.getAttribute('data-view');const index=parseInt(btn.getAttribute('data-index'));showProductView(viewType,index);});});
        const defaultSwatch=document.querySelector('.color-swatch[data-color="negro"]');
        if(defaultSwatch){changeColor({currentTarget:defaultSwatch,preventDefault:()=>{}});}
        showProductView('3d',0);

        // QR
      // QR con IP personalizada
const ipLocal = "192.168.0.34"; // 👈 Cambia esta IP si usas otra
const puerto = "5500";           // 👈 Cambia este puerto según tu Live Server
const url = `http://${ipLocal}:${puerto}`; // Construye la URL completa

const qr = new QRious({
  element: document.getElementById('qr-code'),
  value: url,     // El QR mostrará la IP personalizada
  size: 180       // Tamaño del código QR
});


    });
</script>
</body>
</html>

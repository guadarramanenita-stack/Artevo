<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración | Artevo</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Iconify para iconos -->
    <script src="https://code.iconify.design/iconify-icon/1.0.8/iconify-icon.min.js"></script>
    <style>
        /* Definición de variables para la paleta de colores Gris/Blanco */
        :root {
            --primary-gray: #4a5568; /* Gris oscuro para acentos principales */
            --bg-light: #F7F7F7; /* Fondo principal muy claro */
            --card-light: #FFFFFF; /* Fondo de tarjetas */
            --text-dark: #1F2937; /* Texto principal oscuro */
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-light);
            color: var(--text-dark);
            min-height: 100vh;
            display: flex;
        }

        /* Estilos de la barra lateral de navegación */
        .sidebar {
            width: 250px;
            background-color: var(--card-light);
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.05); /* Sombra sutil */
            flex-shrink: 0;
            transition: transform 0.3s ease-in-out;
            z-index: 20;
            border-right: 1px solid #e5e7eb;
        }

        /* Estilos para el área de contenido principal */
        .main-content {
            flex-grow: 1;
            padding: 32px;
            overflow-y: auto;
        }

        /* Estilo para los botones de navegación activos */
        .nav-link.active {
            background-color: #E5E7EB; /* Gris muy claro para estado activo */
            color: var(--primary-gray); /* Texto gris oscuro */
            font-weight: 600;
        }

        .nav-link:hover {
            background-color: #F3F4F6;
        }

        /* Ocultar barra lateral en móvil por defecto */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                position: fixed;
                height: 100%;
            }
            .sidebar.open {
                transform: translateX(0);
            }
        }

        /* Estilos específicos para la tabla */
        .admin-table th {
            background-color: #E5E7EB; /* Gris claro para el encabezado */
            color: #4B5563;
        }

        .admin-table td {
            border-top: 1px solid #D1D5DB; /* Líneas de división sutiles */
        }
    </style>
</head>
<body>

    <!-- SIDEBAR (Barra de Navegación) -->
    <nav id="sidebar" class="sidebar p-4">
        <div class="text-2xl font-bold mb-8 text-gray-800">Artevo Admin</div>
        
        <ul class="space-y-2">
            <li>
                <a href="#" data-view="dashboard" class="nav-link active flex items-center p-3 rounded-lg transition duration-150">
                    <iconify-icon icon="lucide:layout-dashboard" class="w-6 h-6 mr-3"></iconify-icon>
                    Dashboard
                </a>
            </li>
            <li>
                <a href="#" data-view="inventario" class="nav-link flex items-center p-3 rounded-lg hover:bg-gray-100 transition duration-150">
                    <iconify-icon icon="lucide:box" class="w-6 h-6 mr-3"></iconify-icon>
                    Inventario
                </a>
            </li>
            <li>
                <a href="#" data-view="pedidos-base" class="nav-link flex items-center p-3 rounded-lg hover:bg-gray-100 transition duration-150">
                    <iconify-icon icon="lucide:shopping-cart" class="w-6 h-6 mr-3"></iconify-icon>
                    Pedidos (Estándar)
                </a>
            </li>
            <li>
                <a href="#" data-view="pedidos-custom" class="nav-link flex items-center p-3 rounded-lg hover:bg-gray-100 transition duration-150">
                    <iconify-icon icon="lucide:pencil-ruler" class="w-6 h-6 mr-3"></iconify-icon>
                    Pedidos (Personalizados)
                </a>
            </li>
            <li class="border-t border-gray-200 pt-4">
                <a href="#" data-view="usuarios" class="nav-link flex items-center p-3 rounded-lg hover:bg-gray-100 transition duration-150">
                    <iconify-icon icon="lucide:users" class="w-6 h-6 mr-3"></iconify-icon>
                    Gestión de Usuarios
                </a>
            </li>
        </ul>

        <div class="mt-auto pt-8">
            <button id="logoutBtn" class="w-full flex items-center justify-center p-3 text-red-600 bg-gray-100 rounded-lg hover:bg-red-500 hover:text-white font-medium transition duration-150">
                <iconify-icon icon="lucide:log-out" class="w-6 h-6 mr-2"></iconify-icon>
                Cerrar Sesión
            </button>
        </div>
    </nav>

    <!-- MAIN CONTENT (Contenido Principal) -->
    <div class="main-content">
        <!-- Botón para abrir/cerrar sidebar en móvil -->
        <button id="menuBtn" class="md:hidden p-2 mb-4 rounded-lg bg-gray-200 text-gray-800 shadow-md">
            <iconify-icon icon="lucide:menu" class="w-6 h-6"></iconify-icon>
        </button>

        <h1 id="view-title" class="text-3xl font-bold mb-6 text-gray-800">Dashboard</h1>
        
        <!-- Contenedor donde se cargan las vistas -->
        <div id="view-container">
            <!-- VISTA: DASHBOARD (Resumen) -->
            <div id="dashboard-view" class="view">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Tarjeta 1: Pedidos Totales (Acentos sutiles) -->
                    <div class="bg-white border-l-4 border-blue-500 p-6 rounded-xl shadow-md">
                        <div class="flex items-center justify-between">
                            <iconify-icon icon="lucide:shopping-bag" class="text-4xl text-blue-500 opacity-80"></iconify-icon>
                            <span class="text-4xl font-extrabold text-gray-900" id="stat-pedidos">125</span>
                        </div>
                        <p class="text-gray-600 mt-2 font-medium">Pedidos Totales (Mes)</p>
                    </div>
                    <!-- Tarjeta 2: Productos Agotados -->
                    <div class="bg-white border-l-4 border-amber-500 p-6 rounded-xl shadow-md">
                        <div class="flex items-center justify-between">
                            <iconify-icon icon="lucide:alert-triangle" class="text-4xl text-amber-500 opacity-80"></iconify-icon>
                            <span class="text-4xl font-extrabold text-gray-900" id="stat-agotado">3</span>
                        </div>
                        <p class="text-gray-600 mt-2 font-medium">Productos Agotados</p>
                    </div>
                    <!-- Tarjeta 3: Ingresos Estimados -->
                    <div class="bg-white border-l-4 border-green-500 p-6 rounded-xl shadow-md">
                        <div class="flex items-center justify-between">
                            <iconify-icon icon="lucide:dollar-sign" class="text-4xl text-green-500 opacity-80"></iconify-icon>
                            <span class="text-4xl font-extrabold text-gray-900" id="stat-ingresos">$2,450</span>
                        </div>
                        <p class="text-gray-600 mt-2 font-medium">Ingresos Estimados (Mes)</p>
                    </div>
                </div>

                <div class="mt-8 bg-white p-6 rounded-xl shadow-md border border-gray-200">
                    <h2 class="text-xl font-semibold mb-4 border-b border-gray-200 pb-2 text-gray-800">Actividad Reciente</h2>
                    <ul id="activity-list" class="space-y-3 text-sm">
                        <!-- Items de actividad simulados -->
                        <li class="flex justify-between text-gray-600"><span><span class="text-blue-600 font-medium">Nuevo pedido #00126</span> recibido (Personalizado).</span> <span class="text-xs">hace 5 min</span></li>
                        <li class="flex justify-between text-gray-600"><span>Inventario: 'Taza de Gato' actualizado a <span class="text-green-600 font-medium">50 unidades</span>.</span> <span class="text-xs">hace 30 min</span></li>
                        <li class="flex justify-between text-gray-600"><span><span class="text-indigo-600 font-medium">Usuario 'maria.perez@'</span> registrado.</span> <span class="text-xs">hace 1 hora</span></li>
                    </ul>
                </div>
            </div>

            <!-- VISTA: INVENTARIO (CRUD con Carga de Imagen) -->
            <div id="inventario-view" class="view hidden">
                <div class="bg-white p-6 rounded-xl shadow-md border border-gray-200">
                    <h2 class="text-xl font-semibold mb-4 border-b border-gray-200 pb-2 text-gray-800">Gestión de Inventario</h2>

                    <!-- Formulario de Agregar/Modificar Producto -->
                    <form id="productForm" class="grid grid-cols-1 md:grid-cols-3 gap-4 bg-gray-100 p-6 rounded-lg mb-6 shadow-inner border border-gray-200">
                        <input type="hidden" id="productId">
                        
                        <!-- Columna 1: Nombre, Precio, Stock -->
                        <div class="space-y-4">
                            <input type="text" id="productName" placeholder="Nombre del Producto" required
                                   class="p-3 w-full rounded bg-white border border-gray-300 text-gray-900 placeholder-gray-500 focus:ring-blue-500 focus:border-blue-500">
                            
                            <input type="number" id="productPrice" placeholder="Precio ($)" required step="0.01"
                                   class="p-3 w-full rounded bg-white border border-gray-300 text-gray-900 placeholder-gray-500 focus:ring-blue-500 focus:border-blue-500">
                            
                            <input type="number" id="productStock" placeholder="Stock" required
                                   class="p-3 w-full rounded bg-white border border-gray-300 text-gray-900 placeholder-gray-500 focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <!-- Columna 2: Descripción y Campo de Imagen -->
                        <div class="space-y-4">
                            <textarea id="productDescription" placeholder="Descripción (opcional)" rows="4"
                                      class="p-3 w-full rounded bg-white border border-gray-300 text-gray-900 placeholder-gray-500 focus:ring-blue-500 focus:border-blue-500"></textarea>

                            <!-- CAMPO DE IMAGEN (NUEVO) -->
                            <div>
                                <label for="productImageFile" class="block text-sm font-medium text-gray-700 mb-1">Imagen del Producto</label>
                                <input type="file" id="productImageFile" accept="image/png, image/jpeg"
                                       class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                            </div>
                        </div>
                        
                        <!-- Columna 3: Previsualización y Botón de Acción -->
                        <div class="flex flex-col space-y-4">
                            <div id="imagePreviewContainer" class="bg-white p-3 rounded-lg border border-gray-300 flex-grow flex flex-col items-center justify-center text-gray-500">
                                <p class="text-xs mb-2">Previsualización de Imagen</p>
                                <img id="productImagePreview" class="w-24 h-24 object-contain rounded-lg border border-gray-200" src="https://placehold.co/96x96/f0f0f0/888888?text=Sin+Imagen" alt="Previsualización de imagen">
                            </div>

                            <button type="submit" id="formSubmitBtn" class="p-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg shadow-md transition duration-150 w-full">
                                Agregar Producto
                            </button>
                        </div>
                    </form>

                    <!-- Tabla de Inventario -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-300 admin-table">
                            <thead>
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider rounded-tl-lg">ID</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Nombre</th>
                                    <th class="px-6 py-3 text-center text-xs font-medium uppercase tracking-wider">Imagen</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Precio</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Stock</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider rounded-tr-lg">Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="inventoryTableBody" class="bg-white divide-y divide-gray-200">
                                <!-- Filas de inventario se cargarán con JS -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- VISTA: PEDIDOS ESTÁNDAR -->
            <div id="pedidos-base-view" class="view hidden">
                 <div class="bg-white p-6 rounded-xl shadow-md border border-gray-200">
                    <h2 class="text-xl font-semibold mb-4 border-b border-gray-200 pb-2 text-gray-800">Pedidos de Productos Estándar</h2>
                    <div id="basicOrdersList" class="space-y-4">
                        <!-- Pedidos estándar simulados -->
                        <div class="p-4 bg-gray-100 rounded-lg shadow-sm border-l-4 border-green-500">
                            <p class="text-lg font-bold text-gray-800">#ORD-B1001</p>
                            <p class="text-sm text-gray-500">Cliente: Ana Gómez (ana@mail.com)</p>
                            <p class="text-sm text-gray-700">Total: $45.98 | Estado: <span class="text-green-600 font-medium">Completado</span></p>
                            <p class="text-xs mt-2 text-gray-500">Productos: 2x Taza de Gato, 1x Llavero</p>
                        </div>
                        <div class="p-4 bg-gray-100 rounded-lg shadow-sm border-l-4 border-yellow-500">
                            <p class="text-lg font-bold text-gray-800">#ORD-B1002</p>
                            <p class="text-sm text-gray-500">Cliente: Juan Pérez (juan@mail.com)</p>
                            <p class="text-sm text-gray-700">Total: $129.00 | Estado: <span class="text-yellow-600 font-medium">En Proceso</span></p>
                            <p class="text-xs mt-2 text-gray-500">Productos: 3x Camiseta Llama Cósmica</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- VISTA: PEDIDOS PERSONALIZADOS -->
            <div id="pedidos-custom-view" class="view hidden">
                <div class="bg-white p-6 rounded-xl shadow-md border border-gray-200">
                    <h2 class="text-xl font-semibold mb-4 border-b border-gray-200 pb-2 text-gray-800">Pedidos de Productos Personalizados</h2>
                    <div id="customOrdersList" class="space-y-4">
                        <!-- Pedidos personalizados simulados -->
                        <div class="p-4 bg-gray-100 rounded-lg shadow-sm border-l-4 border-red-500">
                            <p class="text-lg font-bold text-gray-800">#ORD-C2001</p>
                            <p class="text-sm text-gray-500">Cliente: Roberto Díaz</p>
                            <p class="text-sm text-gray-700">Total: $80.00 | Estado: <span class="text-red-600 font-medium">Requiere Diseño</span></p>
                            <p class="text-xs mt-2 text-red-400">Detalle: Taza con foto de Perro y texto "El mejor jefe del mundo"</p>
                        </div>
                        <div class="p-4 bg-gray-100 rounded-lg shadow-sm border-l-4 border-blue-500">
                            <p class="text-lg font-bold text-gray-800">#ORD-C2002</p>
                            <p class="text-sm text-gray-500">Cliente: Laura Montes</p>
                            <p class="text-sm text-gray-700">Total: $150.00 | Estado: <span class="text-blue-600 font-medium">Aprobado / Fabricando</span></p>
                            <p class="text-xs mt-2 text-blue-400">Detalle: 50 Camisetas con Logo de Evento Corporativo</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- VISTA: GESTIÓN DE USUARIOS -->
             <div id="usuarios-view" class="view hidden">
                <div class="bg-white p-6 rounded-xl shadow-md border border-gray-200">
                    <h2 class="text-xl font-semibold mb-4 border-b border-gray-200 pb-2 text-gray-800">Gestión de Cuentas de Clientes</h2>
                    <p class="text-gray-500 mb-4">Esta sección mostraría la lista de todos los clientes registrados.</p>
                     
                    <!-- Tabla de Usuarios simulada -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-300 admin-table">
                            <thead>
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider rounded-tl-lg text-gray-700">ID Usuario</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-700">Nombre</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-700">Correo</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider rounded-tr-lg text-gray-700">Estado</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200 text-gray-800">
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">USR-4321</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">Ana Gómez</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">ana@mail.com</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-blue-600">Activo</td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">USR-5590</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">Roberto Díaz</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">roberto@mail.com</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-yellow-600">Nuevo</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div> <!-- /view-container -->
        
    </div> <!-- /main-content -->
    
    <!-- Contenedor para mensajes (sustituye a alert()) -->
    <div id="feedback-message" class="fixed top-4 right-4 bg-green-500 text-white p-3 rounded-lg shadow-xl z-50 transition-opacity duration-300 opacity-0 hidden"></div>

    <script type="module">
        // Importaciones de Firebase 
        import { initializeApp } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-app.js";
        import { getAuth, signOut } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-auth.js";
        import { getFirestore, collection, onSnapshot, doc, setDoc, deleteDoc, signInAnonymously } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-firestore.js";
        import { setLogLevel } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-firestore.js";
        
        // --- CONFIGURACIÓN DE FIREBASE ---
        setLogLevel('Debug');
        const appId = typeof __app_id !== 'undefined' ? __app_id : 'default-app-id';
        const firebaseConfig = JSON.parse(typeof __firebase_config !== 'undefined' ? __firebase_config : '{}');
        const app = initializeApp(firebaseConfig);
        const auth = getAuth(app);
        const db = getFirestore(app);

        // Intento de autenticación (anónima en este caso, ya que no hay token)
        try {
            if (typeof __initial_auth_token !== 'undefined') {
                await signInWithCustomToken(auth, __initial_auth_token);
            } else {
                await signInAnonymously(auth);
            }
        } catch (error) {
            console.error("Error de autenticación:", error);
        }

        const userId = auth.currentUser?.uid || 'anon-admin';

        // La URL de redirección después del cierre de sesión
        const LOGIN_PAGE = 'login_register'; 
        
        // Colección de inventario (pública para que todos los admins la vean)
        const INVENTORY_COLLECTION = `artifacts/${appId}/public/data/inventory`; 
        
        // --- UTILIDADES ---

        /**
         * Muestra un mensaje de feedback.
         */
        function showFeedback(message, type = 'success') {
            const msgEl = document.getElementById('feedback-message');
            msgEl.textContent = message;
            
            // Estilos para éxito y error
            if (type === 'success') {
                msgEl.classList.replace('bg-red-500', 'bg-green-500');
            } else {
                msgEl.classList.replace('bg-green-500', 'bg-red-500');
            }

            msgEl.classList.remove('hidden', 'opacity-0');
            setTimeout(() => msgEl.classList.add('opacity-100'), 10);
            
            setTimeout(() => {
                msgEl.classList.remove('opacity-100');
                setTimeout(() => msgEl.classList.add('hidden'), 300);
            }, 3000); 
        }

        /**
         * Lógica de Cierre de Sesión
         */
        document.getElementById('logoutBtn').addEventListener('click', async () => {
            try {
                await signOut(auth);
                showFeedback("Sesión cerrada. Redirigiendo...", 'success');
                setTimeout(() => {
                    window.location.href = LOGIN_PAGE;
                }, 1500);
            } catch (error) {
                console.error("Error al cerrar sesión:", error);
                showFeedback("Error al cerrar sesión.", 'error');
            }
        });


        // --- LÓGICA DE NAVEGACIÓN (SPA) ---
        const navLinks = document.querySelectorAll('.nav-link');
        const views = document.querySelectorAll('.view');
        const viewTitle = document.getElementById('view-title');
        const titles = {
            'dashboard': 'Dashboard',
            'inventario': 'Gestión de Inventario',
            'pedidos-base': 'Pedidos Estándar',
            'pedidos-custom': 'Pedidos Personalizados',
            'usuarios': 'Gestión de Usuarios'
        };

        function switchView(viewId) {
            // Ocultar todas las vistas
            views.forEach(view => view.classList.add('hidden'));
            
            // Mostrar la vista seleccionada
            const selectedView = document.getElementById(viewId + '-view');
            if (selectedView) {
                selectedView.classList.remove('hidden');
                viewTitle.textContent = titles[viewId];
            }

            // Actualizar clase activa del enlace
            navLinks.forEach(link => link.classList.remove('active'));
            document.querySelector(`[data-view="${viewId}"]`).classList.add('active');
            
            // Cerrar sidebar en móvil
            document.getElementById('sidebar').classList.remove('open');
        }

        navLinks.forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                switchView(e.currentTarget.getAttribute('data-view'));
            });
        });

        // Lógica para el botón de menú en móvil
        document.getElementById('menuBtn').addEventListener('click', () => {
            document.getElementById('sidebar').classList.toggle('open');
        });

        // Iniciar en el Dashboard al cargar
        document.addEventListener('DOMContentLoaded', () => {
            switchView('dashboard');
        });


        // --- LÓGICA DE INVENTARIO (CRUD y Imagen) ---

        let editingProductId = null;

        // Función para convertir archivo a Base64
        function getBase64(file) {
            return new Promise((resolve, reject) => {
                if (!file) {
                    resolve(null);
                    return;
                }
                // Validar tamaño (Máximo 1MB para mantener los documentos de Firestore pequeños)
                if (file.size > 1024 * 1024) {
                     showFeedback("La imagen es demasiado grande (Máx 1MB).", 'error');
                     reject(new Error("Image too large"));
                     return;
                }

                const reader = new FileReader();
                reader.readAsDataURL(file);
                reader.onload = () => resolve(reader.result);
                reader.onerror = error => reject(error);
            });
        }
        
        // Lógica para previsualizar la imagen seleccionada
        document.getElementById('productImageFile').addEventListener('change', (e) => {
            const file = e.target.files[0];
            const preview = document.getElementById('productImagePreview');
            const placeholderSrc = 'https://placehold.co/96x96/f0f0f0/888888?text=Sin+Imagen';

            if (file) {
                const reader = new FileReader();
                reader.onload = (event) => {
                    preview.src = event.target.result;
                };
                reader.readAsDataURL(file);
            } else {
                preview.src = placeholderSrc;
            }
        });


        // 1. Cargar y escuchar cambios en el inventario (onSnapshot)
        const inventoryTableBody = document.getElementById('inventoryTableBody');
        const inventoryCollectionRef = collection(db, INVENTORY_COLLECTION);

        // Función de Renderizado de Inventario
        function renderInventory(products) {
            inventoryTableBody.innerHTML = ''; // Limpiar la tabla
            products.forEach(product => {
                const stockClass = product.stock < 10 ? 'text-red-600 font-medium' : 'text-green-600';
                
                // Celda de imagen: muestra la imagen o un icono de placeholder
                const imageCell = product.imageUrl 
                    ? `<img src="${product.imageUrl}" alt="${product.name}" class="w-12 h-12 object-contain rounded-md mx-auto border border-gray-200 shadow-sm">`
                    : `<iconify-icon icon="lucide:image-off" class="w-6 h-6 text-gray-400 mx-auto"></iconify-icon>`;
                
                // Se usa JSON.stringify() y luego JSON.parse() para manejar la descripción
                const descriptionJson = JSON.stringify(product.description || '');

                const row = `
                    <tr id="prod-${product.id}" class="hover:bg-gray-50 transition duration-100">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${product.id.substring(0, 5)}...</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${product.name}</td>
                        <td class="px-6 py-4 text-center">${imageCell}</td> 
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">$${product.price ? product.price.toFixed(2) : '0.00'}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm ${stockClass}">${product.stock}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm space-x-2">
                            <button onclick="editProduct('${product.id}', '${product.name}', ${product.price}, ${product.stock}, ${descriptionJson})" 
                                    class="text-blue-600 hover:text-blue-700 font-medium">Editar</button>
                            <button onclick="deleteProduct('${product.id}')" 
                                    class="text-red-600 hover:text-red-700 font-medium">Eliminar</button>
                        </td>
                    </tr>
                `;
                inventoryTableBody.innerHTML += row;
            });
        }

        // Suscripción en tiempo real a Firestore
        onSnapshot(inventoryCollectionRef, (snapshot) => {
            const products = snapshot.docs.map(doc => ({ id: doc.id, ...doc.data() }));
            renderInventory(products);
        }, (error) => {
            console.error("Error al obtener inventario:", error);
            showFeedback("Error al cargar el inventario.", 'error');
        });


        // 2. Agregar/Modificar Producto (setDoc)
        document.getElementById('productForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const id = document.getElementById('productId').value || crypto.randomUUID();
            const name = document.getElementById('productName').value;
            const price = parseFloat(document.getElementById('productPrice').value);
            const stock = parseInt(document.getElementById('productStock').value);
            const description = document.getElementById('productDescription').value;
            const imageFile = document.getElementById('productImageFile').files[0];

            let imageBase64 = '';
            
            try {
                // Obtener Base64 de la imagen, si existe
                if (imageFile) {
                    imageBase64 = await getBase64(imageFile);
                } else if (editingProductId) {
                    // Si estamos editando y no se seleccionó una nueva imagen, 
                    // intentamos mantener la imagen existente (requeriría un getDoc, pero lo simplificaremos)
                    // Por simplicidad, solo se actualiza si hay una nueva imagen, de lo contrario se usa la que está en la tabla (o se asume que se mantiene si no se toca el campo de archivo)
                }

                const productDocRef = doc(db, INVENTORY_COLLECTION, id);
                
                const productData = { 
                    name, 
                    price, 
                    stock, 
                    description,
                };

                // Solo agregar o actualizar la URL si se seleccionó una nueva imagen
                if (imageBase64) {
                    productData.imageUrl = imageBase64;
                }

                await setDoc(productDocRef, productData, { merge: true });

                const action = editingProductId ? "modificado" : "agregado";
                showFeedback(`Producto '${name}' ${action} con éxito.`, 'success');
                
                // Limpiar formulario y resetear estado
                e.target.reset();
                editingProductId = null;
                document.getElementById('productId').value = '';
                document.getElementById('formSubmitBtn').textContent = 'Agregar Producto';
                document.getElementById('productImagePreview').src = 'https://placehold.co/96x96/f0f0f0/888888?text=Sin+Imagen'; // Resetear preview

            } catch (error) {
                console.error("Error al guardar el producto:", error);
                showFeedback(`Error al guardar el producto: ${error.message}`, 'error');
            }
        });

        // 3. Funciones globales para Editar y Eliminar
        window.editProduct = (id, name, price, stock, description) => {
            editingProductId = id;
            document.getElementById('productId').value = id;
            document.getElementById('productName').value = name;
            document.getElementById('productPrice').value = price;
            document.getElementById('productStock').value = stock;
            document.getElementById('productDescription').value = description;
            
            // Si la descripción está en formato JSON string, la parseamos.
            try {
                const parsedDescription = JSON.parse(description);
                document.getElementById('productDescription').value = parsedDescription;
            } catch (e) {
                document.getElementById('productDescription').value = description;
            }

            document.getElementById('formSubmitBtn').textContent = 'Guardar Cambios';

            // Limpiar el input de archivo (el usuario deberá re-subir la imagen si quiere cambiarla)
            document.getElementById('productImageFile').value = null;
            
            // Intentar cargar la imagen actual en la previsualización
            // Esto es complicado porque no se pasa el imageUrl directamente. Buscamos el producto en la tabla simulada.
            const productRow = document.getElementById(`prod-${id}`);
            const imgEl = productRow ? productRow.querySelector('img') : null;
            const preview = document.getElementById('productImagePreview');

            if (imgEl && imgEl.src) {
                 // Si hay una imagen en la tabla (Base64), la usamos para la preview
                preview.src = imgEl.src;
            } else {
                 preview.src = 'https://placehold.co/96x96/f0f0f0/888888?text=Sin+Imagen';
            }

            // Scroll hasta el formulario
            document.getElementById('productForm').scrollIntoView({ behavior: 'smooth' });
        };

        window.deleteProduct = async (id) => {
            if (true) { // Simular confirmación inmediata
                try {
                    await deleteDoc(doc(db, INVENTORY_COLLECTION, id));
                    showFeedback(`Producto con ID ${id.substring(0, 5)}... eliminado.`, 'success');
                } catch (error) {
                    console.error("Error al eliminar el producto:", error);
                    showFeedback("Error al eliminar el producto.", 'error');
                }
            }
        };

    </script>

</body>
</html>
<!DOCTYPE html>
<html lang="es">

<head>
    <title>Inventario | Artevo</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Estilos de Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet"
        xintegrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
    <!-- Íconos Iconify (para los botones) -->
    <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
    <style>
        /* Paleta de Grises y Estilos Monocromáticos */
        :root {
            --primary-color: #555555; /* Gris oscuro para el acento principal (antes azul) */
            --light-bg: #f5f5f5; /* Fondo muy claro */
            --dark-text: #212529; /* Texto oscuro estándar */
            --card-border: #dddddd; /* Borde sutil */
        }

        body {
            background-color: var(--light-bg);
            color: var(--dark-text);
            padding-top: 20px;
            padding-bottom: 50px;
        }

        .card {
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--card-border); /* Borde sutil */
        }

        /* Títulos y encabezados de la aplicación */
        .text-primary {
            color: var(--primary-color) !important;
        }

        .card-header.bg-white {
            background-color: white !important;
            border-bottom: 1px solid var(--card-border);
        }

        /* Botón Principal (Guardar/Actualizar) */
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            border-radius: 8px;
            transition: background-color 0.3s;
        }

        .btn-primary:hover {
            background-color: #333333; /* Gris más oscuro al pasar el ratón */
            border-color: #333333;
        }

        /* Tabla y Encabezado */
        .table-striped>tbody>tr:nth-of-type(odd)>* {
            background-color: #f0f0f0; /* Franja un poco más oscura */
        }

        .table thead {
            background-color: var(--primary-color);
            color: white;
        }
        
        /* Asegurando que la tabla se vea bien en móvil */
        .table-responsive {
            overflow-x: auto;
        }
        @media (max-width: 768px) {
            .table th, .table td {
                font-size: 0.8rem;
            }
        }

        /* Estilo para la vista previa de la imagen */
        .product-image-preview {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid #aaa;
            /* Aplicar filtro de escala de grises a las imágenes de los productos si son de color */
            filter: grayscale(80%); 
        }

        /* Ajuste de colores de los badges de stock */
        .badge.bg-success {
            background-color: #6c757d !important; /* Gris medio para alto stock */
        }
        .badge.bg-warning {
            background-color: #ffc107 !important; /* Mantener amarillo para advertencia, o: #999999; */
            color: #212529 !important;
        }
        .badge.bg-danger {
            background-color: #dc3545 !important; /* Mantener rojo para peligro, o: #777777; */
        }
    </style>
</head>

<body>
    <!-- Encabezado simple -->
    <header class="container mb-5">
        <h1 class="text-center text-primary fw-bold">Gestión de Inventario Artevo</h1>
        <p class="text-center text-muted">Panel de administración para productos.</p>
        <hr>
    </header>

    <main class="container">
        <!-- Contenedor del formulario de gestión de productos -->
        <div class="card mb-5">
            <div class="card-header bg-white">
                <h4 class="card-title mb-0" id="formTitle">Agregar Nuevo Producto</h4>
                <small class="text-muted" id="userIdDisplay"></small>
            </div>
            <div class="card-body">
                <form id="productForm" class="row g-3">
                    <input type="hidden" id="productId">
                    
                    <!-- Campo de Archivo de Imagen (Base64) -->
                    <div class="col-12">
                        <label for="imageFile" class="form-label">Archivo de Imagen</label>
                        <input type="file" accept="image/*" class="form-control" id="imageFile">
                        <small class="form-text text-muted">Sube una imagen (máx 0.9MB).</small>
                        <small class="form-text text-danger d-none" id="imageError">El archivo es demasiado grande (máx 0.9MB). Intenta con una imagen más pequeña.</small>
                    </div>

                    <div class="col-md-6">
                        <label for="name" class="form-label">Nombre del Producto</label>
                        <input type="text" class="form-control" id="name" required>
                    </div>
                    <div class="col-md-6">
                        <label for="sku" class="form-label">SKU (Código)</label>
                        <input type="text" class="form-control" id="sku" required>
                    </div>
                    <div class="col-md-4">
                        <label for="price" class="form-label">Precio ($)</label>
                        <input type="number" class="form-control" id="price" step="0.01" min="0" required>
                    </div>
                    <div class="col-md-4">
                        <label for="stock" class="form-label">Stock (Cantidad)</label>
                        <input type="number" class="form-control" id="stock" min="0" required>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100" id="submitButton">
                            <iconify-icon icon="line-md:loading-loop" class="me-2 d-none" id="loadingSpinner"></iconify-icon>
                            <span id="submitButtonText">Guardar Producto</span>
                        </button>
                    </div>
                    <div class="col-12 mt-2">
                        <button type="button" class="btn btn-outline-secondary w-100 d-none" id="cancelEditButton">
                             <iconify-icon icon="line-md:cancel"></iconify-icon> Cancelar Edición
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Contenedor de la lista de inventario -->
        <div class="card">
            <div class="card-header bg-white">
                <h4 class="card-title mb-0">Inventario Actual</h4>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Archivo</th>
                                <th scope="col">Nombre</th>
                                <th scope="col">SKU</th>
                                <th scope="col">Precio</th>
                                <th scope="col">Stock</th>
                                <th scope="col">Acciones</th>
                            </tr>
                        </thead>
                        <tbody id="inventoryTableBody">
                            <!-- Filas de productos se insertarán aquí por JavaScript -->
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Cargando inventario...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <!-- Modal para confirmación de eliminación (Reemplaza a alert/confirm) -->
    <div class="modal fade" id="deleteConfirmationModal" tabindex="-1" aria-labelledby="deleteConfirmationModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="deleteConfirmationModalLabel">Confirmar Eliminación</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
          </div>
          <div class="modal-body">
            ¿Estás seguro de que deseas eliminar el producto "<span id="productToDeleteName" class="fw-bold"></span>"?
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
            <button type="button" class="btn btn-danger" id="confirmDeleteButton">Eliminar</button>
          </div>
        </div>
      </div>
    </div>


    <!-- Script de Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"
        xintegrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe"
        crossorigin="anonymous"></script>

    <!-- Script de Firebase y la Lógica del Inventario -->
    <script type="module">
        // Importaciones de Firebase (necesarias para la base de datos y autenticación)
        import { initializeApp } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-app.js";
        import { getAuth, signInAnonymously, signInWithCustomToken, onAuthStateChanged } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-auth.js";
        import { getFirestore, collection, onSnapshot, addDoc, doc, updateDoc, deleteDoc, query, setLogLevel } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-firestore.js";

        // Establecer nivel de log de Firestore (útil para desarrollo)
        setLogLevel('debug');

        // Variables globales de Firebase y la aplicación
        let db;
        let auth;
        let inventoryCollectionRef;
        let currentUserId = null;
        let isAuthReady = false;
        let productsCache = []; // Caché global para mantener los datos de edición y Base64

        // Referencias del DOM
        const productForm = document.getElementById('productForm');
        const inventoryTableBody = document.getElementById('inventoryTableBody');
        const submitButton = document.getElementById('submitButton');
        const submitButtonText = document.getElementById('submitButtonText');
        const loadingSpinner = document.getElementById('loadingSpinner');
        const formTitle = document.getElementById('formTitle');
        const cancelEditButton = document.getElementById('cancelEditButton');
        const userIdDisplay = document.getElementById('userIdDisplay');
        const imageErrorElement = document.getElementById('imageError'); // Nuevo elemento de error
        
        // Referencias del Modal de Eliminación
        const deleteConfirmationModal = new bootstrap.Modal(document.getElementById('deleteConfirmationModal'));
        const confirmDeleteButton = document.getElementById('confirmDeleteButton');
        const productToDeleteName = document.getElementById('productToDeleteName');

        /**
         * Inicializa Firebase, autentica al usuario y establece el listener de inventario.
         */
        async function setupFirebase() {
            try {
                // Variables globales proporcionadas por el entorno (OBLIGATORIAS)
                const appId = typeof __app_id !== 'undefined' ? __app_id : 'default-app-id';
                const firebaseConfig = JSON.parse(typeof __firebase_config !== 'undefined' ? __firebase_config : '{}');
                const initialAuthToken = typeof __initial_auth_token !== 'undefined' ? __initial_auth_token : null;

                if (!firebaseConfig || !Object.keys(firebaseConfig).length) {
                     throw new Error("Configuración de Firebase no disponible.");
                }

                const app = initializeApp(firebaseConfig);
                db = getFirestore(app);
                auth = getAuth(app);

                // Manejo de autenticación
                onAuthStateChanged(auth, async (user) => {
                    if (user) {
                        currentUserId = user.uid;
                    } else {
                        // Si no hay usuario, intenta iniciar sesión anónimamente
                        currentUserId = crypto.randomUUID(); // Usar un ID temporal para anónimos
                    }
                    
                    // Solo intentar autenticar si hay token o si se necesita anónimo.
                    if (initialAuthToken) {
                         await signInWithCustomToken(auth, initialAuthToken);
                    } else if (!auth.currentUser) {
                         await signInAnonymously(auth);
                    }
                    
                    currentUserId = auth.currentUser?.uid || currentUserId;
                    isAuthReady = true;

                    // Muestra el ID del usuario actual (MANDATORIO para apps multi-usuario)
                    userIdDisplay.textContent = `ID de Usuario (para compartir): ${currentUserId}`;

                    // Definir la ruta de la colección: /artifacts/{appId}/users/{userId}/inventario_artevo
                    const path = `artifacts/${appId}/users/${currentUserId}/inventario_artevo`;
                    inventoryCollectionRef = collection(db, path);

                    // Una vez listo, iniciar la escucha en tiempo real
                    listenForProducts();
                });

            } catch (error) {
                console.error("Error al configurar Firebase:", error);
                inventoryTableBody.innerHTML = `<tr><td colspan="6" class="text-center text-danger py-4">
                    Error de inicialización de Firebase: ${error.message}
                </td></tr>`;
            }
        }

        /**
         * Establece la escucha en tiempo real de la colección de inventario.
         */
        function listenForProducts() {
            if (!inventoryCollectionRef || !isAuthReady) {
                console.warn("Firebase no está completamente inicializado. Reintentando la escucha...");
                setTimeout(listenForProducts, 500);
                return;
            }

            // Usamos onSnapshot para recibir actualizaciones en tiempo real
            onSnapshot(inventoryCollectionRef, (snapshot) => {
                const products = [];
                snapshot.forEach(doc => {
                    const data = doc.data();
                    products.push({
                        id: doc.id,
                        name: data.name,
                        sku: data.sku,
                        price: data.price,
                        stock: data.stock,
                        // El campo imageUrl ahora contiene la cadena Base64
                        imageUrl: data.imageUrl || 'https://placehold.co/50x50/cccccc/333333?text=SIN+ARCHIVO' 
                    });
                });
                productsCache = products; // Actualizar caché global
                renderInventory(products);
            }, (error) => {
                console.error("Error al escuchar el inventario:", error);
                inventoryTableBody.innerHTML = `<tr><td colspan="6" class="text-center text-danger py-4">
                    Error al cargar datos: ${error.message}
                </td></tr>`;
            });
        }
        
        /**
         * Convierte un objeto File a una cadena Base64 (Data URL).
         * @param {File} file - El objeto File.
         * @returns {Promise<string>} La cadena Base64 o un string vacío si hay error.
         */
        function fileToBase64(file) {
            return new Promise((resolve, reject) => {
                const reader = new FileReader();
                reader.onload = () => resolve(reader.result);
                reader.onerror = error => reject(error);
                reader.readAsDataURL(file);
            });
        }

        /**
         * Renderiza la tabla de inventario con los productos recibidos.
         * @param {Array<Object>} products - Lista de productos.
         */
        function renderInventory(products) {
            inventoryTableBody.innerHTML = ''; // Limpiar la tabla

            if (products.length === 0) {
                inventoryTableBody.innerHTML = `<tr><td colspan="6" class="text-center text-muted py-3">
                    No hay productos en el inventario. ¡Agrega uno!
                </td></tr>`;
                return;
            }

            products.forEach(product => {
                const row = document.createElement('tr');
                // La propiedad imageUrl contiene la Base64 (Data URL) que se usa directamente en el src
                const displayUrl = product.imageUrl.startsWith('data:image') ? product.imageUrl : 'https://placehold.co/50x50/cccccc/333333?text=SIN+ARCHIVO';
                
                row.innerHTML = `
                    <td>
                        <img src="${displayUrl}" 
                             alt="Archivo de ${product.name}" 
                             class="product-image-preview"
                             onerror="this.onerror=null; this.src='https://placehold.co/50x50/cccccc/333333?text=ERROR';"
                             loading="lazy">
                    </td>
                    <td>${product.name}</td>
                    <td>${product.sku}</td>
                    <td>$${parseFloat(product.price).toFixed(2)}</td>
                    <td>
                        <span class="badge ${product.stock > 10 ? 'bg-success' : product.stock > 0 ? 'bg-warning text-dark' : 'bg-danger'}">
                            ${product.stock}
                        </span>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-outline-info me-2 edit-btn" data-id="${product.id}" title="Editar">
                            <iconify-icon icon="line-md:edit"></iconify-icon>
                        </button>
                        <button class="btn btn-sm btn-outline-danger delete-btn" data-id="${product.id}" data-name="${product.name}" title="Eliminar">
                            <iconify-icon icon="line-md:remove"></iconify-icon>
                        </button>
                    </td>
                `;
                inventoryTableBody.appendChild(row);
            });

            // Reasignar listeners a los nuevos botones
            document.querySelectorAll('.edit-btn').forEach(button => {
                button.addEventListener('click', (e) => loadProductForEdit(e.currentTarget.dataset.id, products));
            });
            document.querySelectorAll('.delete-btn').forEach(button => {
                button.addEventListener('click', (e) => showDeleteModal(e.currentTarget.dataset.id, e.currentTarget.dataset.name));
            });
        }
        
        /**
         * Maneja el formulario para agregar o actualizar un producto.
         */
        productForm.addEventListener('submit', async (e) => {
            e.preventDefault();

            if (!db || !inventoryCollectionRef) return console.error("Base de datos no disponible.");

            const id = document.getElementById('productId').value;
            const name = document.getElementById('name').value;
            const sku = document.getElementById('sku').value;
            const price = parseFloat(document.getElementById('price').value);
            const stock = parseInt(document.getElementById('stock').value);
            const imageFile = document.getElementById('imageFile').files[0];

            // 1. Validar números
            if (isNaN(price) || isNaN(stock)) {
                console.error("Precio y Stock deben ser números válidos.");
                return;
            }

            // 2. Validar tamaño del archivo (Máx 1MB por documento de Firestore)
            // Usamos 0.9MB para tener un margen de seguridad
            const MAX_SIZE_MB = 0.9; 
            const MAX_SIZE_BYTES = MAX_SIZE_MB * 1024 * 1024;
            
            if (imageFile && imageFile.size > MAX_SIZE_BYTES) {
                imageErrorElement.classList.remove('d-none');
                return; 
            } else {
                imageErrorElement.classList.add('d-none');
            }

            // 3. Determinar la Base64 (imageUrl) a guardar
            let imageUrlToSave = '';
            
            if (id) {
                // Modo Edición: Obtener la URL (Base64) actual del caché si no se sube un nuevo archivo
                const existingProduct = productsCache.find(p => p.id === id);
                imageUrlToSave = existingProduct?.imageUrl || '';
            }

            if (imageFile) {
                // Si hay un nuevo archivo seleccionado, convertirlo y reemplazar el valor
                setLoading(true, 'Convirtiendo imagen...');
                try {
                    imageUrlToSave = await fileToBase64(imageFile);
                } catch (error) {
                    console.error("Error al convertir archivo a Base64:", error);
                    setLoading(false);
                    return; 
                }
            } 
            
            // 4. Continuar con el guardado
            const productData = { name, sku, price, stock, imageUrl: imageUrlToSave, updatedAt: Date.now() };

            // Mostrar spinner y deshabilitar botón
            setLoading(true, id ? 'Actualizando...' : 'Guardando...');
            
            try {
                if (id) {
                    // Actualizar producto existente
                    const productRef = doc(db, inventoryCollectionRef.path, id);
                    await updateDoc(productRef, productData);
                    console.log(`Producto con ID ${id} actualizado.`);
                    resetForm(); 
                } else {
                    // Agregar nuevo producto
                    await addDoc(inventoryCollectionRef, productData);
                    console.log("Nuevo producto agregado.");
                    productForm.reset();
                }
            } catch (error) {
                console.error("Error al guardar el producto:", error);
            } finally {
                setLoading(false, id ? 'Actualizar Producto' : 'Guardar Producto');
            }
        });

        /**
         * Carga los datos de un producto en el formulario para su edición.
         * @param {string} id - ID del documento de Firestore.
         * @param {Array<Object>} products - Lista actual de productos.
         */
        function loadProductForEdit(id, products) {
            const product = products.find(p => p.id === id);
            if (!product) return console.error("Producto no encontrado para edición.");

            // Cargar datos en el formulario
            document.getElementById('productId').value = product.id;
            document.getElementById('name').value = product.name;
            document.getElementById('sku').value = product.sku;
            document.getElementById('price').value = product.price;
            document.getElementById('stock').value = product.stock;
            
            // NOTA: No podemos establecer el valor del campo <input type="file"> por seguridad.
            // Lo reseteamos. El valor de la imagen actual (Base64) se conservará si el usuario no sube un nuevo archivo.
            document.getElementById('imageFile').value = ''; 

            // Ocultar cualquier error previo
            imageErrorElement.classList.add('d-none');

            // Cambiar la interfaz a modo edición
            formTitle.textContent = 'Editar Producto Existente';
            submitButtonText.textContent = 'Actualizar Producto';
            cancelEditButton.classList.remove('d-none');
            
            // Scroll a la parte superior del formulario
            productForm.scrollIntoView({ behavior: 'smooth' });
        }

        /**
         * Muestra el modal de confirmación de eliminación.
         * @param {string} id - ID del documento a eliminar.
         * @param {string} name - Nombre del producto a eliminar.
         */
        function showDeleteModal(id, name) {
             productToDeleteName.textContent = name;
             confirmDeleteButton.dataset.id = id; // Almacenar el ID en el botón de confirmación
             deleteConfirmationModal.show();
        }

        /**
         * Elimina un producto de Firestore.
         * @param {string} docId - ID del documento a eliminar.
         */
        async function deleteProduct(docId) {
            try {
                const productRef = doc(db, inventoryCollectionRef.path, docId);
                await deleteDoc(productRef);
                console.log(`Producto con ID ${docId} eliminado.`);
                deleteConfirmationModal.hide();
            } catch (error) {
                console.error("Error al eliminar el producto:", error);
            }
        }

        // Asignar listener al botón de confirmación de eliminación
        confirmDeleteButton.addEventListener('click', () => {
             const idToDelete = confirmDeleteButton.dataset.id;
             if (idToDelete) {
                 deleteProduct(idToDelete);
             }
        });

        /**
         * Restablece el formulario a su estado original de "Agregar Producto".
         */
        function resetForm() {
            productForm.reset();
            document.getElementById('productId').value = '';
            formTitle.textContent = 'Agregar Nuevo Producto';
            submitButtonText.textContent = 'Guardar Producto';
            cancelEditButton.classList.add('d-none');
            imageErrorElement.classList.add('d-none');
            setLoading(false);
        }

        // Listener para el botón de cancelar edición
        cancelEditButton.addEventListener('click', resetForm);

        /**
         * Muestra/oculta el spinner de carga y actualiza el texto del botón.
         */
        function setLoading(isLoading, text = '') {
            if (isLoading) {
                loadingSpinner.classList.remove('d-none');
                submitButtonText.textContent = text;
                submitButton.disabled = true;
            } else {
                loadingSpinner.classList.add('d-none');
                submitButtonText.textContent = text || (document.getElementById('productId').value ? 'Actualizar Producto' : 'Guardar Producto');
                submitButton.disabled = false;
            }
        }

        // Iniciar la aplicación al cargar la ventana
        window.onload = setupFirebase;
    </script>
</body>

</html>
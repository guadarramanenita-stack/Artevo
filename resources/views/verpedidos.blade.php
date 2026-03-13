<!DOCTYPE html>
<html lang="es">

<head>
    <title>Pedidos | Artevo</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Estilos de Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet"
        xintegrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
    <!-- Íconos Iconify (para los botones) -->
    <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
    <style>
        /* Paleta de Grises y Estilos Monocromáticos (Mismos que inventario.html) */
        :root {
            --primary-color: #555555; /* Gris oscuro */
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
            border: 1px solid var(--card-border);
        }

        /* Títulos y encabezados de la aplicación */
        .text-primary {
            color: var(--primary-color) !important;
        }

        .card-header.bg-white {
            background-color: white !important;
            border-bottom: 1px solid var(--card-border);
        }

        /* Botones de acción principal (simulando acciones, aunque solo hay 'Actualizar Estado') */
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            border-radius: 8px;
            transition: background-color 0.3s;
        }

        .btn-primary:hover {
            background-color: #333333; /* Gris más oscuro */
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
        
        /* Estilos específicos del Badge de Estado */
        .badge-status {
            font-weight: 600;
            padding: 0.4em 0.8em;
            border-radius: 15px;
            text-transform: uppercase;
        }

        .status-Nuevo {
            background-color: #4a7dff; /* Azul suave para Nuevo */
            color: white;
        }
        .status-Preparando {
            background-color: #ffc107; /* Amarillo para En Preparación */
            color: #212529;
        }
        .status-Enviado {
            background-color: #198754; /* Verde para Enviado */
            color: white;
        }
        .status-Entregado {
            background-color: #6c757d; /* Gris para Entregado */
            color: white;
        }
        .status-Cancelado {
            background-color: #dc3545; /* Rojo para Cancelado */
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
    </style>
</head>

<body>
    <!-- Encabezado simple -->
    <header class="container mb-5">
        <h1 class="text-center text-primary fw-bold">Gestión de Pedidos Artevo</h1>
        <p class="text-center text-muted">Panel de seguimiento y administración de órdenes de compra.</p>
        <hr>
    </header>

    <main class="container">
        <!-- Contenedor de la lista de pedidos -->
        <div class="card">
            <div class="card-header bg-white">
                <h4 class="card-title mb-0">Listado de Pedidos Recientes</h4>
                <small class="text-muted" id="userIdDisplay"></small>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover mb-0">
                        <thead>
                            <tr>
                                <th scope="col">ID Pedido</th>
                                <th scope="col">Cliente</th>
                                <th scope="col">Total</th>
                                <th scope="col">Fecha</th>
                                <th scope="col">Estado</th>
                                <th scope="col">Acciones</th>
                            </tr>
                        </thead>
                        <tbody id="ordersTableBody">
                            <!-- Filas de pedidos se insertarán aquí por JavaScript -->
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Cargando pedidos...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <!-- Modal para ver el detalle del pedido -->
    <div class="modal fade" id="orderDetailModal" tabindex="-1" aria-labelledby="orderDetailModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="orderDetailModalLabel">Detalles del Pedido <span id="modalOrderId" class="text-primary"></span></h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
          </div>
          <div class="modal-body">
            <div class="row">
                <div class="col-md-6">
                    <h6>Información del Cliente:</h6>
                    <p>
                        <strong>Nombre:</strong> <span id="modalCustomerName"></span><br>
                        <strong>Email:</strong> <span id="modalCustomerEmail"></span><br>
                        <strong>Dirección:</strong> <span id="modalCustomerAddress"></span>
                    </p>
                </div>
                <div class="col-md-6">
                    <h6>Detalles de la Orden:</h6>
                    <p>
                        <strong>Fecha:</strong> <span id="modalOrderDate"></span><br>
                        <strong>Total:</strong> <span id="modalOrderTotal" class="fw-bold"></span><br>
                        <strong>Estado Actual:</strong> <span id="modalOrderStatusBadge" class="badge badge-status"></span>
                    </p>
                </div>
            </div>
            <hr>
            <h6>Productos:</h6>
            <div class="table-responsive">
                <table class="table table-sm table-bordered">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>SKU</th>
                            <th>Cantidad</th>
                            <th>Precio Unitario</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody id="modalProductsTableBody">
                        <!-- Productos se insertarán aquí -->
                    </tbody>
                </table>
            </div>

            <hr>
            <h6>Actualizar Estado:</h6>
            <div class="d-flex align-items-center">
                <select class="form-select me-3" id="statusSelect">
                    <option value="Nuevo">Nuevo</option>
                    <option value="Preparando">Preparando</option>
                    <option value="Enviado">Enviado</option>
                    <option value="Entregado">Entregado</option>
                    <option value="Cancelado">Cancelado</option>
                </select>
                <button class="btn btn-primary" id="updateStatusButton">
                    <iconify-icon icon="line-md:uploading-loop" class="me-2 d-none" id="statusLoadingSpinner"></iconify-icon>
                    Actualizar
                </button>
            </div>
            <div id="statusUpdateMessage" class="mt-2 text-success d-none">Estado actualizado exitosamente.</div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Script de Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"
        xintegrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe"
        crossorigin="anonymous"></script>

    <!-- Script de Firebase y la Lógica de Pedidos -->
    <script type="module">
        // Importaciones de Firebase
        import { initializeApp } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-app.js";
        import { getAuth, signInAnonymously, signInWithCustomToken, onAuthStateChanged } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-auth.js";
        import { getFirestore, collection, onSnapshot, addDoc, doc, updateDoc, query, setLogLevel } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-firestore.js";

        // Establecer nivel de log de Firestore
        setLogLevel('debug');

        // Variables globales
        let db;
        let auth;
        let ordersCollectionRef;
        let currentUserId = null;
        let isAuthReady = false;

        // Referencias del DOM
        const ordersTableBody = document.getElementById('ordersTableBody');
        const userIdDisplay = document.getElementById('userIdDisplay');
        
        // Referencias del Modal
        const orderDetailModal = new bootstrap.Modal(document.getElementById('orderDetailModal'));
        const modalOrderId = document.getElementById('modalOrderId');
        const modalCustomerName = document.getElementById('modalCustomerName');
        const modalCustomerEmail = document.getElementById('modalCustomerEmail');
        const modalCustomerAddress = document.getElementById('modalCustomerAddress');
        const modalOrderDate = document.getElementById('modalOrderDate');
        const modalOrderTotal = document.getElementById('modalOrderTotal');
        const modalOrderStatusBadge = document.getElementById('modalOrderStatusBadge');
        const modalProductsTableBody = document.getElementById('modalProductsTableBody');
        const statusSelect = document.getElementById('statusSelect');
        const updateStatusButton = document.getElementById('updateStatusButton');
        const statusLoadingSpinner = document.getElementById('statusLoadingSpinner');
        const statusUpdateMessage = document.getElementById('statusUpdateMessage');
        
        // Estado del pedido actualmente abierto
        let currentEditingOrderId = null;

        /**
         * Inicializa Firebase y autentica al usuario.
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
                        currentUserId = crypto.randomUUID(); 
                    }
                    
                    if (initialAuthToken) {
                         await signInWithCustomToken(auth, initialAuthToken);
                    } else if (!auth.currentUser) {
                         await signInAnonymously(auth);
                    }
                    
                    currentUserId = auth.currentUser?.uid || currentUserId;
                    isAuthReady = true;

                    userIdDisplay.textContent = `ID de Usuario (para compartir): ${currentUserId}`;

                    // Definir la ruta de la colección: /artifacts/{appId}/users/{userId}/pedidos_artevo
                    // NOTA: Para un sistema multi-usuario, esto podría ir en /artifacts/{appId}/public/data/orders
                    // Pero por simplicidad y siguiendo el patrón del inventario, lo mantenemos privado al usuario por ahora.
                    const path = `artifacts/${appId}/users/${currentUserId}/pedidos_artevo`;
                    ordersCollectionRef = collection(db, path);

                    // Inicializar con datos de ejemplo si la colección está vacía
                    // Esto ayuda a que el usuario vea cómo funciona el sistema inmediatamente.
                    initializeExampleOrders(ordersCollectionRef);

                    // Una vez listo, iniciar la escucha en tiempo real
                    listenForOrders();
                });

            } catch (error) {
                console.error("Error al configurar Firebase:", error);
                ordersTableBody.innerHTML = `<tr><td colspan="6" class="text-center text-danger py-4">
                    Error de inicialización de Firebase: ${error.message}
                </td></tr>`;
            }
        }

        /**
         * Inicializa la colección con datos de ejemplo si está vacía.
         * En un entorno real, estos datos vendrían de la tienda (tienda.html).
         */
        async function initializeExampleOrders(ref) {
            try {
                const snapshot = await getDocs(query(ref));
                if (snapshot.empty) {
                    const exampleOrders = [
                        {
                            // Los pedidos en Firestore pueden tener IDs sencillos para el usuario final
                            orderId: 'ARTEVO-001', 
                            customerName: 'Ana García',
                            customerEmail: 'ana.garcia@mail.com',
                            customerAddress: 'Calle Falsa 123, Ciudad de México',
                            orderDate: new Date().toISOString(),
                            total: 125.50,
                            status: 'Nuevo',
                            products: [
                                { name: 'Pintura Acrílica Naranja', sku: 'PA-N-01', quantity: 1, unitPrice: 45.00 },
                                { name: 'Pincel de Seda Fino', sku: 'PS-F-05', quantity: 2, unitPrice: 20.25 },
                                { name: 'Lienzo 50x50', sku: 'LZ-50-50', quantity: 1, unitPrice: 40.00 }
                            ]
                        },
                        {
                            orderId: 'ARTEVO-002',
                            customerName: 'Roberto Gómez',
                            customerEmail: 'roberto.gomez@mail.com',
                            customerAddress: 'Avenida Siempre Viva 742, Monterrey',
                            orderDate: new Date(Date.now() - 86400000).toISOString(), // Ayer
                            total: 45.99,
                            status: 'Enviado',
                            products: [
                                { name: 'Set de Lápices de Colores (24u)', sku: 'SL-C-24', quantity: 1, unitPrice: 45.99 }
                            ]
                        }
                    ];

                    for (const order of exampleOrders) {
                        await addDoc(ref, order);
                    }
                    console.log("Pedidos de ejemplo inicializados.");
                }
            } catch (error) {
                console.error("Error al inicializar pedidos de ejemplo:", error);
            }
        }


        /**
         * Establece la escucha en tiempo real de la colección de pedidos.
         */
        function listenForOrders() {
            if (!ordersCollectionRef || !isAuthReady) {
                setTimeout(listenForOrders, 500);
                return;
            }

            // Usamos onSnapshot para recibir actualizaciones en tiempo real
            onSnapshot(query(ordersCollectionRef), (snapshot) => {
                const orders = [];
                snapshot.forEach(doc => {
                    const data = doc.data();
                    orders.push({
                        id: doc.id,
                        ...data,
                        // Formatear la fecha para visualización
                        displayDate: new Date(data.orderDate).toLocaleDateString('es-ES', { 
                            year: 'numeric', month: 'short', day: 'numeric' 
                        })
                    });
                });
                // Ordenar por fecha (más reciente primero, asumiendo que orderDate es ISOString)
                orders.sort((a, b) => new Date(b.orderDate) - new Date(a.orderDate)); 
                renderOrders(orders);
            }, (error) => {
                console.error("Error al escuchar pedidos:", error);
                ordersTableBody.innerHTML = `<tr><td colspan="6" class="text-center text-danger py-4">
                    Error al cargar datos de pedidos: ${error.message}
                </td></tr>`;
            });
        }
        
        /**
         * Renderiza la tabla de pedidos con los datos recibidos.
         * @param {Array<Object>} orders - Lista de pedidos.
         */
        function renderOrders(orders) {
            ordersTableBody.innerHTML = ''; 

            if (orders.length === 0) {
                ordersTableBody.innerHTML = `<tr><td colspan="6" class="text-center text-muted py-3">
                    No hay pedidos registrados.
                </td></tr>`;
                return;
            }

            orders.forEach(order => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td class="fw-bold text-primary">${order.orderId || order.id}</td>
                    <td>${order.customerName}</td>
                    <td>$${parseFloat(order.total).toFixed(2)}</td>
                    <td>${order.displayDate}</td>
                    <td>
                        <span class="badge badge-status status-${order.status.replace(/\s/g, '')}">${order.status}</span>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-outline-secondary me-2 view-btn" data-id="${order.id}" title="Ver Detalles">
                            <iconify-icon icon="line-md:clipboard-list"></iconify-icon> Ver
                        </button>
                    </td>
                `;
                ordersTableBody.appendChild(row);
            });

            // Asignar listeners a los nuevos botones
            document.querySelectorAll('.view-btn').forEach(button => {
                button.addEventListener('click', (e) => showOrderDetails(e.currentTarget.dataset.id, orders));
            });
        }
        
        /**
         * Muestra los detalles de un pedido en el modal.
         * @param {string} id - ID del documento de Firestore.
         * @param {Array<Object>} orders - Lista actual de pedidos.
         */
        function showOrderDetails(id, orders) {
            const order = orders.find(o => o.id === id);
            if (!order) return console.error("Pedido no encontrado.");
            
            currentEditingOrderId = id;
            
            // Llenar información del cliente y la orden
            modalOrderId.textContent = order.orderId || order.id;
            modalCustomerName.textContent = order.customerName;
            modalCustomerEmail.textContent = order.customerEmail;
            modalCustomerAddress.textContent = order.customerAddress;
            modalOrderDate.textContent = order.displayDate;
            modalOrderTotal.textContent = `$${parseFloat(order.total).toFixed(2)}`;
            
            // Llenar estado
            modalOrderStatusBadge.textContent = order.status;
            modalOrderStatusBadge.className = `badge badge-status status-${order.status.replace(/\s/g, '')}`;
            statusSelect.value = order.status;
            
            // Llenar tabla de productos
            modalProductsTableBody.innerHTML = '';
            order.products.forEach(product => {
                const row = document.createElement('tr');
                const subtotal = product.quantity * product.unitPrice;
                row.innerHTML = `
                    <td>${product.name}</td>
                    <td>${product.sku}</td>
                    <td>${product.quantity}</td>
                    <td>$${parseFloat(product.unitPrice).toFixed(2)}</td>
                    <td>$${parseFloat(subtotal).toFixed(2)}</td>
                `;
                modalProductsTableBody.appendChild(row);
            });
            
            // Resetear mensajes de estado
            statusUpdateMessage.classList.add('d-none');

            orderDetailModal.show();
        }

        /**
         * Actualiza el estado del pedido en Firestore.
         */
        updateStatusButton.addEventListener('click', async () => {
            if (!currentEditingOrderId || !ordersCollectionRef) return;
            
            const newStatus = statusSelect.value;
            
            // Mostrar spinner y deshabilitar botón
            updateStatusButton.disabled = true;
            statusLoadingSpinner.classList.remove('d-none');
            statusUpdateMessage.classList.add('d-none');

            try {
                const orderRef = doc(db, ordersCollectionRef.path, currentEditingOrderId);
                await updateDoc(orderRef, { 
                    status: newStatus,
                    statusUpdatedAt: Date.now() // Opcional: registrar cuándo se actualizó el estado
                });

                // Simular éxito y retroalimentación en el modal
                statusUpdateMessage.textContent = `Estado actualizado a '${newStatus}'`;
                statusUpdateMessage.classList.remove('d-none', 'text-danger');
                statusUpdateMessage.classList.add('text-success');

            } catch (error) {
                console.error("Error al actualizar el estado:", error);
                statusUpdateMessage.textContent = `Error: No se pudo actualizar el estado.`;
                statusUpdateMessage.classList.remove('d-none', 'text-success');
                statusUpdateMessage.classList.add('text-danger');
            } finally {
                // Ocultar spinner y habilitar botón
                updateStatusButton.disabled = false;
                statusLoadingSpinner.classList.add('d-none');
            }
        });


        // Iniciar la aplicación al cargar la ventana
        window.onload = setupFirebase;
    </script>
</body>

</html>

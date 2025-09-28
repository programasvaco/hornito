<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>El Hornito - Control de Pedidos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #f8b500;
            --secondary-color: #6d4c41;
            --accent-color: #d81b60;
            --light-color: #fff9c4;
            --dark-color: #4e342e;
        }
        
        body {
            background-color: #fff9f0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--dark-color);
        }
        
        .navbar {
            background-color: var(--secondary-color);
        }
        
        .navbar-brand {
            color: var(--primary-color) !important;
            font-weight: bold;
            font-size: 1.5rem;
        }
        
        .header {
            background: linear-gradient(rgba(109, 76, 65, 0.8), rgba(109, 76, 65, 0.8)), 
                        url('https://images.unsplash.com/photo-1555507036-ab794f27d2e9?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 80px 0;
            text-align: center;
        }
        
        .header h1 {
            font-size: 3rem;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }
        
        .card {
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            border: none;
            transition: transform 0.3s;
        }
        
        .card:hover {
            transform: translateY(-5px);
        }
        
        .card-header {
            background-color: var(--primary-color);
            color: var(--dark-color);
            font-weight: bold;
            border-radius: 10px 10px 0 0 !important;
        }
        
        .badge-pedido {
            background-color: #ff9800;
        }
        
        .badge-preparado {
            background-color: #2196f3;
        }
        
        .badge-decorado {
            background-color: #9c27b0;
        }
        
        .badge-en-entrega {
            background-color: #ff5722;
        }
        
        .badge-entregado {
            background-color: #4caf50;
        }
        
        .order-card {
            border-left: 5px solid var(--primary-color);
        }
        
        .filters {
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        
        .stats-card {
            text-align: center;
            padding: 15px;
            border-radius: 10px;
            color: white;
            margin-bottom: 20px;
        }
        
        .stats-card.total {
            background-color: var(--secondary-color);
        }
        
        .stats-card.pendientes {
            background-color: #ff9800;
        }
        
        .stats-card.preparados {
            background-color: #2196f3;
        }
        
        .stats-card.entregados {
            background-color: #4caf50;
        }
        
        .footer {
            background-color: var(--secondary-color);
            color: white;
            padding: 30px 0;
            margin-top: 50px;
        }
        
        .order-actions button {
            margin-right: 5px;
            margin-bottom: 5px;
        }
        
        @media (max-width: 768px) {
            .header h1 {
                font-size: 2rem;
            }
            
            .order-actions button {
                width: 100%;
                margin-right: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-birthday-cake me-2"></i>El Hornito
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#">Pedidos del Día</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Todos los Pedidos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Clientes</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Productos</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Header -->
    <div class="header">
        <div class="container">
            <h1>Control de Pedidos</h1>
            <p class="lead">Gestiona los pedidos de pastelería para el día de hoy</p>
            <div class="mt-4">
                <button class="btn btn-warning btn-lg me-2">
                    <i class="fas fa-plus me-2"></i>Nuevo Pedido
                </button>
                <button class="btn btn-outline-light btn-lg">
                    <i class="fas fa-sync-alt me-2"></i>Actualizar
                </button>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container my-5">
        <!-- Fecha y Estadísticas -->
        <div class="row mb-4">
            <div class="col-md-6">
                <h2 id="current-date">Pedidos para hoy, 15 de junio de 2023</h2>
            </div>
            <div class="col-md-6 text-md-end">
                <div class="btn-group">
                    <button class="btn btn-outline-secondary active">Hoy</button>
                    <button class="btn btn-outline-secondary">Mañana</button>
                    <button class="btn btn-outline-secondary">Próximos 7 días</button>
                </div>
            </div>
        </div>

        <!-- Estadísticas -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="stats-card total">
                    <h3 id="total-orders">12</h3>
                    <p>Total Pedidos</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card pendientes">
                    <h3 id="pending-orders">5</h3>
                    <p>Pendientes</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card preparados">
                    <h3 id="prepared-orders">4</h3>
                    <p>Preparados</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card entregados">
                    <h3 id="delivered-orders">3</h3>
                    <p>Entregados</p>
                </div>
            </div>
        </div>

        <!-- Filtros -->
        <div class="filters">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label for="status-filter" class="form-label">Filtrar por Estado</label>
                    <select class="form-select" id="status-filter">
                        <option value="all">Todos los estados</option>
                        <option value="Pedido">Pedido</option>
                        <option value="Preparado">Preparado</option>
                        <option value="Decorado">Decorado</option>
                        <option value="En Entrega">En Entrega</option>
                        <option value="Entregado">Entregado</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="time-filter" class="form-label">Filtrar por Hora</label>
                    <select class="form-select" id="time-filter">
                        <option value="all">Todas las horas</option>
                        <option value="morning">Mañana (8:00 - 12:00)</option>
                        <option value="afternoon">Tarde (12:00 - 18:00)</option>
                        <option value="evening">Noche (18:00 - 22:00)</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="search" class="form-label">Buscar Pedido</label>
                    <div class="input-group">
                        <input type="text" class="form-control" id="search" placeholder="Buscar por cliente, descripción...">
                        <button class="btn btn-outline-secondary" type="button">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Lista de Pedidos -->
        <div class="row" id="orders-container">
            <!-- Los pedidos se cargarán aquí dinámicamente -->
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5><i class="fas fa-birthday-cake me-2"></i>El Hornito</h5>
                    <p>Pastelería artesanal con los mejores ingredientes y sabores únicos.</p>
                </div>
                <div class="col-md-3">
                    <h5>Contacto</h5>
                    <p><i class="fas fa-phone me-2"></i> (123) 456-7890</p>
                    <p><i class="fas fa-envelope me-2"></i> info@elhornito.com</p>
                </div>
                <div class="col-md-3">
                    <h5>Horario</h5>
                    <p>Lunes a Sábado: 8:00 - 20:00</p>
                    <p>Domingo: 9:00 - 15:00</p>
                </div>
            </div>
            <hr>
            <div class="text-center">
                <p>&copy; 2023 El Hornito. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

    <!-- Modal para detalles del pedido -->
    <div class="modal fade" id="orderModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detalles del Pedido</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="order-details">
                    <!-- Los detalles del pedido se cargarán aquí -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-primary">Imprimir</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Datos de ejemplo para simular los pedidos
        const sampleOrders = [
            {
                id: 1,
                cliente: "María González",
                celCliente: "123-456-7890",
                fechaEntrega: "2023-06-15",
                horaEntrega: "10:30",
                descripcionPedido: "Pastel de chocolate con fresas, tamaño mediano",
                extras: "Incluir mensaje: Feliz Cumpleaños Ana",
                direccionEntrega: "Av. Principal #123, Col. Centro",
                estado: "Pedido"
            },
            {
                id: 2,
                cliente: "Carlos López",
                celCliente: "098-765-4321",
                fechaEntrega: "2023-06-15",
                horaEntrega: "14:00",
                descripcionPedido: "Tarta de manzana, tamaño grande",
                extras: "Sin azúcar añadida",
                direccionEntrega: "Calle Secundaria #456, Col. Norte",
                estado: "Preparado"
            },
            {
                id: 3,
                cliente: "Ana Rodríguez",
                celCliente: "555-123-4567",
                fechaEntrega: "2023-06-15",
                horaEntrega: "16:30",
                descripcionPedido: "Cheesecake de fresa, tamaño pequeño",
                extras: "Decoración especial con fresas frescas",
                direccionEntrega: "Privada Jardín #789, Col. Sur",
                estado: "Decorado"
            },
            {
                id: 4,
                cliente: "Roberto Sánchez",
                celCliente: "444-567-8901",
                fechaEntrega: "2023-06-15",
                horaEntrega: "11:00",
                descripcionPedido: "Pastel de tres leches, tamaño mediano",
                extras: "Incluir velas de cumpleaños",
                direccionEntrega: "Boulevard Central #321, Col. Este",
                estado: "En Entrega"
            },
            {
                id: 5,
                cliente: "Laura Martínez",
                celCliente: "333-222-1111",
                fechaEntrega: "2023-06-15",
                horaEntrega: "09:00",
                descripcionPedido: "Pan dulce variado (docena)",
                extras: "Incluir conchas y cuernitos",
                direccionEntrega: "Callejón Flores #654, Col. Oeste",
                estado: "Entregado"
            }
        ];

        // Función para formatear la fecha
        function formatDate(dateString) {
            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            const date = new Date(dateString);
            return date.toLocaleDateString('es-ES', options);
        }

        // Función para obtener la clase CSS según el estado
        function getStatusClass(estado) {
            switch(estado) {
                case 'Pedido': return 'badge-pedido';
                case 'Preparado': return 'badge-preparado';
                case 'Decorado': return 'badge-decorado';
                case 'En Entrega': return 'badge-en-entrega';
                case 'Entregado': return 'badge-entregado';
                default: return 'badge-secondary';
            }
        }

        // Función para renderizar los pedidos
        function renderOrders(orders) {
            const container = document.getElementById('orders-container');
            container.innerHTML = '';

            if (orders.length === 0) {
                container.innerHTML = `
                    <div class="col-12 text-center py-5">
                        <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                        <h4 class="text-muted">No hay pedidos para mostrar</h4>
                        <p class="text-muted">No se encontraron pedidos con los filtros aplicados.</p>
                    </div>
                `;
                return;
            }

            orders.forEach(order => {
                const orderCard = document.createElement('div');
                orderCard.className = 'col-md-6 col-lg-4';
                orderCard.innerHTML = `
                    <div class="card order-card h-100">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <span>Pedido #${order.id}</span>
                            <span class="badge ${getStatusClass(order.estado)}">${order.estado}</span>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">${order.cliente}</h5>
                            <p class="card-text"><strong>Hora entrega:</strong> ${order.horaEntrega}</p>
                            <p class="card-text"><strong>Descripción:</strong> ${order.descripcionPedido}</p>
                            <p class="card-text"><strong>Dirección:</strong> ${order.direccionEntrega}</p>
                            <div class="order-actions mt-3">
                                <button class="btn btn-sm btn-outline-primary view-order" data-id="${order.id}">
                                    <i class="fas fa-eye me-1"></i>Ver
                                </button>
                                <button class="btn btn-sm btn-outline-success update-status" data-id="${order.id}">
                                    <i class="fas fa-sync-alt me-1"></i>Actualizar
                                </button>
                                <button class="btn btn-sm btn-outline-info call-client" data-phone="${order.celCliente}">
                                    <i class="fas fa-phone me-1"></i>Llamar
                                </button>
                            </div>
                        </div>
                    </div>
                `;
                container.appendChild(orderCard);
            });

            // Agregar event listeners a los botones
            document.querySelectorAll('.view-order').forEach(button => {
                button.addEventListener('click', function() {
                    const orderId = this.getAttribute('data-id');
                    viewOrderDetails(orderId);
                });
            });

            document.querySelectorAll('.call-client').forEach(button => {
                button.addEventListener('click', function() {
                    const phone = this.getAttribute('data-phone');
                    alert(`Llamando a: ${phone}`);
                });
            });
        }

        // Función para ver detalles del pedido
        function viewOrderDetails(orderId) {
            const order = sampleOrders.find(o => o.id == orderId);
            if (order) {
                const modalBody = document.getElementById('order-details');
                modalBody.innerHTML = `
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Cliente:</strong> ${order.cliente}</p>
                            <p><strong>Teléfono:</strong> ${order.celCliente}</p>
                            <p><strong>Fecha de entrega:</strong> ${formatDate(order.fechaEntrega)}</p>
                            <p><strong>Hora de entrega:</strong> ${order.horaEntrega}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Estado:</strong> <span class="badge ${getStatusClass(order.estado)}">${order.estado}</span></p>
                            <p><strong>Dirección de entrega:</strong> ${order.direccionEntrega}</p>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-12">
                            <p><strong>Descripción del pedido:</strong></p>
                            <p>${order.descripcionPedido}</p>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-12">
                            <p><strong>Extras/Instrucciones especiales:</strong></p>
                            <p>${order.extras || 'Ninguna'}</p>
                        </div>
                    </div>
                `;
                
                const modal = new bootstrap.Modal(document.getElementById('orderModal'));
                modal.show();
            }
        }

        // Función para filtrar pedidos
        function filterOrders() {
            const statusFilter = document.getElementById('status-filter').value;
            const timeFilter = document.getElementById('time-filter').value;
            const searchTerm = document.getElementById('search').value.toLowerCase();

            let filteredOrders = sampleOrders;

            // Filtrar por estado
            if (statusFilter !== 'all') {
                filteredOrders = filteredOrders.filter(order => order.estado === statusFilter);
            }

            // Filtrar por hora
            if (timeFilter !== 'all') {
                filteredOrders = filteredOrders.filter(order => {
                    const hour = parseInt(order.horaEntrega.split(':')[0]);
                    if (timeFilter === 'morning') return hour >= 8 && hour < 12;
                    if (timeFilter === 'afternoon') return hour >= 12 && hour < 18;
                    if (timeFilter === 'evening') return hour >= 18 && hour < 22;
                    return true;
                });
            }

            // Filtrar por término de búsqueda
            if (searchTerm) {
                filteredOrders = filteredOrders.filter(order => 
                    order.cliente.toLowerCase().includes(searchTerm) || 
                    order.descripcionPedido.toLowerCase().includes(searchTerm) ||
                    order.direccionEntrega.toLowerCase().includes(searchTerm)
                );
            }

            renderOrders(filteredOrders);
            updateStats(filteredOrders);
        }

        // Función para actualizar estadísticas
        function updateStats(orders) {
            document.getElementById('total-orders').textContent = orders.length;
            document.getElementById('pending-orders').textContent = 
                orders.filter(o => o.estado === 'Pedido').length;
            document.getElementById('prepared-orders').textContent = 
                orders.filter(o => o.estado === 'Preparado' || o.estado === 'Decorado').length;
            document.getElementById('delivered-orders').textContent = 
                orders.filter(o => o.estado === 'Entregado').length;
        }

        // Inicialización cuando se carga la página
        document.addEventListener('DOMContentLoaded', function() {
            // Establecer fecha actual
            const today = new Date();
            document.getElementById('current-date').textContent = 
                `Pedidos para hoy, ${formatDate(today)}`;

            // Renderizar pedidos iniciales
            renderOrders(sampleOrders);
            updateStats(sampleOrders);

            // Agregar event listeners a los filtros
            document.getElementById('status-filter').addEventListener('change', filterOrders);
            document.getElementById('time-filter').addEventListener('change', filterOrders);
            document.getElementById('search').addEventListener('input', filterOrders);
        });
    </script>
</body>
</html>
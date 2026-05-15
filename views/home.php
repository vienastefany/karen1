<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurante - KV</title>
    <link rel="stylesheet" href="../assets/css/home.css">
</head>
<body>

    <!-- Navegación -->
    <!-- Navegación -->
<header>
    <nav class="navbar">
        <div class="logo">Sabor Local</div>
        <ul class="nav-links">
            <li><a href="#inicio">Inicio</a></li>
            <li><a href="#menu">Menú</a></li>
            <li><a href="#contacto">Contacto</a></li>
            <li>
                <a href="login.php" class="btn-admin">
                    Iniciar Sesión
                </a>
            </li>

        </ul>

    </nav>
</header>

    <!-- Héroe / Inicio -->
    <section id="inicio" class="hero">
        <div class="hero-content">
            <h1>Comida deliciosa a un clic de distancia</h1>
            <p>Explora nuestro menú y haz tu pedido en segundos.</p>
            <a href="#menu" class="btn-primary">Ver Menú</a>
        </div>
    </section>

    <!-- Información y Horarios -->
    <section class="info-section">
        <div class="info-card">
            <h3> Horarios de Atención</h3>
            <p>Lunes a Viernes: 12:00 PM - 10:00 PM</p>
            <p>Sábados y Domingos: 12:00 PM - 11:30 PM</p>
        </div>
        <div class="info-card">
            <h3> Ubicación</h3>
            <p>Av. Principal 123, Centro de la Ciudad</p>
            <p>Pucallpa, Perú</p>
        </div>
    </section>

    <!-- Catálogo de Menú -->
    <section id="menu" class="menu-section">
        <h2>Nuestro Menú</h2>
        
        <!-- Filtros por Categoría -->
        <div class="category-filters">
            <button class="filter-btn active" onclick="filterMenu('todos')">Todos</button>
            <button class="filter-btn" onclick="filterMenu('hamburguesas')">Hamburguesas</button>
            <button class="filter-btn" onclick="filterMenu('pizzas')">Pizzas</button>
            <button class="filter-btn" onclick="filterMenu('combos')">Combos</button>
            <button class="filter-btn" onclick="filterMenu('bebidas')">Bebidas</button>
        </div>

        <!-- Rejilla de Productos -->
        <div class="menu-grid">
            <!-- Producto 1 -->
            <div class="menu-item" data-category="hamburguesas">
                <img src="../imgs/hamburguesa.jpg" alt="Hamburguesa Classic">
                <div class="item-info">
                    <h3>Hamburguesa Classic</h3>
                    <p>Carne de res, queso cheddar, lechuga, tomate y salsa especial.</p>
                    <div class="item-footer">
                        <span class="price">S/ 18.00</span>
                        <button class="btn-order" onclick="openOrderModal('Hamburguesa Classic', 18.00)">Pedir</button>
                    </div>
                </div>
            </div>

            <!-- Producto 2 -->
            <div class="menu-item" data-category="pizzas">
                <img src="../imgs/pizza.jpg" alt="Pizza Pepperoni">
                <div class="item-info">
                    <h3>Pizza Pepperoni</h3>
                    <p>Salsa de tomate, queso mozzarella abundante y pepperoni crujiente.</p>
                    <div class="item-footer">
                        <span class="price">S/ 25.00</span>
                        <button class="btn-order" onclick="openOrderModal('Pizza Pepperoni', 25.00)">Pedir</button>
                    </div>
                </div>
            </div>

            <!-- Producto 3 -->
            <div class="menu-item" data-category="combos">
                <img src="../imgs/combo.jpg" alt="Combo Familiar">
                <div class="item-info">
                    <h3>Combo Familiar</h3>
                    <p>2 Hamburguesas, 1 porción de papas familiares y 2 bebidas.</p>
                    <div class="item-footer">
                        <span class="price">S/ 45.00</span>
                        <button class="btn-order" onclick="openOrderModal('Combo Familiar', 45.00)">Pedir</button>
                    </div>
                </div>
            </div>

            <!-- Producto 4 -->
            <div class="menu-item" data-category="bebidas">
                <img src="../imgs/gaseosa.jpg" alt="Gaseosa 500ml">
                <div class="item-info">
                    <h3>Gaseosa 500ml</h3>
                    <p>Bebida helada a elección para acompañar tus comidas.</p>
                    <div class="item-footer">
                        <span class="price">S/ 5.00</span>
                        <button class="btn-order" onclick="openOrderModal('Gaseosa 500ml', 5.00)">Pedir</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Modal de Formulario de Pedido -->
    <div id="orderModal" class="modal">
        <div class="modal-content">
            <span class="close-modal" onclick="closeOrderModal()">&times;</span>
            <h2>Formulario de Pedido</h2>
            <form id="orderForm" onsubmit="submitOrder(event)">
                
                <label for="customerName">Nombre Completo:</label>
                <input type="text" id="customerName" required placeholder="Ej. Juan Pérez">

                <label for="customerPhone">Teléfono / Celular:</label>
                <input type="tel" id="customerPhone" required placeholder="Ej. 987654321">

                <label for="customerAddress">Dirección de Entrega:</label>
                <input type="text" id="customerAddress" required placeholder="Ej. Jr. Las Flores 456">

                <label for="selectedProduct">Producto Seleccionado:</label>
                <input type="text" id="selectedProduct" readonly>

                <div class="form-row">
                    <div>
                        <label for="quantity">Cantidad:</label>
                        <input type="number" id="quantity" value="1" min="1" required onchange="updateTotal()">
                    </div>
                    <div>
                        <label for="deliveryMethod">Forma de Entrega:</label>
                        <select id="deliveryMethod" required>
                            <option value="delivery">Delivery</option>
                            <option value="pickup">Retiro en Local</option>
                        </select>
                    </div>
                </div>

                <label for="observations">Observaciones / Notas:</label>
                <textarea id="observations" rows="3" placeholder="Sin cebolla, salsas aparte, etc."></textarea>

                <div class="total-display">
                    Total a pagar: <span id="totalPrice">S/ 0.00</span>
                </div>

                <button type="submit" class="btn-submit">Confirmar Pedido</button>
            </form>
        </div>
    </div>

    <!-- Pie de página -->
    <footer>
        <p>&copy; 2026 Sabor Local - Sistema de Gestión de Restaurante.</p>
    </footer>

    <script src="script.js"></script>
</body>
</html>

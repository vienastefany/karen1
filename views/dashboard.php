<?php
session_start();

if(!isset($_SESSION['id_usuario'])){
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Restaurante</title>

    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>

<body>

<header class="topbar">

    <h2>Sabor Local</h2>

    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="clientes.php">Clientes</a>
        <a href="productos.php">Productos</a>
        <a href="pedidos.php">Pedidos</a>
        <a href="pagos.php">Pagos</a>
        <a href="logout.php">Cerrar sesión</a>
    </nav>

</header>

<main class="contenedor">

    <section class="encabezado-pagina">

        <div>
            <h1>Panel principal</h1>
            <p>Resumen general del sistema del restaurante.</p>
        </div>

    </section>

    <section class="cards-resumen">

        <article>
            <span>Clientes registrados</span>
            <strong>25</strong>
        </article>

        <article>
            <span>Productos</span>
            <strong>18</strong>
        </article>

        <article>
            <span>Pedidos pendientes</span>
            <strong>7</strong>
        </article>

        <article>
            <span>Pedidos entregados</span>
            <strong>42</strong>
        </article>

        <article>
            <span>Pagos recibidos</span>
            <strong>S/ 2,350.00</strong>
        </article>

    </section>

    <section class="panel">

        <div class="panel-header">

            <h2>Últimos pedidos</h2>

            <a class="btn" href="#">
                Nuevo pedido
            </a>

        </div>

        <div class="tabla-responsive">

            <table>

                <thead>
                    <tr>
                        <th>Cliente</th>
                        <th>Producto</th>
                        <th>Total</th>
                        <th>Estado</th>
                        <th>Fecha</th>
                    </tr>
                </thead>

                <tbody>

                    <tr>
                        <td>Karen</td>
                        <td>Pizza Pepperoni</td>
                        <td>S/ 25.00</td>
                        <td>
                            <span class="badge warning">
                                Pendiente
                            </span>
                        </td>
                        <td>15/05/2026</td>
                    </tr>

                    <tr>
                        <td>Carlos</td>
                        <td>Hamburguesa Classic</td>
                        <td>S/ 18.00</td>
                        <td>
                            <span class="badge primary">
                                En preparación
                            </span>
                        </td>
                        <td>15/05/2026</td>
                    </tr>

                    <tr>
                        <td>María</td>
                        <td>Combo Familiar</td>
                        <td>S/ 45.00</td>
                        <td>
                            <span class="badge success">
                                Entregado
                            </span>
                        </td>
                        <td>14/05/2026</td>
                    </tr>

                </tbody>

            </table>

        </div>

    </section>

</main>

</body>
</html>
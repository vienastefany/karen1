<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
if(!isset($_SESSION['id_usuario'])){
    header('Location: login.php');
    exit;
}
require_once __DIR__ . '/helpers.php';
$paginaActual = basename($_SERVER['PHP_SELF']);
function navActivo(string $pagina, string $actual): string{
    return $pagina === $actual ? 'class="activo"' : '';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Sabor Local">
    <meta name="robots" content="noindex,nofollow">
    <meta name="description" content="Sistema de gestión para restaurante Sabor Local">
    <link rel="stylesheet" href="../assets/css/dashboard.css">
    <title>Sabor Local - Sistema de Gestión</title>
</head>
<body>
<header class="topbar">
    <section class="lineaSupe">
        <a class="logo" href="dashboard.php">
            <span>Sabor Local</span>
        </a>
        <div class="usuario-box">
            <span><?= e($_SESSION['usuario'] ?? 'Usuario') ?></span>
            <small><?= e($_SESSION['rol'] ?? 'Sistema') ?></small>
            <a class="btn-salir" href="logout.php">Cerrar sesión</a>
        </div>
    </section>
    <section class="lineaInfe">
        <nav>
            <ul>
                <li><a <?= navActivo('dashboard.php', $paginaActual) ?> href="dashboard.php">Dashboard</a></li>
                <li><a <?= navActivo('clienteView.php', $paginaActual) ?> href="clienteView.php">Clientes</a></li>
                <li><a <?= navActivo('productoView.php', $paginaActual) ?> href="productoView.php">Productos</a></li>
                <li><a <?= navActivo('pedidoView.php', $paginaActual) ?> href="pedidoView.php">Pedidos</a></li>
                <li><a <?= navActivo('pagoView.php', $paginaActual) ?> href="pagoView.php">Pagos</a></li>
                <li><a <?= navActivo('reporteView.php', $paginaActual) ?> href="reporteView.php">Reportes</a></li>
            </ul>
        </nav>
    </section>
</header>
<main class="contenedor">
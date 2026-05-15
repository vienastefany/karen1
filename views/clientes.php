<?php
require_once __DIR__ . '/auth_guard.php';
require_once __DIR__ . '/../controllers/ClienteController.php';
require_once __DIR__ . '/helpers.php';

$controller = new ClienteController();
$mensaje = '';
$tipoMensaje = '';
$editar = null;

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $accion = $_POST['accion'] ?? 'guardar';
    $respuesta = $accion === 'eliminar'
        ? $controller->eliminar((int)($_POST['id_cliente'] ?? 0))
        : $controller->guardar($_POST);
    $mensaje = $respuesta['mensaje'];
    $tipoMensaje = $respuesta['ok'] ? 'exito' : 'error';
}

if(isset($_GET['editar'])){
    $editar = $controller->obtener((int)$_GET['editar']);
}

$clientes = $controller->listar();
include __DIR__ . '/header.php';
?>

<section class="encabezado-pagina">
    <div>
        <h1>Clientes</h1>
        <p>Registre y mantenga los datos de los clientes del restaurante.</p>
    </div>
</section>

<?php if($mensaje): ?>
    <div class="mensaje <?= $tipoMensaje ?>"><?= e($mensaje) ?></div>
<?php endif; ?>

<section class="grid-dos-columnas">
    <form class="panel formulario" method="post">
        <input type="hidden" name="id_cliente" value="<?= e($editar['id_cliente'] ?? '') ?>">
        <h2><?= $editar ? 'Editar cliente' : 'Nuevo cliente' ?></h2>
        <div class="form-grid">
            <label>Nombres
                <input type="text" name="nombre" value="<?= e($editar['nombre'] ?? '') ?>" required>
            </label>
            <label>Teléfono
                <input type="text" name="telefono" value="<?= e($editar['telefono'] ?? '') ?>" required>
            </label>
            <label>Correo
                <input type="email" name="correo" value="<?= e($editar['correo'] ?? '') ?>">
            </label>
            <label>Estado
                <select name="estado">
                    <option value="1" <?= selectedOption($editar['estado'] ?? '1', '1') ?>>Activo</option>
                    <option value="0" <?= selectedOption($editar['estado'] ?? '', '0') ?>>Inactivo</option>
                </select>
            </label>
            <label class="span-2">Dirección
                <textarea name="direccion" rows="3"><?= e($editar['direccion'] ?? '') ?></textarea>
            </label>
        </div>
        <div class="acciones-form">
            <button class="btn" type="submit">Guardar</button>
            <a class="btn secundario" href="clienteView.php">Limpiar</a>
        </div>
    </form>

    <section class="panel">
        <div class="panel-header">
            <h2>Listado de Clientes</h2>
        </div>
        <div class="buscador-tabla">
            <label class="buscador-tabla__campo">
                <span>Buscar</span>
                <input type="search" class="js-buscador-tabla" placeholder="Buscar por nombre, teléfono, correo...">
            </label>
            <small class="js-buscador-contador">Mostrando <strong><?= count($clientes) ?></strong> registros</small>
        </div>
        <div class="tabla-responsive">
            <table class="tabla-datos">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Cliente</th>
                        <th>Teléfono</th>
                        <th>Correo</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                <?php if(empty($clientes)): ?>
                    <tr>
                        <td colspan="6" class="sin-datos">No hay clientes registrados.</td>
                    </tr>
                <?php else: foreach($clientes as $cliente): ?>
                    <tr>
                        <td><?= e($cliente['id_cliente']) ?></td>
                        <td>
                            <?= e($cliente['nombre']) ?>
                            <?php if(!empty($cliente['dni'])): ?>
                                <br><small>DNI: <?= e($cliente['dni']) ?></small>
                            <?php endif; ?>
                        </td>
                        <td><?= e($cliente['telefono'] ?? '---') ?></td>
                        <td><?= e($cliente['correo'] ?? '---') ?></td>
                        <td>
                            <span class="<?= $cliente['estado'] == 1 ? 'badge success' : 'badge danger' ?>">
                                <?= $cliente['estado'] == 1 ? 'Activo' : 'Inactivo' ?>
                            </span>
                        </td>
                        <td class="acciones-tabla">
                            <a class="btn-mini" href="?editar=<?= e($cliente['id_cliente']) ?>">Editar</a>
                            <form method="post" class="form-inline form-eliminar" onsubmit="return confirm('¿Eliminar este cliente?');">
                                <input type="hidden" name="accion" value="eliminar">
                                <input type="hidden" name="id_cliente" value="<?= e($cliente['id_cliente']) ?>">
                                <button class="btn-mini danger" type="submit">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</section>

<?php include __DIR__ . '/footer.php'; ?>
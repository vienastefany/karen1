<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Restaurante</title>
    <link rel="stylesheet" href="../assets/css/login.css">
</head>
<body>
    <main>
        <div class="caja">
            <form action="" method="post">
                <h1>Registro de Usuario</h1>
                <?php
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    require_once '../controllers/AuthController.php';
                    $auth = new AuthController();
                    // Assume register method
                    if ($auth->register($_POST)) {
                        echo '<p>Usuario registrado exitosamente.</p>';
                    } else {
                        echo '<p>Error en el registro.</p>';
                    }
                }
                ?>
                <label for="usuario">Usuario</label>
                <input type="text" name="usuario" required>
                <label for="contraseña">Contraseña</label>
                <input type="password" name="contraseña" required>
                <label for="rol">Rol</label>
                <select name="rol">
                    <option value="Recepcion">Recepcion</option>
                    <option value="Admin">Admin</option>
                </select>
                <button type="submit">Registrar</button>
            </form>
            <a href="login.php">Volver al login</a>
        </div>
    </main>
</body>
</html>
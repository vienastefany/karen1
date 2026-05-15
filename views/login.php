<?php
session_start();

require_once __DIR__ . '/../controllers/AuthController.php';

$mensaje = '';

if(isset($_SESSION['id_usuario'])){
    header('Location: dashboard.php');
    exit;
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $usuario = trim($_POST['txtUser'] ?? '');
    $clave = trim($_POST['txtPass'] ?? '');

    if($usuario === '' || $clave === ''){

        $mensaje = 'Complete todos los campos.';

    }else{

        $auth = new AuthController();

        if($auth->login($usuario, $clave)){

            header('Location: dashboard.php');
            exit;
        }

        $mensaje = 'Usuario o clave incorrectos.';
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="bc tech">
    <meta name="robots" content="noindex,nofollow">
    <meta name="description" content="Login del sistema restaurante">

    <link rel="icon" href="../imagenes/icono.ico">
    <link rel="stylesheet" href="../assets/css/login.css">

    <title>Login Restaurante</title>
</head>

<body>

<main>

    <div class="caja">

        <form action="" method="post" id="frmLogin">

            <img src="../imgs/iconoInsti.png" alt="logo institucional">

            <h1>Acceso al sistema</h1>

            <p>Ingrese sus credenciales</p>

            <?php if($mensaje !== ''): ?>

                <div class="alerta-login">
                    <?= htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8') ?>
                </div>

            <?php endif; ?>

            <label for="txtUser">Usuario</label>

            <input 
                type="text"
                name="txtUser"
                id="txtUser"
                placeholder="Ejem Karen"
                value="<?= htmlspecialchars($_POST['txtUser'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
            >

            <label for="txtPass">Clave</label>

            <input 
                type="password"
                name="txtPass"
                id="txtPass"
                placeholder="Ingrese su clave"
            >

            <div class="links">

                <div class="chkMostrar">
                    <input type="checkbox" name="chk" id="chk">
                    <label for="chk">Mostrar contraseña</label>
                </div>

                <a href="register.php">Registrarse</a>
                <a href="home.php">Volver al inicio</a>

            </div>

            <div class="buttons">
                <button type="submit" id="btnPrimary">Ingresar</button>
                <button type="reset" id="btnSecondary">Cancelar</button>
            </div>

        </form>

    </div>

</main>

</body>
</html>
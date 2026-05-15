<?php

require_once __DIR__ . '/../model/Usuario.php';

class AuthController{

    public function login(string $usuario, string $clave): bool{

        $usuarioModel = new Usuario();

        $usuarioDB = $usuarioModel->login($usuario, $clave);

        if($usuarioDB){

            $_SESSION['id_usuario'] = $usuarioDB['id_usuario'];
            $_SESSION['usuario'] = $usuarioDB['usuario'];
            $_SESSION['rol'] = $usuarioDB['rol'];

            return true;
        }

        return false;
    }
}
?>
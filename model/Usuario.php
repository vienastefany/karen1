<?php

require_once __DIR__ . '/../config/Database.php';

class Usuario{

    private PDO $pdo;

    public function __construct(){
        $database = new Database();
        $this->pdo = $database->conectar();
    }

    public function login(string $correo, string $clave): ?array{

        $sql = "SELECT * FROM usuarios
                WHERE correo = :correo
                AND estado = 1
                LIMIT 1";

        $sql_prepare = $this->pdo->prepare($sql);

        $sql_prepare->execute([
            'correo' => $correo
        ]);

        $usuarioDB = $sql_prepare->fetch();

        if(!$usuarioDB){
            return null;
        }

        // Texto plano
        if($clave === $usuarioDB['contraseña']){
            return $usuarioDB;
        }

        return null;
    }

    public function registrar(array $data): bool{

        $sql = "INSERT INTO usuarios(correo, usuario, contraseña, rol, estado)
                VALUES(:correo, :usuario, :contraseña, :rol, :estado)";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            'correo' => $data['correo'],
            'usuario' => $data['usuario'],
            'contraseña' => $data['contraseña'],
            'rol' => $data['rol'] ?? 'Recepcion',
            'estado' => $data['estado'] ?? 1
        ]);
    }
}
?>
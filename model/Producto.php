<?php
require_once __DIR__ . '/../config/Database.php';

class Producto{

    private PDO $pdo;

    public function __construct(){
        $database = new Database();
        $this->pdo = $database->conectar();
    }

    public function listar(){

        $sql = "SELECT * FROM productos WHERE estado = 1";

        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll();
    }

    public function contar(){

        $sql = "SELECT COUNT(*) total FROM productos WHERE estado = 1";

        return $this->pdo->query($sql)->fetch()['total'];
    }
}
?>
<?php
require_once __DIR__ . '/../config/Database.php';

class Pago{

    private PDO $pdo;

    public function __construct(){
        $database = new Database();
        $this->pdo = $database->conectar();
    }

    public function totalPagado(){

        $sql = "SELECT SUM(monto) total FROM pagos";

        $resultado = $this->pdo->query($sql)->fetch();

        return $resultado['total'] ?? 0;
    }
}
?>
<?php
require_once __DIR__ . '/../config/Database.php';

class Pedido{

    private PDO $pdo;

    public function __construct(){
        $database = new Database();
        $this->pdo = $database->conectar();
    }

    public function listar(){

        $sql = "SELECT p.*, c.nombre cliente, pr.nombre producto
                FROM pedidos p
                INNER JOIN clientes c ON p.id_cliente = c.id_cliente
                INNER JOIN productos pr ON p.id_producto = pr.id_producto
                ORDER BY p.fecha DESC";

        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll();
    }

    public function contarPorEstado($estado){

        $sql = "SELECT COUNT(*) total
                FROM pedidos
                WHERE estado = :estado";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'estado' => $estado
        ]);

        return $stmt->fetch()['total'];
    }
}
?>
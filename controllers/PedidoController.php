<?php
require_once __DIR__ . '/../model/Pedido.php';

class PedidoController{

    private Pedido $model;

    public function __construct(){
        $this->model = new Pedido();
    }

    public function listar(){
        return $this->model->listar();
    }

    public function contarPorEstado($estado){
        return $this->model->contarPorEstado($estado);
    }
}
?>
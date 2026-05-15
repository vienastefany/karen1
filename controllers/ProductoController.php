<?php
require_once __DIR__ . '/../model/Producto.php';

class ProductoController{

    private Producto $model;

    public function __construct(){
        $this->model = new Producto();
    }

    public function listar(){
        return $this->model->listar();
    }

    public function contar(){
        return $this->model->contar();
    }
}
?>
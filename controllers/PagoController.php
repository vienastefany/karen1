<?php
require_once __DIR__ . '/../model/Pago.php';

class PagoController{

    private Pago $model;

    public function __construct(){
        $this->model = new Pago();
    }

    public function totalPagado(){
        return $this->model->totalPagado();
    }
}
?>
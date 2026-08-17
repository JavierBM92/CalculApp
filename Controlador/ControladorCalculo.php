<?php
require_once __DIR__ . '/../Modelo/ModeloCalculo.php';

class ControladorCalculo {
    private $modeloCalculo;
    

    public function __construct(){
        $this->modeloCalculo = new ModeloCalculo();
    }

    public function mostrarVistaCalculo() {

        $calculos    = $this->modeloCalculo->obtenerCalculos();
        include __DIR__ . '/../Vista/Principal.php';
    }

    public function guardarCalculos(){
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $producto_id   = $_POST['producto_id'];
            $porcentaje_id = $_POST['porcentaje_id'];
            $resultado     = $_POST['resultado'];
            $fecha         = date('Y-m-d H:i:s');
            $this->modeloCalculo->guardarCalculos($producto_id, $porcentaje_id, $resultado, $fecha);
            
            header('Location: /calculapp/index.php?accion=producto');
            exit();
        }
    }
}
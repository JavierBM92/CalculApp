<?php
// aquí hay que añadir la coñexión a la base de datos con el requie_one
require_once '../Modelo/ModeloProducto.php';

class ControladorProducto {
    private $modeloProducto;

    public function __construct() {
        $this->modeloProducto = new ModeloProducto();
    }

    public function mostrarVistaProductos() {
        $productos = $this->modeloProducto->obtenerProductos();
        // Aquí incluimos la vista para mostrar los productos
        include '../Vista/VistaProducto.php';
    }



}




?>
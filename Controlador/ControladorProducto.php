<?php

require_once(dirname(__DIR__) . '/Modelo/ModeloProducto.php');
require_once(dirname(__DIR__) . '/Modelo/ModeloCalculo.php');

class ControladorProducto {
    private $modeloProducto;

    public function __construct() {
        $this->modeloProducto = new ModeloProducto();
    }

    public function mostrarVistaProductos() {
        $productos = $this->modeloProducto->obtenerProductos();

        try {
            $calculos = (new ModeloCalculo())->obtenerCalculos();
        } catch (Exception $e) {
            $calculos = [];
        }

        include __DIR__ . '/../Vista/Principal.php';
    }
}

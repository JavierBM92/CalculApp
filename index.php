<?php
$accion = $_GET['accion'] ?? 'calculos';
switch($accion) {
    case 'calculos':
        require_once 'Controlador/ControladorCalculo.php';
        $controlador = new ControladorCalculo();
        $controlador->mostrarVistaCalculo();
        break;
    case 'porcentajes':
        require_once 'Controlador/ControladorPorcentaje.php';
        $controlador = new ControladorPorcentaje();
        $controlador->mostrarVistaPorcentaje();
        break;
    case 'producto':
        require_once 'Controlador/ControladorProducto.php';
        $controlador = new ControladorProducto();
        $controlador->mostrarVistaProducto();
        break;
    default:
        echo "Página no encontrada";          
}
?>
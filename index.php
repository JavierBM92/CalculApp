<?php
$accion = $_GET['accion'] ?? 'producto';
switch($accion) {
    case 'producto':
        require_once __DIR__ . '/Controlador/ControladorProducto.php';
        $controlador = new ControladorProducto();
        $controlador->mostrarVistaProductos();
        break;
    case 'porcentajes_ajax':
        require_once __DIR__ . '/Controlador/ControladorPorcentaje.php';
        $controlador = new ControladorPorcentaje();
        $controlador->devolverPorcentajes($_GET['producto_id'] ?? 0);
        break;
    case 'guardar':
        require_once __DIR__ . '/Controlador/ControladorCalculo.php';
        $controlador = new ControladorCalculo();
        $controlador->guardarCalculos();
        break;
    case 'calculos':
        require_once __DIR__ . '/Controlador/ControladorCalculo.php';
        $controlador = new ControladorCalculo();
        $controlador->mostrarVistaCalculo();
        break;
    default:
        echo "Página no encontrada";
}
?>
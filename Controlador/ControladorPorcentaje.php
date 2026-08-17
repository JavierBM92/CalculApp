<?php
// aquí hay que añadir la coñexión a la base de datos con el requie_one
require_once(dirname(__DIR__) . '/Modelo/ModeloPorcentaje.php');
// esta clase se encarga de mostrar los porcentajes.
class ControladorPorcentaje {
    private $modeloPorcentaje;
// el constructor se encarga de crear una instancia del modelo porcentaje para poder acceder a sus métodos.
    public function __construct() {
        $this->modeloPorcentaje = new ModeloPorcentaje();
    }

    public function devolverPorcentajes($producto_id) {
        $porcentajes = $this->modeloPorcentaje->obtenerPorcentajesAsociados($producto_id);
        header('Content-Type: application/json');
        echo json_encode($porcentajes);
        exit();
    }

}





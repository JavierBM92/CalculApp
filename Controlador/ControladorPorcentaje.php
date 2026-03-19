<?php
// aquí hay que añadir la coñexión a la base de datos con el requie_one
require_once '../Modelo/ModeloPorcentaje.php';
// esta clase se encarga de mostrar los porcentajes.
class ControladorPorcentaje {
    private $modeloPorcentaje;
// el constructor se encarga de crear una instancia del modelo porcentaje para poder acceder a sus métodos.
    public function __construct() {
        $this->modeloPorcentaje = new ModeloPorcentaje();
    }

    public function mostrarVistaPorcentajes($producto_id) {
        $porcentajes = $this->modeloPorcentaje->obtenerPorcentajesAsociados($producto_id);
        
        
        include '../Vista/VistaPorcentaje.php';
    }



}




?>
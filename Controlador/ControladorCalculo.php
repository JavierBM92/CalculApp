<?php// nos conectamos a la base de datos.
require_once '../Modelo/ModeloCalculo.php';
// con esta clase vamos a mostrar los calculos realizados y su fecha.
class ControladorCalculo {
    private $modeloCalculo;

    public function __construct(){
        $this->modeloCalculo = new ModeloCalculo();
    }
//función para mostrar los calculos realizados y fecha.
    public function mostrarVistaCalculo() {
        $calculos = $this->modeloCalculo->obtenerCalculos();
        include '../Vista/VistaCalculos.php';
    }
    //función para guardar los cálculos realizados.
    public function guardarCalculos(){
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $producto_id = $_POST['producto_id'];
            $porcentaje_id = $_POST['porcentaje_id'];
            $resultado = $_POST['resultado'];
            $fecha = date('Y-m-d H:i:s'); // obtiene la fecha actual automaticamente, sin tener que pasarla por el formulario.
            $this->modeloCalculo->guardarCalculos($producto_id, $porcentaje_id, $resultado, $fecha);
                header('Location: index.php?accion=calculos');
                exit();


        }

    }

}



?>
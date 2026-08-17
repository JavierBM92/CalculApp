<?php
// aquí hay que añadir la coñexión a la base de datos con el require_one
require_once(dirname(__DIR__) . '/Modelo/BaseModelo.php');

class ModeloPorcentaje extends BaseModelo {

    public $id;
    public $VALOR;
    public $producto_id;

    private $tabla = 'porcentajes';

//Llamamos al constructor del BaseModelo
    public function __construct(){
    //Llama al constructor del modelo base para poder establecer la conexion a la BBDD.
         parent::__construct();

    }

    public function obtenerPorcentajesAsociados($producto_id){
    // Llamo para que aparezcan todos los porcentajes asociados al producto.
        $query = 'SELECT id, valor FROM ' . $this->tabla . ' WHERE producto_id = :producto_id ORDER BY VALOR ASC';
        $stmt = $this->pdo->prepare($query);
        $stmt->execute([':producto_id' => $producto_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
        
    }
}


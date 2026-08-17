<?php

require_once(dirname(__DIR__) . '/Modelo/BaseModelo.php');
//Clase que hereda la conexión a la BBDD y enseña los productos.
class ModeloProducto extends BaseModelo {

    public $id;
    public $nombre;
    public $unidad_medida;
    
    private $tabla = 'Producto';

//Llamamos al constructo del modelo
    public function __construct(){
    //Llama al constructor del modelo base para poder establecer la conexion a la BBDD.
        parent::__construct();

    }

    public function obtenerProductos(){
// Llamo para que aparezcan todos los productos asociados al producto.
        $query =  'SELECT id, nombre FROM ' . $this->tabla . ' ORDER BY nombre ASC';
        $stmt = $this->pdo->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        
    }
}





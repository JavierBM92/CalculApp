<?php
//necesitamos la conexion a la BBDD.
require_once(dirname(__DIR__) . '/Modelo/BaseModelo.php');

//creamos la clase Cálculo
class ModeloCalculo extends BaseModelo{

    public $id_calculo;
    public $producto_id;
    public $porcentaje_id;
    public $resultado;
    public $fecha;

    private $tabla = 'calculo';

    //Llamamos al constructor del modelo para establecer la conexion a la BD.
    public function __construct(){
        parent::__construct();    

    }

    public function guardarCalculos($producto_id, $porcentaje_id, $resultado, $fecha){
        //añadimos los cálculos a la tabla calculo.
        $query = 'INSERT INTO ' . $this->tabla . ' (producto_id, porcentaje_id, resultado, fecha)
                    VALUES (:producto_id, :porcentaje_id, :resultado, :fecha)';
        $stmt = $this ->pdo->prepare($query);
        $exito = $stmt->execute([
            ':producto_id'   => $producto_id,
            ':porcentaje_id' => $porcentaje_id,
            ':resultado'     => $resultado,
            ':fecha'         => $fecha
        ]);
        return $exito;

    }
    public function obtenerCalculos(){
        //enseñar los resultados y la fecha de los mismos.
        $query = 'SELECT resultado, fecha FROM ' . $this->tabla . ' ORDER BY fecha DESC';
        $stmt = $this->pdo->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);

    }

}



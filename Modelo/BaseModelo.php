<?php
require_once __DIR__ . '/../../config/db_config.php';// Cargamos el archivo de configuración.
class BaseModelo{//Clase para establecer conexión.

    protected $pdo;// mantiene la conexión abierta con la base de datos.

    /**
     * El constructor se ejecuta automáticamente
     * cuando se crea un objeto de esta clase (o una hija).
     */
    public function __construct(){

        $this->conexion();
    }

    protected function conexion(){//Método que maneja la lógica de la conexión.

        $dsn = "mysql:host=" . DB_HOST . ";dbname=". DB_NAME . ";charset=" . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Activa excepciones en errores
            PDO::ATTR_EMULATE_PREPARES   => false, // Desactiva emulación 
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC // Devuelve arrays asociativos por defecto

        ];

        try{

            $this->pdo = new PDO($dsn, DB_USER, DB_PASS, $options);// Intentamos la conexión.


        }catch (\PDOException $e){// Si no puede establacer la conexión, se captura la excepción y se muestra el error.

            die("Error: " . $e->getMessage());
        }
    }

}    

    ?>
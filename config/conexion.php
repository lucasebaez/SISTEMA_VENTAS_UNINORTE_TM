<?php

// Clase encargada de realizar la conexión con la base de datos
class Conectar
{
    // Variable que almacenará la conexión PDO
    protected $dbh;

    // Método para establecer la conexión
    protected function Conexion()
    {
        try {
            // Crea una nueva conexión con MySQL mediante PDO (UTF-8 completo)
            $this->dbh = new PDO(
                "mysql:host=localhost;dbname=ventas;charset=utf8mb4",
                "root",
                ""
            );

            // Si una consulta falla, PDO lanza una excepción (no falla en silencio)
            $this->dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Retorna la conexión establecida
            return $this->dbh;

        } catch (Exception $e) {

            // Código 500 para que el AJAX del navegador detecte el fallo
            http_response_code(500);

            // Muestra el mensaje si ocurre un error de conexión
            print "Error BD: " . $e->getMessage();

            // Detiene la ejecución del programa
            die();
        }
    }

    // Método para configurar la codificación de caracteres
    public function set_names()
    {
        // Establece la codificación UTF-8 para la conexión
        return $this->dbh->query("SET NAMES 'utf8mb4'");
    }
}

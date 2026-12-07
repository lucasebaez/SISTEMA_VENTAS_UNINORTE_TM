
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

            // Detectar si el sistema funciona localmente o en hosting
            $hostActual = $_SERVER['SERVER_NAME'] ?? '';

            if (
                $hostActual === 'localhost' ||
                $hostActual === '127.0.0.1'
            ) {

                // CONEXIÓN LOCAL - XAMPP
                $host = "localhost";
                $dbname = "ventas";
                $user = "root";
                $password = "";
            } else {

                // CONEXIÓN HOSTING - INFINITYFREE
                $host = "sql213.infinityfree.com";
                $dbname = "if0_43636145_ventas";
                $user = "if0_43636145";
                $password = "KPEXqiWskDFTo";
            }

            // Crear conexión mediante PDO
            $this->dbh = new PDO(
                "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
                $user,
                $password
            );

            // Configurar manejo de errores
            $this->dbh->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            // Retornar conexión
            return $this->dbh;
        } catch (Exception $e) {

            // Código 500 para detectar errores AJAX
            http_response_code(500);

            // Registrar error sin exponer credenciales
            error_log("Error BD: " . $e->getMessage());

            print "Error al conectar con la base de datos.";

            die();
        }
    }

    // Método para configurar codificación UTF-8
    public function set_names()
    {
        return $this->dbh->query("SET NAMES 'utf8mb4'");
    }
}

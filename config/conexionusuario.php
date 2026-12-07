
<?php

// Clase encargada de realizar la conexión con la base de datos
class Conectar
{
    // Método para establecer la conexión
    protected function Conexion()
    {
        try {

            // Detectar entorno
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

            // Crear conexión PDO
            $conectar = new PDO(
                "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
                $user,
                $password
            );

            // Configurar manejo de errores
            $conectar->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            return $conectar;
        } catch (PDOException $e) {

            http_response_code(500);

            error_log("Error BD: " . $e->getMessage());

            die("Error al conectar con la base de datos.");
        }
    }

    // Configurar codificación UTF-8
    public function set_names()
    {
        return $this->Conexion();
    }
}

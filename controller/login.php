
<?php

require_once("../config/conexionusuario.php");
require_once("../model/Usuario.php");

$usuario = new Usuario();

switch ($_GET["op"]) {

    case "login":

        $usu_sesion = isset($_POST["usu_sesion"]) ? trim($_POST["usu_sesion"]) : "";
        $usu_clave = isset($_POST["usu_clave"]) ? $_POST["usu_clave"] : "";

        if ($usu_sesion === "" || $usu_clave === "") {

            echo json_encode([
                "ok" => false,
                "msg" => "Complete todos los campos."
            ]);
            break;
        }

        $datos = $usuario->get_usuario_x_sesion($usu_sesion);

        if ($datos && password_verify($usu_clave, $datos["usu_clave"])) {

            session_start();

            session_regenerate_id(true);

            $_SESSION["usu_id"] = $datos["usu_id"];
            $_SESSION["usu_nom"] = $datos["usu_nom"];
            $_SESSION["usu_sesion"] = $datos["usu_sesion"];

            echo json_encode([
                "ok" => true,
                "msg" => "Inicio de sesión correcto.",
                "redirect" => "../../index.php"
            ]);
        } else {

            echo json_encode([
                "ok" => false,
                "msg" => "Usuario o contraseña incorrectos."
            ]);
        }

        break;

    case "logout":
        session_start();

        $_SESSION = [];

        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params["path"],
                $params["domain"],
                $params["secure"],
                $params["httponly"]
            );
        }

        session_destroy();

        header("Location: ../view/Login/index.php");
        exit();
}

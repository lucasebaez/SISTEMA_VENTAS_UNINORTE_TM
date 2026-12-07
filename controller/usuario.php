
<?php

require_once("../config/conexionusuario.php");
require_once("../model/Usuario.php");

$usuario = new Usuario();

switch ($_GET["op"]) {

    case "listar":

        $datos = $usuario->get_usuario();

        $data = array();

        foreach ($datos as $row) {

            $id = (int)$row["usu_id"];

            $sub_array = array();

            $sub_array[] = htmlspecialchars(
                $row["usu_nom"],
                ENT_QUOTES,
                "UTF-8"
            );

            $sub_array[] = htmlspecialchars(
                $row["usu_sesion"],
                ENT_QUOTES,
                "UTF-8"
            );

            $sub_array[] = '<button type="button"
                onClick="editar(' . $id . ');"
                class="btn btn-outline-primary btn-icon">
                <div class="fa fa-edit"></div>
            </button>';

            $sub_array[] = '<button type="button"
    onclick="eliminar(' . $id . ');"
    class="btn btn-outline-danger btn-icon">
    <div class="fa fa-trash"></div>
</button>';

            $data[] = $sub_array;
        }

        $results = array(
            "sEcho" => 1,
            "iTotalRecords" => count($data),
            "iTotalDisplayRecords" => count($data),
            "aaData" => $data
        );

        echo json_encode($results, JSON_UNESCAPED_UNICODE);

        break;


    case "guardaryeditar":

        $usu_id = trim($_POST["usu_id"] ?? "");
        $usu_nom = trim($_POST["usu_nom"] ?? "");
        $usu_sesion = trim($_POST["usu_sesion"] ?? "");
        $usu_clave = $_POST["usu_clave"] ?? "";

        // Validar campos obligatorios
        if ($usu_nom === "" || $usu_sesion === "") {

            echo json_encode([
                "ok" => false,
                "msg" => "Complete todos los campos obligatorios."
            ]);

            break;
        }

        // Validar contraseña al registrar
        if ($usu_id === "" && $usu_clave === "") {

            echo json_encode([
                "ok" => false,
                "msg" => "La contraseña es obligatoria."
            ]);

            break;
        }

        // Verificar nombre de sesión duplicado
        $existe = $usuario->get_usuario_x_sesion_excluir_id(
            $usu_sesion,
            (int)$usu_id
        );

        if ($existe) {

            echo json_encode([
                "ok" => false,
                "msg" => "El nombre de sesión ya está registrado."
            ]);

            break;
        }

        // REGISTRAR
        if ($usu_id === "") {

            $resultado = $usuario->insert_usuario(
                $usu_nom,
                $usu_sesion,
                $usu_clave
            );

            if ($resultado) {

                echo json_encode([
                    "ok" => true,
                    "msg" => "Usuario registrado correctamente."
                ]);
            } else {

                echo json_encode([
                    "ok" => false,
                    "msg" => "No se pudo registrar el usuario."
                ]);
            }
        } else {

            // EDITAR
            $clave = ($usu_clave !== "") ? $usu_clave : null;

            $resultado = $usuario->update_usuario(
                (int)$usu_id,
                $usu_nom,
                $usu_sesion,
                $clave
            );

            if ($resultado) {

                echo json_encode([
                    "ok" => true,
                    "msg" => "Usuario actualizado correctamente."
                ]);
            } else {

                echo json_encode([
                    "ok" => false,
                    "msg" => "No se pudo actualizar el usuario."
                ]);
            }
        }

        break;


    case "mostrar":

        $datos = $usuario->get_usuario_x_id($_POST["usu_id"]);

        if (is_array($datos) && count($datos) > 0) {

            $output["usu_id"] = $datos["usu_id"];
            $output["usu_nom"] = $datos["usu_nom"];
            $output["usu_sesion"] = $datos["usu_sesion"];

            echo json_encode($output);
        } else {

            echo json_encode([
                "ok" => false,
                "msg" => "Usuario no encontrado."
            ]);
        }

        break;

    case "eliminar":

        $usu_id = $_POST["usu_id"] ?? "";

        $resultado = $usuario->delete_usuario($usu_id);

        echo json_encode([
            "ok" => $resultado > 0,
            "msg" => $resultado > 0
                ? "Usuario eliminado correctamente."
                : "No se encontró el usuario o ya estaba eliminado.",
            "filas" => $resultado
        ]);

        break;
}

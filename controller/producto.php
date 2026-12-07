<?php

require_once("../config/conexion.php");
require_once("../model/Producto.php");

// Todas las respuestas de este controlador son JSON
header("Content-Type: application/json; charset=utf-8");

$producto = new Producto();

// Operación solicitada (evita error si no viene ?op=)
$op = $_GET["op"] ?? "";

// Respuesta estándar para guardar / eliminar
function responder($ok, $msg)
{
    echo json_encode(["ok" => $ok, "msg" => $msg], JSON_UNESCAPED_UNICODE);
}

try {

    switch ($op) {

        // Llena el DataTable
        case "listar":
            $datos = $producto->get_product();

            $data = array();

            foreach ($datos as $row) {
                $id = (int) $row["prod_id"];

                $sub_array = array();

                // htmlspecialchars evita que un nombre con HTML/JS se ejecute en la tabla
                $sub_array[] = htmlspecialchars($row["prod_nom"], ENT_QUOTES, "UTF-8");
                $sub_array[] = '<button type="button" onClick="editar(' . $id . ');" class="btn btn-outline-primary btn-icon"><div class="fa fa-edit"></div></button>';
                $sub_array[] = '<button type="button" onClick="eliminar(' . $id . ');" class="btn btn-outline-danger btn-icon"><div class="fa fa-trash"></div></button>';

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

        // Inserta (prod_id vacío) o actualiza (prod_id con valor)
        case "guardaryeditar":
            $prod_id  = trim($_POST["prod_id"] ?? "");
            $prod_nom = trim($_POST["prod_nom"] ?? "");

            if ($prod_nom === "") {
                responder(false, "El nombre del producto es obligatorio.");
                break;
            }

            // Mismo nombre en otro producto activo = duplicado
            $existe = $producto->get_producto_x_nombre($prod_nom, (int) $prod_id);
            if (count($existe) > 0) {
                responder(false, "Ya existe un producto con ese nombre.");
                break;
            }

            if ($prod_id === "") {
                $producto->insert_product($prod_nom);
                responder(true, "El producto se registró correctamente.");
            } else {
                $producto->update_product((int) $prod_id, $prod_nom);
                responder(true, "El producto se actualizó correctamente.");
            }
            break;

        // Devuelve un producto para cargarlo en el modal de edición
        case "mostrar":
            $datos = $producto->get_producto_x_id((int) ($_POST["prod_id"] ?? 0));

            // Si no existe devuelve un objeto vacío {} en lugar de null
            echo json_encode(count($datos) > 0 ? $datos[0] : new stdClass(), JSON_UNESCAPED_UNICODE);
            break;

        // Eliminación lógica (est = 0)
        case "eliminar":
            $producto->delete_product((int) ($_POST["prod_id"] ?? 0));
            responder(true, "El producto se eliminó correctamente.");
            break;

        default:
            http_response_code(400);
            responder(false, "Operación no válida.");
            break;
    }

} catch (PDOException $e) {

    // El detalle técnico va al log del servidor, no al navegador
    error_log("producto.php [" . $op . "]: " . $e->getMessage());
    http_response_code(500);
    responder(false, "Error de base de datos. Revise el log del servidor.");
}

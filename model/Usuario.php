<?php

class Usuario extends Conectar
{

    public function get_usuario()
    {

        $conectar = parent::conexion();
        parent::set_names();

        $sql = "SELECT usu_id, usu_nom, usu_sesion,
                        fech_crea, fech_modi
                FROM tm_usuario
                WHERE est = 1
                ORDER BY usu_id DESC";

        $sql = $conectar->prepare($sql);
        $sql->execute();

        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }

    public function get_usuario_x_id($usu_id)
    {

        $conectar = parent::conexion();
        parent::set_names();

        $sql = "SELECT usu_id, usu_nom, usu_sesion
                FROM tm_usuario
                WHERE usu_id = ? AND est = 1";

        $sql = $conectar->prepare($sql);
        $sql->bindValue(1, $usu_id);
        $sql->execute();

        return $sql->fetch(PDO::FETCH_ASSOC);
    }

    public function insert_usuario($usu_nom, $usu_sesion, $usu_clave)
    {
        $conectar = parent::conexion();
        parent::set_names();

        $sql = "INSERT INTO tm_usuario
                (usu_nom, usu_sesion, usu_clave,
                    fech_crea, fech_modi, fech_elim, est)
                VALUES (?, ?, ?, NOW(), NULL, NULL, 1)";

        $sql = $conectar->prepare($sql);

        $sql->bindValue(1, $usu_nom, PDO::PARAM_STR);
        $sql->bindValue(2, $usu_sesion, PDO::PARAM_STR);
        $sql->bindValue(3, password_hash($usu_clave, PASSWORD_DEFAULT), PDO::PARAM_STR);

        return $sql->execute();
    }

    public function update_usuario($usu_id, $usu_nom, $usu_sesion, $usu_clave = null)
    {
        $conectar = parent::conexion();
        parent::set_names();

        // Si se proporciona una nueva contraseña, también se actualiza
        if ($usu_clave !== null && $usu_clave !== "") {

            $sql = "UPDATE tm_usuario
                    SET usu_nom = ?,
                        usu_sesion = ?,
                        usu_clave = ?,
                        fech_modi = NOW()
                    WHERE usu_id = ? AND est = 1";

            $sql = $conectar->prepare($sql);

            $sql->bindValue(1, $usu_nom, PDO::PARAM_STR);
            $sql->bindValue(2, $usu_sesion, PDO::PARAM_STR);
            $sql->bindValue(3, password_hash($usu_clave, PASSWORD_DEFAULT), PDO::PARAM_STR);
            $sql->bindValue(4, $usu_id, PDO::PARAM_INT);
        } else {

            // Modificar sin cambiar la contraseña

            $sql = "UPDATE tm_usuario
                    SET usu_nom = ?,
                        usu_sesion = ?,
                        fech_modi = NOW()
                    WHERE usu_id = ? AND est = 1";

            $sql = $conectar->prepare($sql);

            $sql->bindValue(1, $usu_nom, PDO::PARAM_STR);
            $sql->bindValue(2, $usu_sesion, PDO::PARAM_STR);
            $sql->bindValue(3, $usu_id, PDO::PARAM_INT);
        }

        return $sql->execute();
    }

    public function delete_usuario($usu_id)
    {
        $conectar = parent::conexion();
        parent::set_names();

        $sql = "UPDATE tm_usuario
            SET est = 0,
                fech_elim = NOW()
            WHERE usu_id = ? AND est = 1";

        $sql = $conectar->prepare($sql);
        $sql->bindValue(1, $usu_id, PDO::PARAM_INT);
        $sql->execute();

        return $sql->rowCount();
    }
    public function get_usuario_x_sesion_excluir_id($usu_sesion, $excluir_id = 0)
    {
        $conectar = parent::conexion();
        parent::set_names();

        $sql = "SELECT usu_id, usu_sesion
            FROM tm_usuario
            WHERE usu_sesion = ?
            AND est = 1
            AND usu_id != ?";

        $sql = $conectar->prepare($sql);
        $sql->bindValue(1, $usu_sesion);
        $sql->bindValue(2, $excluir_id);
        $sql->execute();

        return $sql->fetch(PDO::FETCH_ASSOC);
    }


    public function get_usuario_x_sesion($usu_sesion)
    {
        $conectar = parent::conexion();

        $sql = "SELECT usu_id, usu_nom, usu_sesion, usu_clave
            FROM tm_usuario
            WHERE usu_sesion = ?
            AND est = 1";

        $sql = $conectar->prepare($sql);
        $sql->bindValue(1, $usu_sesion, PDO::PARAM_STR);
        $sql->execute();

        return $sql->fetch(PDO::FETCH_ASSOC);
    }
}

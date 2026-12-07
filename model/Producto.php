<?php

// La clase Producto hereda las funciones de la clase Conectar
class Producto extends Conectar
{
    // Obtiene todos los productos activos
    public function get_product()
    {
        $conectar = parent::conexion();
        parent::set_names();

        $sql = "SELECT prod_id, prod_nom
                FROM tm_producto
                WHERE est = 1";

        $sql = $conectar->prepare($sql);
        $sql->execute();

        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtiene un producto activo mediante su ID
    public function get_producto_x_id($prod_id)
    {
        $conectar = parent::conexion();
        parent::set_names();

        $sql = "SELECT prod_id, prod_nom
                FROM tm_producto
                WHERE prod_id = ? AND est = 1";

        $sql = $conectar->prepare($sql);
        $sql->bindValue(1, $prod_id);
        $sql->execute();

        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }

    // Busca un producto activo por nombre (para evitar duplicados).
    // $excluir_id permite ignorar el propio registro cuando se edita.
    public function get_producto_x_nombre($prod_nom, $excluir_id = 0)
    {
        $conectar = parent::conexion();
        parent::set_names();

        $sql = "SELECT prod_id
                FROM tm_producto
                WHERE prod_nom = ? AND est = 1 AND prod_id <> ?";

        $sql = $conectar->prepare($sql);
        $sql->bindValue(1, $prod_nom);
        $sql->bindValue(2, (int) $excluir_id, PDO::PARAM_INT);
        $sql->execute();

        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }

    // Eliminación lógica: marca el producto como inactivo
    public function delete_product($prod_id)
    {
        $conectar = parent::conexion();
        parent::set_names();

        $sql = "UPDATE tm_producto
                SET est = 0,
                    fech_elim = NOW()
                WHERE prod_id = ? AND est = 1";

        $sql = $conectar->prepare($sql);
        $sql->bindValue(1, $prod_id);

        return $sql->execute();
    }

    // Inserta un nuevo producto
    public function insert_product($prod_nom)
    {
        $conectar = parent::conexion();
        parent::set_names();

        $sql = "INSERT INTO tm_producto
                (prod_id, prod_nom, fech_crea, fech_modi, fech_elim, est)
                VALUES (NULL, ?, NOW(), NULL, NULL, 1)";

        $sql = $conectar->prepare($sql);
        $sql->bindValue(1, $prod_nom);

        return $sql->execute();
    }

    // Actualiza el nombre de un producto
    public function update_product($prod_id, $prod_nom)
    {
        $conectar = parent::conexion();
        parent::set_names();

        $sql = "UPDATE tm_producto
                SET prod_nom = ?,
                    fech_modi = NOW()
                WHERE prod_id = ? AND est = 1";

        $sql = $conectar->prepare($sql);
        $sql->bindValue(1, $prod_nom);
        $sql->bindValue(2, $prod_id);

        return $sql->execute();
    }


    // Obtiene las estadísticas de los productos
    public function get_product_stats()
    {
        $conectar = parent::conexion();

        $sql = "SELECT
                    COUNT(*) AS total,
                    SUM(CASE WHEN est = 1 THEN 1 ELSE 0 END) AS activos,
                    SUM(CASE WHEN est = 0 THEN 1 ELSE 0 END) AS inactivos
                FROM tm_producto";

        $sql = $conectar->prepare($sql);
        $sql->execute();
        return $sql->fetch(PDO::FETCH_ASSOC);
    }
}

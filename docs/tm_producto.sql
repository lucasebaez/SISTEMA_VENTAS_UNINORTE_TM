-- Esquema mínimo que necesita el módulo de Productos.
-- Si tu tabla ya existe y funciona, NO lo necesitas.
-- Importante: prod_id debe ser AUTO_INCREMENT (el INSERT envía NULL en ese campo).

CREATE DATABASE IF NOT EXISTS ventas
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE ventas;

CREATE TABLE IF NOT EXISTS tm_producto (
  prod_id    INT UNSIGNED NOT NULL AUTO_INCREMENT,
  prod_nom   VARCHAR(150) NOT NULL,
  fech_crea  DATETIME NULL,
  fech_modi  DATETIME NULL,
  fech_elim  DATETIME NULL,
  est        TINYINT NOT NULL DEFAULT 1,   -- 1 = activo, 0 = eliminado (lógico)
  PRIMARY KEY (prod_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

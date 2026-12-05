-- Esquema propio de sms-productos (puerto 8003)
-- Base: db_restaurante_productos

CREATE DATABASE IF NOT EXISTS db_restaurante_productos
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_restaurante_productos;

CREATE TABLE IF NOT EXISTS categorias (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL UNIQUE,
  descripcion TEXT NULL,
  created_at TIMESTAMP NULL DEFAULT NULL,
  updated_at TIMESTAMP NULL DEFAULT NULL
);

CREATE TABLE IF NOT EXISTS productos (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(150) NOT NULL,
  descripcion TEXT NULL,
  precio DECIMAL(10,2) NOT NULL,
  disponible BOOLEAN DEFAULT TRUE,
  categoria_id BIGINT UNSIGNED NOT NULL,
  created_at TIMESTAMP NULL DEFAULT NULL,
  updated_at TIMESTAMP NULL DEFAULT NULL,
  CONSTRAINT fk_productos_categorias FOREIGN KEY (categoria_id) REFERENCES categorias(id)
);

INSERT INTO categorias (nombre, descripcion, created_at, updated_at)
VALUES
('Entradas', 'Productos de entrada', NOW(), NOW()),
('Bebidas', 'Bebidas frias y calientes', NOW(), NOW()),
('Platos fuertes', 'Platos principales', NOW(), NOW()),
('Postres', 'Productos dulces', NOW(), NOW())
ON DUPLICATE KEY UPDATE nombre = VALUES(nombre);

-- Semillas idempotentes: no duplican si el setup se ejecuta dos veces
INSERT INTO productos (nombre, descripcion, precio, disponible, categoria_id, created_at, updated_at)
SELECT 'Hamburguesa Especial', 'Hamburguesa con queso y tocineta', 28000, TRUE, 3, NOW(), NOW() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM productos WHERE nombre = 'Hamburguesa Especial');
INSERT INTO productos (nombre, descripcion, precio, disponible, categoria_id, created_at, updated_at)
SELECT 'Limonada Natural', 'Bebida natural de limon', 8000, TRUE, 2, NOW(), NOW() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM productos WHERE nombre = 'Limonada Natural');
INSERT INTO productos (nombre, descripcion, precio, disponible, categoria_id, created_at, updated_at)
SELECT 'Cheesecake', 'Postre de queso', 12000, TRUE, 4, NOW(), NOW() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM productos WHERE nombre = 'Cheesecake');

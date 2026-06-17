CREATE DATABASE IF NOT EXISTS inventario_db;
USE inventario_db;


CREATE TABLE categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100),
    items INT
);


CREATE TABLE medicamentos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_categoria INT,
    codigo VARCHAR(20),
    nombre VARCHAR(100),
    forma VARCHAR(50),
    concentracion VARCHAR(50),
    receta VARCHAR(20)
);


CREATE TABLE lotes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_medicamento INT,
    numero_lote VARCHAR(50),
    ingreso DATE,
    caducidad DATE,
    stock INT,
    ubicacion VARCHAR(50),
    precio_compra DECIMAL(10,2),
    precio_venta DECIMAL(10,2),
    estado VARCHAR(20)
);


INSERT INTO categorias (id, nombre, items) VALUES 
(1, 'Antibióticos', 24), (2, 'Analgésicos', 18), (3, 'Cardiovasculares', 12);

INSERT INTO medicamentos (id, id_categoria, codigo, nombre, forma, concentracion, receta) VALUES 
(1, 1, 'MD-7821-X', 'Amoxicilina 500mg', 'Cápsula', '500 mg', 'REQUERIDA'),
(2, 2, 'MD-1029-Y', 'Paracetamol Forte', 'Tableta', '1 g', 'VENTA LIBRE'),
(3, 3, 'MD-5541-A', 'Insulina Lispro', 'Ampolla', '100 UI/ml', 'REQUERIDA');

INSERT INTO lotes (id, id_medicamento, numero_lote, ingreso, caducidad, stock, ubicacion, precio_compra, precio_venta, estado) VALUES 
(1, 1, 'LT-A109-24', '2024-01-12', '2026-01-12', 425, 'Pasillo 04-B', 12.50, 18.90, 'OPTIMO'),
(2, 2, 'LT-B220-23', '2023-11-05', '2024-05-15', 12, 'Nevera 01', 45.00, 62.00, 'CRITICO');
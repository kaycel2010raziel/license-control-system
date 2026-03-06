CREATE DATABASE licencias;
USE licencias;

CREATE TABLE roles(
id INT AUTO_INCREMENT PRIMARY KEY,
nombre VARCHAR(50)
);

INSERT INTO roles(nombre) VALUES
('Administrador'),
('Auditor'),
('Visualizador');

CREATE TABLE users(
id INT AUTO_INCREMENT PRIMARY KEY,
nombre VARCHAR(100),
usuario VARCHAR(50),
password VARCHAR(255),
rol_id INT,
estado INT DEFAULT 1
);

CREATE TABLE licencias(
id INT AUTO_INCREMENT PRIMARY KEY,
titulo VARCHAR(200),
proveedor VARCHAR(200),
fecha_compra DATE,
cantidad_licencias INT,
fecha_vencimiento DATE,
precio_estimado DECIMAL(10,2),
cantidad_disponible INT,
cantidad_utilizada INT,
sicoin_equipo VARCHAR(50),
equipo_asignado VARCHAR(200),
ubicacion VARCHAR(200),
observaciones TEXT,
creado TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
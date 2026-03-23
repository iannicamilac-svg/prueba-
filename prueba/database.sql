CREATE DATABASE libreria_db;
USE libreria_db;

-- 1. Tabla de Roles
CREATE TABLE roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL
);

INSERT INTO roles (nombre) VALUES ('admin'), ('usuario');

-- 2. Tabla de Usuarios
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol_id INT NOT NULL,
    FOREIGN KEY (rol_id) REFERENCES roles(id)
);

-- Usuario Admin por defecto (Pass: admin123)
INSERT INTO usuarios (nombre, email, password, rol_id) 
VALUES ('Administrador', 'admin@libreria.com', '$2y$10$Xw.q/F/Wd/1.q/F/Wd/1.q/F/Wd/1.q/F/Wd/1.q/F/Wd/123456', 1);

-- 3. Tabla de Categorías
CREATE TABLE categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    imagen VARCHAR(255)
);

INSERT INTO categorias (nombre, imagen) VALUES 
('All', 'img/categorias/all.png'),
('eBooks', 'img/categorias/eBooks.png'),
('New', 'img/categorias/new.png'),
('Fantasy', 'img/categorias/fantasy.png'),
('Fiction', 'img/categorias/fiction.png');

-- 4. Tabla de Libros (Productos)
CREATE TABLE libros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(150) NOT NULL,
    autor VARCHAR(100) NOT NULL,
    imagen VARCHAR(255),
    categoria_id INT,
    descripcion TEXT,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id)
);

-- Insertar un par de libros de ejemplo
INSERT INTO libros (titulo, autor, imagen, categoria_id) VALUES 
('Fairy Tale', 'Stephen King', 'img/libro1.png', 4),
('Never After', 'Stephanie Garber', 'img/libro2.png', 5);

-- MIGRACIÓN: agregar columnas útiles para productos tipo manga/merch
ALTER TABLE libros
    ADD COLUMN precio DECIMAL(10,2) DEFAULT 0.00,
    ADD COLUMN stock INT DEFAULT 0,
    ADD COLUMN tipo VARCHAR(30) DEFAULT 'manga',
    ADD COLUMN tags VARCHAR(255) DEFAULT NULL,
    ADD COLUMN slug VARCHAR(200) DEFAULT NULL,
    ADD COLUMN serie VARCHAR(150) DEFAULT NULL,
    ADD COLUMN volumen INT DEFAULT NULL,
    ADD COLUMN creado_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP;
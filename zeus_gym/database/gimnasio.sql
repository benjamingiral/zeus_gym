CREATE DATABASE gimnasio;
USE gimnasio;

CREATE TABLE usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    telefono VARCHAR(20),
    password VARCHAR(255) NOT NULL,
    rol ENUM('user','admin') DEFAULT 'user',
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE rutinas (
    id_rutina INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(100) NOT NULL,
    descripcion TEXT,
    nivel ENUM('basico','premium') DEFAULT 'basico',
    fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP
);
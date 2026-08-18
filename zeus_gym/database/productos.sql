USE gimnasio;

CREATE TABLE productos (

    id_producto INT AUTO_INCREMENT PRIMARY KEY,

    nombre VARCHAR(100) NOT NULL,

    descripcion TEXT NOT NULL,

    categoria VARCHAR(50) NOT NULL,

    precio DECIMAL(10,2) NOT NULL,

    stock INT NOT NULL DEFAULT 0,

    imagen VARCHAR(255) DEFAULT 'sin_imagen.png',

    estado ENUM('activo','inactivo') DEFAULT 'activo',

    fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP,

    fecha_actualizacion DATETIME DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP

);
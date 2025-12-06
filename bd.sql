-- Base de datos para el sistema de gestión de biblioteca escolar
CREATE DATABASE IF NOT EXISTS biblioteca;
USE biblioteca;

-- Tabla de usuarios del sistema (administradores y bibliotecarios)
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    clave VARCHAR(255) NOT NULL,
    rol ENUM('administrador','bibliotecario') NOT NULL,
    activo BOOLEAN DEFAULT TRUE
);

-- Tabla de socios
CREATE TABLE socios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    dni VARCHAR(8) NOT NULL UNIQUE,
    num_socio VARCHAR(20) NOT NULL,
    activo BOOLEAN DEFAULT TRUE,
    sancion_hasta DATE DEFAULT NULL
);

-- Relación entre bibliotecario y socios (opcional, para saber quién los registró)
CREATE TABLE registro_socios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    socio_id INT NOT NULL,
    usuario_id INT NOT NULL,
    fecha DATE NOT NULL,
    FOREIGN KEY (socio_id) REFERENCES socios(id),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

-- Tabla de libros
CREATE TABLE libros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    categoria VARCHAR(100) NOT NULL,
    estado ENUM('Disponible','Prestado','Dañado') DEFAULT 'Disponible',
    donante VARCHAR(100) DEFAULT NULL
);

-- Relación entre bibliotecario y libros donados (opcional)
CREATE TABLE registro_donaciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    donacion_id INT NOT NULL,
    usuario_id INT NOT NULL,
    fecha DATE NOT NULL,
    FOREIGN KEY (donacion_id) REFERENCES donaciones(id),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

-- Tabla de préstamos
CREATE TABLE prestamos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    socio_id INT NOT NULL,
    libro_id INT NOT NULL,
    fecha_inicio DATE NOT NULL,
    fecha_max DATE NOT NULL,
    devuelto BOOLEAN DEFAULT FALSE,
    fecha_devolucion DATE DEFAULT NULL,
    FOREIGN KEY (socio_id) REFERENCES socios(id),
    FOREIGN KEY (libro_id) REFERENCES libros(id)
);

-- Tabla de sanciones
CREATE TABLE sanciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    socio_id INT NOT NULL,
    fecha_inicio DATE NOT NULL,
    fecha_fin DATE NOT NULL,
    motivo VARCHAR(255),
    FOREIGN KEY (socio_id) REFERENCES socios(id)
);

-- Tabla de donaciones
CREATE TABLE donaciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    libro_id INT NOT NULL,
    donante VARCHAR(100),
    fecha DATE NOT NULL,
    FOREIGN KEY (libro_id) REFERENCES libros(id)
);

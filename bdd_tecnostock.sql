-- 1. Crear la base de datos
CREATE DATABASE IF NOT EXISTS tecnostock;
USE tecnostock;

-- 2. Crear tabla Categoría
CREATE TABLE Categoria (
    id_categoria INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    estado TINYINT(1) DEFAULT 1 -- 1 es Activo, 0 es Inactivo
);

-- 3. Crear tabla Usuario
CREATE TABLE Usuario (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(100) NOT NULL UNIQUE,
    clave VARCHAR(255) NOT NULL,
    estado TINYINT(1) DEFAULT 1
);

-- 4. Crear tabla Producto con validaciones
CREATE TABLE Producto (
    id_producto INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(50) NOT NULL UNIQUE, -- El código no puede repetirse
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10,2) NOT NULL CHECK (precio >= 0), -- No negativos
    stock_actual INT NOT NULL DEFAULT 0 CHECK (stock_actual >= 0), -- No negativos
    stock_minimo INT NOT NULL DEFAULT 0 CHECK (stock_minimo >= 0), -- No negativos
    estado TINYINT(1) DEFAULT 1,
    id_categoria INT,
    FOREIGN KEY (id_categoria) REFERENCES Categoria(id_categoria) ON DELETE RESTRICT
);

-- 5. Crear tabla Movimiento
CREATE TABLE Movimiento (
    id_movimiento INT AUTO_INCREMENT PRIMARY KEY,
    fecha_hora DATETIME DEFAULT CURRENT_TIMESTAMP,
    tipo ENUM('Entrada', 'Salida') NOT NULL,
    cantidad INT NOT NULL CHECK (cantidad > 0), -- No puede ser 0 ni negativo
    observacion TEXT,
    id_producto INT,
    id_usuario INT,
    FOREIGN KEY (id_producto) REFERENCES Producto(id_producto) ON DELETE RESTRICT,
    FOREIGN KEY (id_usuario) REFERENCES Usuario(id_usuario) ON DELETE RESTRICT
);

-- 6. Insertar datos iniciales
INSERT INTO Usuario (nombre, correo, clave) VALUES ('Admin', 'admin@tecnostock.cl', '123456');
INSERT INTO Categoria (nombre, descripcion) VALUES 
('Audio', 'Audífonos, parlantes y micrófonos'), 
('Cables', 'Cables USB, HDMI, adaptadores'), 
('Periféricos', 'Mouse, teclados, webcams');
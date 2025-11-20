-- ============================================
-- Sistema de Gestión de Préstamos e Historial de Pagos
-- Base de Datos MySQL
-- ============================================

-- Crear base de datos
CREATE DATABASE IF NOT EXISTS sistema_prestamos CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE sistema_prestamos;

-- Tabla: Clientes
CREATE TABLE IF NOT EXISTS clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    dni VARCHAR(20) UNIQUE NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    genero ENUM('masculino', 'femenino', 'otro') DEFAULT 'masculino',
    telefono VARCHAR(20),
    email VARCHAR(100),
    direccion TEXT,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    estado ENUM('activo', 'inactivo') DEFAULT 'activo',
    INDEX idx_dni (dni),
    INDEX idx_nombre (nombre, apellido)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: Préstamos
CREATE TABLE IF NOT EXISTS prestamos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cliente_id INT NOT NULL,
    monto DECIMAL(10, 2) NOT NULL,
    tasa_interes DECIMAL(5, 2) NOT NULL,
    plazo_meses INT NOT NULL,
    fecha_prestamo DATE NOT NULL,
    fecha_vencimiento DATE NOT NULL,
    estado ENUM('pendiente', 'vigente', 'pagado', 'vencido', 'cancelado') DEFAULT 'vigente',
    descripcion TEXT,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE RESTRICT,
    INDEX idx_cliente (cliente_id),
    INDEX idx_estado (estado),
    INDEX idx_fecha_vencimiento (fecha_vencimiento)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: Pagos
CREATE TABLE IF NOT EXISTS pagos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    prestamo_id INT NOT NULL,
    monto_pago DECIMAL(10, 2) NOT NULL,
    fecha_pago DATE NOT NULL,
    tipo_pago ENUM('cuota', 'abono', 'pago_total') DEFAULT 'cuota',
    numero_cuota INT,
    observaciones TEXT,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (prestamo_id) REFERENCES prestamos(id) ON DELETE CASCADE,
    INDEX idx_prestamo (prestamo_id),
    INDEX idx_fecha_pago (fecha_pago)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insertar datos de ejemplo
INSERT INTO clientes (dni, nombre, apellido, genero, telefono, email, direccion) VALUES
('12345678', 'Juan', 'Pérez', 'masculino', '987654321', 'juan.perez@email.com', 'Av. Principal 123'),
('87654321', 'María', 'González', 'femenino', '987654322', 'maria.gonzalez@email.com', 'Calle Secundaria 456'),
('11223344', 'Carlos', 'Rodríguez', 'masculino', '987654323', 'carlos.rodriguez@email.com', 'Jr. Los Olivos 789');

INSERT INTO prestamos (cliente_id, monto, tasa_interes, plazo_meses, fecha_prestamo, fecha_vencimiento, estado, descripcion) VALUES
(1, 5000.00, 5.5, 12, '2024-01-15', '2025-01-15', 'vigente', 'Préstamo personal para gastos médicos'),
(2, 10000.00, 6.0, 24, '2024-02-01', '2026-02-01', 'vigente', 'Préstamo para emprendimiento'),
(1, 3000.00, 4.5, 6, '2023-12-01', '2024-06-01', 'pagado', 'Préstamo corto plazo');

INSERT INTO pagos (prestamo_id, monto_pago, fecha_pago, tipo_pago, numero_cuota, observaciones) VALUES
(1, 450.00, '2024-02-15', 'cuota', 1, 'Pago puntual'),
(1, 450.00, '2024-03-15', 'cuota', 2, 'Pago puntual'),
(2, 500.00, '2024-03-01', 'cuota', 1, 'Primera cuota'),
(3, 3000.00, '2024-05-15', 'pago_total', NULL, 'Pago anticipado completo');


-- Script para actualizar la tabla clientes existente
-- Ejecuta este script si ya tienes la base de datos creada

USE sistema_prestamos;

-- Agregar columna género si no existe
ALTER TABLE clientes 
ADD COLUMN IF NOT EXISTS genero ENUM('masculino', 'femenino', 'otro') DEFAULT 'masculino' AFTER apellido;

-- Actualizar datos existentes (opcional, basado en nombres)
UPDATE clientes SET genero = 'masculino' WHERE nombre IN ('Juan', 'Carlos');
UPDATE clientes SET genero = 'femenino' WHERE nombre IN ('María');


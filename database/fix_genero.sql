-- Script para agregar columna género a la tabla clientes
-- Este script es seguro de ejecutar múltiples veces

USE sistema_prestamos;

-- Verificar si la columna existe y agregarla si no existe
SET @dbname = DATABASE();
SET @tablename = 'clientes';
SET @columnname = 'genero';
SET @preparedStatement = (SELECT IF(
  (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE
      (table_name = @tablename)
      AND (table_schema = @dbname)
      AND (column_name = @columnname)
  ) > 0,
  'SELECT 1', -- Columna existe, no hacer nada
  CONCAT('ALTER TABLE ', @tablename, ' ADD COLUMN ', @columnname, ' ENUM(\'masculino\', \'femenino\', \'otro\') DEFAULT \'masculino\' AFTER apellido')
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Actualizar clientes existentes que no tengan género asignado
UPDATE clientes 
SET genero = 'masculino' 
WHERE genero IS NULL OR genero = '';

-- Actualizar según nombres (opcional)
UPDATE clientes 
SET genero = 'masculino' 
WHERE nombre IN ('Juan', 'Carlos') AND (genero IS NULL OR genero = '' OR genero = 'masculino');

UPDATE clientes 
SET genero = 'femenino' 
WHERE nombre = 'María' AND (genero IS NULL OR genero = '' OR genero = 'masculino');

-- Verificar resultado
SELECT id, nombre, apellido, genero, estado FROM clientes ORDER BY id;


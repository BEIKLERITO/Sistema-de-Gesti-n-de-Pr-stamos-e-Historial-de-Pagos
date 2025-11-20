# 🔄 Actualización de Base de Datos - Campo Género

Si ya tienes la base de datos creada y necesitas agregar el campo `genero` a la tabla `clientes`, sigue estos pasos:

## Opción 1: Ejecutar Script SQL (Recomendado)

1. **Abre phpMyAdmin** (`http://localhost/phpmyadmin`)

2. **Selecciona la base de datos** `sistema_prestamos` en el menú izquierdo

3. **Ve a la pestaña "SQL"**

4. **Copia y pega el siguiente código SQL:**

```sql
-- Agregar columna género a la tabla clientes
ALTER TABLE clientes 
ADD COLUMN genero ENUM('masculino', 'femenino', 'otro') DEFAULT 'masculino' AFTER apellido;

-- Actualizar datos existentes (opcional, basado en nombres)
UPDATE clientes SET genero = 'masculino' WHERE nombre IN ('Juan', 'Carlos');
UPDATE clientes SET genero = 'femenino' WHERE nombre IN ('María');
```

5. **Haz clic en "Continuar" o "Go"**

6. **Verifica que se haya agregado la columna:**
   - Haz clic en la tabla `clientes`
   - Deberías ver la nueva columna `genero`

## Opción 2: Usar el Archivo SQL

1. **Abre phpMyAdmin**

2. **Selecciona la base de datos** `sistema_prestamos`

3. **Ve a la pestaña "Importar"**

4. **Selecciona el archivo:** `database/update_genero.sql`

5. **Haz clic en "Continuar"**

## Verificación

Después de ejecutar la actualización:

1. **Verifica la estructura de la tabla:**
   ```sql
   DESCRIBE clientes;
   ```
   Deberías ver la columna `genero` entre `apellido` y `telefono`

2. **Verifica los datos:**
   ```sql
   SELECT id, nombre, apellido, genero FROM clientes;
   ```
   Todos los clientes deberían tener un valor en `genero` (por defecto 'masculino')

## Nota Importante

- Si tienes datos importantes, haz un **backup** antes de ejecutar la actualización
- Los clientes existentes tendrán `genero = 'masculino'` por defecto
- Puedes actualizar manualmente el género de cada cliente desde la interfaz web

## Si Ocurre un Error

Si aparece el error "Duplicate column name 'genero'", significa que la columna ya existe y no necesitas hacer nada más.


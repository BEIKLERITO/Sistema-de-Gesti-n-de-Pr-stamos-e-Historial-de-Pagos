# 🚀 Solución Rápida - Error al Guardar Cliente e Iconos de Género

## 🔴 Problema 1: Error al Guardar Cliente

Si ves el error "Error al guardar el cliente", probablemente falta la columna `genero` en la base de datos.

### Solución:

1. **Abre phpMyAdmin**: `http://localhost/phpmyadmin`

2. **Selecciona la base de datos** `sistema_prestamos`

3. **Ve a la pestaña "SQL"**

4. **Ejecuta este código:**

```sql
ALTER TABLE clientes 
ADD COLUMN genero ENUM('masculino', 'femenino', 'otro') DEFAULT 'masculino' AFTER apellido;
```

5. **Actualiza los clientes existentes:**

```sql
UPDATE clientes SET genero = 'masculino' WHERE genero IS NULL OR genero = '';
UPDATE clientes SET genero = 'masculino' WHERE nombre IN ('Juan', 'Carlos');
UPDATE clientes SET genero = 'femenino' WHERE nombre = 'María';
```

---

## 🔴 Problema 2: Iconos de Género Aparecen en Gris

Si los iconos aparecen todos en gris, significa que los clientes no tienen el campo `genero` asignado.

### Solución:

Después de agregar la columna (paso anterior), los iconos deberían aparecer correctamente:
- **Celeste** para masculino
- **Rosa** para femenino

Si aún aparecen en gris, edita cada cliente y selecciona el género correcto.

---

## ✅ Verificación Rápida

Ejecuta esto en phpMyAdmin para verificar:

```sql
-- Ver estructura de la tabla
DESCRIBE clientes;

-- Ver datos con género
SELECT id, nombre, apellido, genero FROM clientes;
```

**Debes ver:**
- La columna `genero` en la estructura
- Todos los clientes con un valor en `genero` (masculino, femenino u otro)

---

## 🔧 Si el Error Persiste

1. **Abre la consola del navegador** (F12)
2. **Ve a la pestaña "Console"**
3. **Intenta guardar un cliente nuevamente**
4. **Copia el error que aparece** y compártelo

---

## 📝 Script Completo de Actualización

Si prefieres ejecutar todo de una vez:

```sql
USE sistema_prestamos;

-- Agregar columna género
ALTER TABLE clientes 
ADD COLUMN genero ENUM('masculino', 'femenino', 'otro') DEFAULT 'masculino' AFTER apellido;

-- Actualizar clientes existentes
UPDATE clientes SET genero = 'masculino' WHERE nombre IN ('Juan', 'Carlos');
UPDATE clientes SET genero = 'femenino' WHERE nombre = 'María';

-- Verificar
SELECT id, nombre, apellido, genero FROM clientes;
```

---

**Después de ejecutar estos pasos, recarga la página y todo debería funcionar correctamente.** ✅


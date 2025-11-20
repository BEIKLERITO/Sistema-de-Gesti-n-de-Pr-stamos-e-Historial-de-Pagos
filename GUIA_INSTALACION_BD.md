# 📋 Guía Paso a Paso: Configuración de la Base de Datos

## ⚠️ IMPORTANTE: Lee esto primero
Esta guía te llevará paso a paso para configurar la base de datos del Sistema de Gestión de Préstamos en XAMPP.

---

## 📍 PASO 1: Iniciar XAMPP

1. **Abre el Panel de Control de XAMPP**
   - Busca "XAMPP Control Panel" en el menú de inicio de Windows
   - O navega a: `C:\xampp\xampp-control.exe`

2. **Inicia los servicios necesarios:**
   - Haz clic en el botón **"Start"** junto a **Apache**
   - Haz clic en el botón **"Start"** junto a **MySQL**
   
   ✅ **Verificación**: Ambos servicios deben mostrar el color **VERDE** y el texto "Running"

   ⚠️ **Si MySQL no inicia:**
   - Verifica que el puerto 3306 no esté en uso
   - Cierra otros programas que puedan usar MySQL (como MySQL Workbench)
   - Reinicia XAMPP como Administrador

---

## 📍 PASO 2: Abrir phpMyAdmin

1. **Abre tu navegador web** (Chrome, Firefox, Edge, etc.)

2. **Navega a phpMyAdmin:**
   ```
   http://localhost/phpmyadmin
   ```
   
   O también puedes hacer clic en el botón **"Admin"** junto a MySQL en el panel de XAMPP

3. **Verifica que puedas acceder:**
   - Deberías ver la interfaz de phpMyAdmin
   - Si aparece un error, verifica que Apache esté corriendo

---

## 📍 PASO 3: Crear la Base de Datos (Método 1: Importar SQL)

### Opción A: Importar el archivo SQL completo (RECOMENDADO)

1. **En phpMyAdmin, haz clic en la pestaña "Importar"** (arriba del menú)

2. **Haz clic en "Elegir archivo" o "Choose File"**

3. **Navega a la carpeta de tu proyecto:**
   ```
   C:\xampp\htdocs\Sistema-de-Gesti-n-de-Pr-stamos-e-Historial-de-Pagos\database\schema.sql
   ```

4. **Selecciona el archivo `schema.sql`**

5. **Configuración de importación:**
   - ✅ Asegúrate de que el formato esté en "SQL"
   - ✅ Deja las demás opciones por defecto
   - ✅ **NO marques** "Permitir la interrupción..." (déjalo desmarcado)

6. **Haz clic en el botón "Continuar" o "Go"** (abajo a la derecha)

7. **Espera a que termine la importación:**
   - Verás un mensaje verde: "La importación se ha realizado correctamente"
   - Deberías ver que se crearon 3 tablas: `clientes`, `prestamos`, `pagos`

---

## 📍 PASO 3: Crear la Base de Datos (Método 2: Manual)

Si prefieres crear la base de datos manualmente:

### 3.1. Crear la base de datos

1. **En phpMyAdmin, haz clic en "Nueva" o "New"** (menú izquierdo)

2. **Nombre de la base de datos:**
   ```
   sistema_prestamos
   ```

3. **Cotejamiento (Collation):**
   - Selecciona: `utf8mb4_unicode_ci`

4. **Haz clic en "Crear" o "Create"**

### 3.2. Crear las tablas

1. **Selecciona la base de datos `sistema_prestamos`** (haz clic en ella en el menú izquierdo)

2. **Haz clic en la pestaña "SQL"** (arriba)

3. **Abre el archivo `schema.sql`** con un editor de texto (Notepad, VS Code, etc.)

4. **Copia y pega el contenido** en el área de texto de phpMyAdmin

   ⚠️ **IMPORTANTE**: 
   - NO copies las líneas que dicen `CREATE DATABASE` y `USE sistema_prestamos`
   - Solo copia desde la línea que dice `-- Tabla: Clientes` en adelante

5. **Haz clic en "Continuar" o "Go"**

---

## 📍 PASO 4: Verificar que todo se creó correctamente

1. **En el menú izquierdo de phpMyAdmin, expande `sistema_prestamos`**

2. **Debes ver 3 tablas:**
   - ✅ `clientes`
   - ✅ `prestamos`
   - ✅ `pagos`

3. **Verifica que hay datos de ejemplo:**
   - Haz clic en la tabla `clientes`
   - Deberías ver 3 clientes de ejemplo
   - Haz clic en la tabla `prestamos`
   - Deberías ver 3 préstamos de ejemplo
   - Haz clic en la tabla `pagos`
   - Deberías ver 4 pagos de ejemplo

---

## 📍 PASO 5: Verificar la configuración de conexión

1. **Abre el archivo de configuración:**
   ```
   C:\xampp\htdocs\Sistema-de-Gesti-n-de-Pr-stamos-e-Historial-de-Pagos\config\database.php
   ```

2. **Verifica que los valores sean correctos:**
   ```php
   private $host = 'localhost';           // ✅ Correcto para XAMPP
   private $db_name = 'sistema_prestamos'; // ✅ Debe coincidir con el nombre de tu BD
   private $username = 'root';            // ✅ Usuario por defecto de XAMPP
   private $password = '';                // ✅ Vacío por defecto en XAMPP
   ```

3. **Si cambiaste la contraseña de MySQL en XAMPP:**
   - Edita la línea `private $password = '';`
   - Coloca tu contraseña entre las comillas: `private $password = 'tu_contraseña';`

---

## 📍 PASO 6: Probar la conexión

1. **Abre tu navegador y navega a:**
   ```
   http://localhost/Sistema-de-Gesti-n-de-Pr-stamos-e-Historial-de-Pagos/
   ```

2. **Si todo está bien:**
   - ✅ Verás la página principal del sistema
   - ✅ No aparecerán errores de conexión
   - ✅ Las estadísticas se cargarán correctamente

3. **Si aparece un error de conexión:**
   - Verifica que MySQL esté corriendo en XAMPP
   - Verifica que el nombre de la base de datos sea exactamente `sistema_prestamos`
   - Verifica las credenciales en `config/database.php`
   - Revisa los logs de error de PHP

---

## 🔧 Solución de Problemas Comunes

### ❌ Error: "Access denied for user 'root'@'localhost'"

**Solución:**
1. Abre phpMyAdmin
2. Ve a la pestaña "Cuentas de usuario" o "User accounts"
3. Verifica que el usuario `root` tenga todos los privilegios
4. O cambia la contraseña en `config/database.php`

### ❌ Error: "Unknown database 'sistema_prestamos'"

**Solución:**
1. Verifica que hayas creado la base de datos correctamente
2. Verifica que el nombre en `config/database.php` coincida exactamente
3. Importa nuevamente el archivo `schema.sql`

### ❌ Error: "Table doesn't exist"

**Solución:**
1. Verifica que hayas importado todas las tablas
2. Vuelve a importar el archivo `schema.sql` completo
3. Asegúrate de seleccionar la base de datos correcta antes de importar

### ❌ MySQL no inicia en XAMPP

**Solución:**
1. Cierra todos los programas que puedan usar MySQL
2. Abre el Administrador de tareas (Ctrl + Shift + Esc)
3. Busca procesos de MySQL y ciérralos
4. Reinicia XAMPP como Administrador (clic derecho → Ejecutar como administrador)

### ❌ Puerto 3306 ya está en uso

**Solución:**
1. Abre XAMPP Control Panel
2. Haz clic en "Config" junto a MySQL
3. Selecciona "my.ini"
4. Busca `port=3306` y cámbialo a otro puerto (ej: `port=3307`)
5. También actualiza `config/database.php` con el nuevo puerto:
   ```php
   private $host = 'localhost:3307';
   ```

---

## ✅ Checklist Final

Antes de continuar, verifica que:

- [ ] XAMPP está corriendo (Apache y MySQL en verde)
- [ ] Puedes acceder a phpMyAdmin (`http://localhost/phpmyadmin`)
- [ ] La base de datos `sistema_prestamos` existe
- [ ] Las 3 tablas están creadas (`clientes`, `prestamos`, `pagos`)
- [ ] Hay datos de ejemplo en las tablas
- [ ] El archivo `config/database.php` tiene las credenciales correctas
- [ ] Puedes acceder a la página principal sin errores

---

## 🎉 ¡Listo!

Si completaste todos los pasos y el checklist, tu base de datos está configurada correctamente.

**Siguiente paso**: Ahora puedes usar el sistema. Navega a:
```
http://localhost/Sistema-de-Gesti-n-de-Pr-stamos-e-Historial-de-Pagos/prestamos.php
```

---

**¿Necesitas ayuda?** Revisa la sección de "Solución de Problemas" o consulta el archivo `README.md` para más información.


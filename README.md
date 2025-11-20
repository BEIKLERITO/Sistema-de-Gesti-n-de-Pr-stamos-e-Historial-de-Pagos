# Sistema de Gestión de Préstamos e Historial de Pagos

## 📋 Descripción del Proyecto

Este sistema web permite gestionar préstamos, clientes e historial de pagos de manera eficiente y organizada. Está diseñado para instituciones financieras pequeñas, cooperativas o empresas que necesitan llevar un control detallado de sus operaciones crediticias.

### Problema que Resuelve

Las instituciones financieras pequeñas y medianas suelen manejar sus préstamos y pagos mediante hojas de cálculo o sistemas manuales, lo que genera:
- Dificultad para realizar seguimiento en tiempo real
- Errores en el cálculo de saldos pendientes
- Falta de historial organizado de pagos
- Tiempo excesivo en búsqueda de información

Este sistema resuelve estos problemas proporcionando una plataforma web completa que permite:
- Registrar y gestionar préstamos de forma centralizada
- Calcular automáticamente saldos pendientes
- Mantener un historial completo de pagos
- Visualizar el estado de cada préstamo en tiempo real

### Audiencia Objetivo

- **Instituciones financieras pequeñas y medianas**
- **Cooperativas de ahorro y crédito**
- **Empresas de préstamos informales**
- **Administradores y personal de crédito**

---

## 🎯 Objetivos del Proyecto

### Objetivo General
Desarrollar un sistema web funcional que permita gestionar préstamos y su historial de pagos de manera eficiente, utilizando tecnologías web modernas y buenas prácticas de desarrollo.

### Objetivos Específicos
1. Implementar operaciones CRUD completas para la gestión de préstamos
2. Establecer conexión segura a base de datos MySQL usando PDO con consultas preparadas
3. Desarrollar una interfaz responsiva y accesible usando Bootstrap
4. Implementar validación tanto en frontend como backend
5. Documentar el proceso de instalación y uso del sistema

---

## 🛠️ Tecnologías Utilizadas

- **Backend**: PHP 7.4+
- **Base de Datos**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **Framework CSS**: Bootstrap 5.3
- **Iconos**: Bootstrap Icons
- **Arquitectura**: MVC (Modelo-Vista-Controlador)

---

## 📊 Modelo de Base de Datos

### Diagrama ER

```
┌─────────────┐         ┌──────────────┐         ┌──────────┐
│  CLIENTES   │         │  PRÉSTAMOS   │         │   PAGOS   │
├─────────────┤         ├──────────────┤         ├──────────┤
│ id (PK)     │◄──┐     │ id (PK)      │◄──┐     │ id (PK)   │
│ dni (UK)    │   │     │ cliente_id   │   │     │ prestamo_ │
│ nombre      │   │     │ monto        │   │     │ id (FK)   │
│ apellido    │   │     │ tasa_interes │   │     │ monto_pago│
│ telefono    │   │     │ plazo_meses  │   │     │ fecha_pago│
│ email       │   │     │ fecha_prest. │   │     │ tipo_pago │
│ direccion   │   │     │ fecha_venc.  │   │     │ num_cuota │
│ estado      │   │     │ estado       │   │     │ observac. │
│ fecha_reg.  │   │     │ descripcion  │   │     │ fecha_reg.│
└─────────────┘   │     │ fecha_reg.   │   │     └──────────┘
                  │     └──────────────┘   │
                  └────────────────────────┘
```

### Descripción de Tablas

#### Tabla: `clientes`
Almacena la información de los clientes que solicitan préstamos.

| Campo | Tipo | Descripción |
|-------|------|-------------|
| id | INT (PK) | Identificador único del cliente |
| dni | VARCHAR(20) (UK) | Documento Nacional de Identidad |
| nombre | VARCHAR(100) | Nombre del cliente |
| apellido | VARCHAR(100) | Apellido del cliente |
| telefono | VARCHAR(20) | Número de teléfono |
| email | VARCHAR(100) | Correo electrónico |
| direccion | TEXT | Dirección del cliente |
| fecha_registro | TIMESTAMP | Fecha de registro en el sistema |
| estado | ENUM | Estado: 'activo' o 'inactivo' |

#### Tabla: `prestamos`
Almacena la información de los préstamos otorgados.

| Campo | Tipo | Descripción |
|-------|------|-------------|
| id | INT (PK) | Identificador único del préstamo |
| cliente_id | INT (FK) | Referencia al cliente |
| monto | DECIMAL(10,2) | Monto del préstamo |
| tasa_interes | DECIMAL(5,2) | Tasa de interés anual (%) |
| plazo_meses | INT | Plazo de pago en meses |
| fecha_prestamo | DATE | Fecha en que se otorgó el préstamo |
| fecha_vencimiento | DATE | Fecha de vencimiento del préstamo |
| estado | ENUM | Estado: 'pendiente', 'vigente', 'pagado', 'vencido', 'cancelado' |
| descripcion | TEXT | Descripción o notas adicionales |
| fecha_registro | TIMESTAMP | Fecha de registro |

#### Tabla: `pagos`
Almacena el historial de pagos realizados para cada préstamo.

| Campo | Tipo | Descripción |
|-------|------|-------------|
| id | INT (PK) | Identificador único del pago |
| prestamo_id | INT (FK) | Referencia al préstamo |
| monto_pago | DECIMAL(10,2) | Monto del pago realizado |
| fecha_pago | DATE | Fecha en que se realizó el pago |
| tipo_pago | ENUM | Tipo: 'cuota', 'abono', 'pago_total' |
| numero_cuota | INT | Número de cuota (si aplica) |
| observaciones | TEXT | Observaciones adicionales |
| fecha_registro | TIMESTAMP | Fecha de registro |

### Relaciones

- **clientes → préstamos**: Relación uno a muchos (un cliente puede tener múltiples préstamos)
- **préstamos → pagos**: Relación uno a muchos (un préstamo puede tener múltiples pagos)
- **Restricciones**: 
  - `ON DELETE RESTRICT` en préstamos (no se puede eliminar un cliente con préstamos)
  - `ON DELETE CASCADE` en pagos (si se elimina un préstamo, se eliminan sus pagos)

---

## 📦 Requisitos del Sistema

### Requisitos Mínimos

- **PHP**: Versión 7.4 o superior
- **MySQL**: Versión 5.7 o superior (o MariaDB 10.2+)
- **Servidor Web**: Apache 2.4+ o Nginx
- **Extensiones PHP requeridas**:
  - PDO
  - PDO_MySQL
  - JSON
  - mbstring

### Software Recomendado

- **XAMPP** (Windows/Mac/Linux) - Incluye Apache, MySQL y PHP
- **MAMP** (Mac/Windows) - Alternativa a XAMPP
- **WAMP** (Windows) - Stack WAMP para Windows

---

## 🚀 Instalación Local

### Paso 1: Clonar o Descargar el Proyecto

Si tienes Git instalado:
```bash
git clone <url-del-repositorio>
cd Sistema-de-Gesti-n-de-Pr-stamos-e-Historial-de-Pagos
```

O descarga el proyecto y extrae los archivos en tu carpeta de servidor web.

### Paso 2: Configurar el Servidor Web

#### Para XAMPP:
1. Copia la carpeta del proyecto a `C:\xampp\htdocs\` (Windows) o `/Applications/XAMPP/htdocs/` (Mac)
2. Inicia XAMPP y activa los servicios Apache y MySQL

#### Para MAMP:
1. Copia la carpeta del proyecto a `C:\MAMP\htdocs\` (Windows) o `/Applications/MAMP/htdocs/` (Mac)
2. Inicia MAMP y activa los servicios Apache y MySQL

### Paso 3: Crear la Base de Datos

1. Abre phpMyAdmin (generalmente en `http://localhost/phpmyadmin`)
2. Importa el archivo SQL:
   - Haz clic en "Importar"
   - Selecciona el archivo `database/schema.sql`
   - Haz clic en "Continuar"

**O ejecuta manualmente:**

```sql
-- Conecta a MySQL desde la línea de comandos o phpMyAdmin
mysql -u root -p

-- Ejecuta el contenido del archivo schema.sql
source database/schema.sql;
```

### Paso 4: Configurar la Conexión a la Base de Datos

Edita el archivo `config/database.php` y ajusta las credenciales si es necesario:

```php
private $host = 'localhost';
private $db_name = 'sistema_prestamos';
private $username = 'root';      // Cambia si es necesario
private $password = '';           // Cambia si tienes contraseña
```

### Paso 5: Verificar Permisos

Asegúrate de que el servidor web tenga permisos de lectura en todas las carpetas del proyecto.

### Paso 6: Acceder al Sistema

Abre tu navegador web y accede a:
```
http://localhost/Sistema-de-Gesti-n-de-Pr-stamos-e-Historial-de-Pagos/
```

O si está en la raíz de htdocs:
```
http://localhost/
```

---

## 📁 Estructura del Proyecto

```
Sistema-de-Gesti-n-de-Pr-stamos-e-Historial-de-Pagos/
│
├── api/                    # Endpoints API REST
│   ├── prestamos.php      # CRUD de préstamos
│   └── clientes.php       # Lista de clientes
│
├── assets/                 # Recursos estáticos
│   ├── css/
│   │   └── style.css      # Estilos personalizados
│   └── js/
│       ├── prestamos.js   # Lógica de préstamos
│       └── index.js       # Lógica de inicio
│
├── config/                 # Configuración
│   └── database.php       # Conexión a BD
│
├── database/               # Scripts de base de datos
│   └── schema.sql         # Esquema completo
│
├── models/                 # Modelos de datos
│   └── Prestamo.php       # Modelo de préstamos
│
├── index.php              # Página principal
├── prestamos.php          # Gestión de préstamos
├── clientes.php           # Gestión de clientes (placeholder)
├── pagos.php              # Gestión de pagos (placeholder)
│
└── README.md              # Este archivo
```

---

## 🔧 Funcionalidades Implementadas

### ✅ Operaciones CRUD de Préstamos

- **Crear**: Formulario modal para registrar nuevos préstamos
- **Leer**: Tabla con todos los préstamos y su información
- **Actualizar**: Edición de préstamos existentes
- **Eliminar**: Eliminación con confirmación

### ✅ Validación

- **Frontend**: Validación en tiempo real con JavaScript
- **Backend**: Validación de datos en PHP antes de guardar
- **Mensajes claros**: Alertas informativas para el usuario

### ✅ Interfaz Responsiva

- Diseño adaptativo con Bootstrap 5
- Navegación móvil con menú hamburguesa
- Tablas responsivas
- Formularios accesibles

### ✅ Características Adicionales

- Cálculo automático de fecha de vencimiento
- Visualización de saldo pendiente
- Estados de préstamos con badges de colores
- Estadísticas en la página principal

---

## 🔒 Seguridad

- **Consultas preparadas**: Uso de PDO con parámetros enlazados para prevenir SQL Injection
- **Validación de datos**: Sanitización de entrada en frontend y backend
- **Escape de HTML**: Uso de `htmlspecialchars()` para prevenir XSS
- **Validación de tipos**: Verificación de tipos de datos antes de procesar

---

## 📝 Uso del Sistema

### Crear un Préstamo

1. Navega a "Préstamos" en el menú
2. Haz clic en "Nuevo Préstamo"
3. Completa el formulario:
   - Selecciona un cliente
   - Ingresa el monto
   - Define la tasa de interés y plazo
   - Las fechas se calculan automáticamente
4. Haz clic en "Guardar"

### Editar un Préstamo

1. En la tabla de préstamos, haz clic en el botón de editar (lápiz)
2. Modifica los campos necesarios
3. Guarda los cambios

### Eliminar un Préstamo

1. Haz clic en el botón de eliminar (papelera)
2. Confirma la eliminación en el modal

---

## 🐛 Solución de Problemas

### Error de conexión a la base de datos

- Verifica que MySQL esté ejecutándose
- Revisa las credenciales en `config/database.php`
- Asegúrate de que la base de datos `sistema_prestamos` exista

### Página en blanco

- Verifica los logs de error de PHP
- Asegúrate de que todas las extensiones PHP estén habilitadas
- Revisa los permisos de archivos

### Errores 404

- Verifica que la URL sea correcta
- Asegúrate de que el proyecto esté en la carpeta correcta de htdocs

---

## 📄 Licencia

Este proyecto es de uso educativo y está disponible para fines académicos.

---

## 👨‍💻 Autor

Desarrollado como proyecto académico para el curso de Desarrollo Web.

---

## 🔮 Futuras Mejoras

- [ ] CRUD completo para clientes
- [ ] CRUD completo para pagos
- [ ] Sistema de autenticación de usuarios
- [ ] Reportes y gráficos
- [ ] Exportación a PDF/Excel
- [ ] Notificaciones de vencimientos
- [ ] Cálculo automático de cuotas
- [ ] Dashboard con métricas avanzadas

---

## 📞 Soporte

Para consultas o problemas, revisa la documentación o contacta al desarrollador.

---

**Versión**: 1.0.0  
**Última actualización**: 2024


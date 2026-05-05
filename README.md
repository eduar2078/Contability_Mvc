# 📊 Contability Demo

Sistema de contabilidad personal desarrollado en **PHP puro** con arquitectura MVC personalizada, Query Builder propio y conexión a **SQL Server** mediante PDO. Sin frameworks externos en el backend.

---

## 🏗️ Arquitectura del Proyecto

```
ContabilityDemo/
├── index.php                        # Punto de entrada único (Front Controller)
├── Autoload.php                     # Autoloader PSR-4 personalizado
├── .htaccess                        # Reescritura de URLs para Apache
├── app/
│   ├── App.php                      # Router principal (Front Controller pattern)
│   ├── login.php                    # Vista del formulario de autenticación
│   ├── config/
│   │   ├── app.php                  # Configuración activa (en .gitignore)
│   │   └── app.example.php          # Plantilla de configuración para el equipo
│   ├── database/
│   │   ├── Connection.php           # Singleton PDO con fallback multi-servidor
│   │   └── Database.php             # Query Builder (Fluent Interface)
│   ├── helpers/
│   │   └── Auth.php                 # Control de acceso y verificación de roles
│   ├── controllers/
│   │   ├── HomeController.php       # Dashboard (carga catálogos de BD)
│   │   ├── UserController.php       # Login / Logout con bcrypt
│   │   └── AjaxController.php       # API interna JSON (balances, transacciones)
│   ├── models/
│   │   ├── UserModel.php            # Consultas de la tabla Usuarios
│   │   ├── TransacionModel.php      # CRUD completo de Transacciones
│   │   ├── CuentasModel.php         # CRUD de Cuentas financieras
│   │   ├── PrestamoModel.php        # Consulta de Préstamos activos
│   │   ├── HomeModel.php            # Resúmenes para el dashboard (SSR)
│   │   ├── CategoriasModel.php      # Catálogo de categorías
│   │   ├── EstadoModel.php          # Catálogo de estados
│   │   ├── TipoCuentaModel.php      # Catálogo de tipos de cuenta
│   │   └── TipoMovimientoModel.php  # Catálogo de tipos de movimiento
│   └── views/
│       ├── inc/
│       │   ├── head.php             # HTML <head> + assets CSS/JS
│       │   ├── footer.php           # Cierre HTML + scripts
│       │   ├── header.php           # Barra superior de navegación
│       │   ├── sidebar.php          # Menú lateral
│       │   └── update.php           # Modal de notificaciones
│       ├── content/
│       │   └── dashboard.home.php   # Vista principal del dashboard
│       ├── css/
│       │   └── style.css            # Estilos personalizados
│       ├── js/
│       │   ├── app.js               # Funciones globales JavaScript
│       │   ├── Home.js              # Lógica del dashboard (AJAX calls)
│       │   ├── charts.js            # Configuración de Chart.js
│       │   ├── login.js             # Validación del formulario de login
│       │   └── navbar.js            # Comportamiento del menú
│       ├── bootstrap/               # Bootstrap 5 (bundle local)
│       └── fontawesome/             # Font Awesome 6 (local)
```

---

## 🔄 Flujo de Peticiones

```
Navegador
   │
   ▼
index.php
   │  1. Carga app/config/app.php  → sesión, constantes, DB_SERVERS
   │  2. Carga Autoload.php        → registra el autoloader PSR-4
   ▼
App::run()  ←  Front Controller / Router
   │
   ├─ ?controller=Ajax&action=*
   │       └─ AjaxController::{action}Action()
   │          Requiere sesión activa (HTTP 403 si no hay sesión)
   │          Siempre responde JSON
   │
   ├─ ?controller=Public&action=*  (sin sesión)
   │       └─ PublicController::{action}Action()
   │
   ├─ Sin sesión activa
   │       └─ UserController::loginAction()  → muestra formulario
   │
   └─ Con sesión + ruta válida
           └─ {Controller}::{action}Action()
                   │
                   ├─ require app/views/inc/head.php
                   ├─ Ejecuta el action (carga datos de BD)
                   └─ require app/views/inc/footer.php
```

---

## ⚙️ Instalación

### Requisitos

| Componente | Versión mínima |
|------------|----------------|
| PHP        | 8.1+           |
| Extensión  | `php_pdo_sqlsrv` |
| SQL Server | 2016+ o Azure SQL |
| Servidor   | Apache (mod_rewrite) o Nginx |

### Pasos

```bash
# 1. Clona el repositorio
git clone https://github.com/tu-usuario/contability-demo.git
cd contability-demo

# 2. Copia el archivo de configuración
cp app/config/app.example.php app/config/app.php

# 3. Edita app/config/app.php con tus credenciales
#    o configura las variables de entorno (ver sección siguiente)
```

### Variables de Entorno (recomendado)

```env
DB_HOST=192.168.1.100\SQLEXPRESS
DB_NAME=ContabilityDB
DB_USER=sa
DB_PASS=tu_contraseña_segura
DB_ENCRYPT=yes
DB_TRUSTED=no
```

> ⚠️ **Nunca** commitees `app/config/app.php` con credenciales reales.  
> Está incluido en `.gitignore`. Usa `app.example.php` como referencia.

---

## 🗄️ Estructura de Base de Datos

### Tablas principales

| Tabla | Columnas clave | Descripción |
|-------|----------------|-------------|
| `Usuarios` | id, nombre, password_hash, activo | Usuarios del sistema |
| `Cuentas` | id, usuario_id, nombre, tipo_cuenta, descripcion, estado | Cuentas financieras |
| `Transacciones` | id, usuario_id, cuenta_id, cuenta_destino_id, categoria_id, tipo, monto, descripcion, estado, creado_en | Movimientos financieros |
| `Prestamos` | id, usuario_id, estado, ... | Préstamos del usuario |

### Tablas de catálogo (maestros)

| Tabla | Columnas | Descripción |
|-------|----------|-------------|
| `categorias` | id, nombre, estado | Categorías de transacciones |
| `estados` | id, tipo_estado, estado | Estados del sistema |
| `Tipo_cuenta` | id, nombre, estado | Tipos de cuenta (Ahorros, Corriente, etc.) |
| `mm_tipo_movimiento` | id, tipo_movimiento, estado | Tipos de movimiento (Ingreso=1, Egreso=2) |

### Tipos de movimiento

| ID | Descripción |
|----|-------------|
| 1  | Ingreso     |
| 2  | Egreso      |
| 3  | Transferencia |

### Contraseñas (bcrypt)

Las contraseñas se almacenan con **bcrypt** via `password_hash()`.

Para crear un usuario de prueba desde PHP:
```php
echo password_hash('demo1234', PASSWORD_BCRYPT);
// Copia el hash y haz el INSERT en la tabla Usuarios
```

Desde SQL Server:
```sql
INSERT INTO Usuarios (nombre, password_hash, activo)
VALUES ('demo', '$2y$10$...hash_generado_por_php...', 1);
```

---

## 🔌 API AJAX Interna

Todas las rutas requieren sesión activa y responden `Content-Type: application/json`.

### Transacciones

| Endpoint | Método | Parámetros POST | Descripción |
|----------|--------|-----------------|-------------|
| `?controller=Ajax&action=getmontomes` | POST | `anterior`, `hoy` | Suma de ingresos del mes |
| `?controller=Ajax&action=getmontomesegresos` | POST | `anterior`, `hoy` | Suma de egresos del mes |
| `?controller=Ajax&action=getbalancetotal` | POST | — | Balance neto total |
| `?controller=Ajax&action=getVerTransacciones` | POST | `filtroCuenta`, `filtroCategoria`, `filtroTipoCuenta`, `fecha_desde`, `fecha_hasta` | Lista filtrada |
| `?controller=Ajax&action=setTransaction` | POST | Ver AjaxController | Registrar transacción |
| `?controller=Ajax&action=getEditTransaction` | POST | `idTransaccion` | Datos para editar |
| `?controller=Ajax&action=updateTransaction` | POST | Ver AjaxController | Actualizar transacción |
| `?controller=Ajax&action=deleteTransaction` | POST | `id` | Soft delete (estado=3) |

### Cuentas

| Endpoint | Método | Parámetros POST | Descripción |
|----------|--------|-----------------|-------------|
| `?controller=Ajax&action=getCounts` | POST | — | Cuentas activas |
| `?controller=Ajax&action=getAllcountUser` | POST | — | Todas las cuentas |
| `?controller=Ajax&action=getCountsUser` | POST | `tipo_cuenta`, `estado` | Cuentas filtradas |
| `?controller=Ajax&action=setCreateaacount` | POST | `input_create_aacount`, `select_create_aacount`, `description_create_aacount` | Crear cuenta |

### Préstamos

| Endpoint | Método | Parámetros POST | Descripción |
|----------|--------|-----------------|-------------|
| `?controller=Ajax&action=getPrestamos` | POST | — | Conteo de préstamos activos |

---

## 🧱 Capa de Base de Datos

### Connection.php — Singleton PDO

```php
// Uso interno (los modelos lo llaman automáticamente)
$pdo = Connection::connect(); // Retorna la misma instancia siempre

// Soporta múltiples servidores con fallback automático:
// Si el servidor principal falla, intenta el siguiente en DB_SERVERS
```

### Database.php — Query Builder (Fluent Interface)

```php
// SELECT con WHERE
$this->get("Usuarios", ["id", "nombre"])
     ->where(["activo"], ["="], [])
     ->execute([1]);

// SELECT con JOIN y BETWEEN
$this->get("Transacciones", ["SUM(monto) AS total"])
     ->where(["usuario_id", "tipo"], ["=", "="], ["AND"])
     ->whereBetween("creado_en")
     ->execute([$userId, 1, $fechaInicio, $fechaFin]);

// INSERT
$this->set("Cuentas", ["usuario_id", "nombre", "estado"])
     ->execute([$userId, "Bancolombia", 1]);

// UPDATE
$this->put("Transacciones", ["estado"])
     ->where(["id"], ["="], [])
     ->execute([3, $transaccionId]);

// DELETE (físico - usar con precaución, preferir soft delete)
$this->delete("Tabla")
     ->where(["id"], ["="], [])
     ->execute([$id]);
```

---

## 🔐 Seguridad Implementada

| Medida | Implementación |
|--------|----------------|
| SQL Injection | Prepared Statements en todos los queries |
| Contraseñas | `password_hash()` / `password_verify()` (bcrypt) |
| Session Fixation | `session.use_only_cookies` + `session.use_strict_mode` |
| Session Hijacking | Regeneración de ID cada 30 min |
| Acceso no autorizado | `Auth::allow()` en controladores protegidos |
| AJAX sin sesión | HTTP 403 + JSON de error |
| Errores en producción | `APP_DEBUG` oculta errores en IPs públicas |
| URL manipulation | Validación de controller/action antes de instanciar |

---

## 📦 Patrones de Diseño

| Patrón | Archivo | Descripción |
|--------|---------|-------------|
| **Singleton** | `Connection.php` | Una sola conexión PDO reutilizada |
| **Front Controller** | `App.php` | Todas las peticiones pasan por un punto único |
| **MVC** | Estructura general | Separación Models / Views / Controllers |
| **Fluent Interface** | `Database.php` | Query builder encadenable |
| **Template Method** | `head.php` + `footer.php` | Envuelven cada vista |
| **Lazy Initialization** | `AjaxController.php` | Modelos instanciados solo cuando se usan |

---

## 🛠️ Stack Tecnológico

| Capa | Tecnología |
|------|-----------|
| Backend | PHP 8.1+ (sin frameworks) |
| Base de datos | SQL Server / PDO sqlsrv |
| Frontend | Bootstrap 5, jQuery 3.7, Chart.js |
| Iconos | Font Awesome 6 |
| Alertas | SweetAlert2 |
| Tablas | DataTables (por instalar) |
| Selectores | Select2 (por instalar) |

---

## 🚀 Próximas Mejoras (TODO)

- [ ] `updateTransaction()`: migrar de `set()` (INSERT) a `put()` (UPDATE real)
- [ ] Agregar validación de tipos en AjaxController (actualmente se confía en los POST)
- [ ] Implementar CSRF tokens en formularios AJAX
- [ ] Completar la tabla `Prestamos` con más campos y operaciones
- [ ] Agregar paginación en `getVerTransacciones()`
- [ ] Unificar nombre de columna `activa` vs `estado` en tabla `Cuentas`

---

## 📄 Licencia

Este proyecto es un **demo educativo**. Libre para uso, aprendizaje y adaptación.

---

*Desarrollado con PHP puro — sin frameworks, sin magia negra.*

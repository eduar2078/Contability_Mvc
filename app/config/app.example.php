<?php
/* =========================================================
 |  app.php — Configuración Global de la Aplicación
 |=========================================================
 |
 |  Este archivo es el PUNTO DE ENTRADA DE CONFIGURACIÓN.
 |  Es incluido por index.php antes de cualquier otra cosa.
 |
 |  RESPONSABILIDADES:
 |  1. Configuración de sesión (antes de session_start)
 |  2. Inicio de sesión seguro
 |  3. Cabeceras HTTP y zona horaria
 |  4. Definición de constantes globales (APP_URL, rutas, etc.)
 |  5. Configuración de base de datos (DB_SERVERS)
 |  6. Regeneración de sesión anti-hijacking
 |
 |  ⚠️  SEGURIDAD - VARIABLES DE BASE DE DATOS:
 |  En producción, NUNCA commitees credenciales reales.
 |  Usa variables de entorno o un archivo .env en .gitignore:
 |
 |     DB_HOST=tu_servidor
 |     DB_NAME=tu_base_de_datos
 |     DB_USER=tu_usuario
 |     DB_PASS=tu_contraseña
 |
 |  Y cárgalas con: $_ENV['DB_HOST'] o getenv('DB_HOST')
 |=========================================================*/

// ----------------------------------------------------------
//  1. SEGURIDAD BÁSICA DE SESIÓN (ANTES de session_start)
// ----------------------------------------------------------
// Fuerza el uso de cookies para sesiones (evita session fixation)
ini_set('session.use_only_cookies', 1);
// Rechaza IDs de sesión que no fueron generados por el servidor
ini_set('session.use_strict_mode', 1);

// ----------------------------------------------------------
//  2. INICIO DE SESIÓN
// ----------------------------------------------------------
// Nombre personalizado de la cookie de sesión
session_name("CONTABILITY_DEMO_SESSION");
session_start();

// ----------------------------------------------------------
//  3. CABECERAS HTTP Y ZONA HORARIA
// ----------------------------------------------------------
header("Content-Type: text/html; charset=utf-8");
date_default_timezone_set("America/Bogota"); // Cambia según tu región

// ----------------------------------------------------------
//  4. URL BASE DE LA APLICACIÓN (auto-detectada)
// ----------------------------------------------------------
// Detecta si la conexión es HTTPS o HTTP
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    ? 'https://'
    : 'http://';

// Omite el puerto si es estándar (80 o 443)
$port = ($_SERVER['SERVER_PORT'] == 80 || $_SERVER['SERVER_PORT'] == 443)
    ? ''
    : ':' . $_SERVER['SERVER_PORT'];

// APP_URL es la base para todos los enlaces internos
define(
    "APP_URL",
    $protocol . $_SERVER['SERVER_NAME'] . $port . "/"
);

// Nombre de la clave en $_SESSION para identificar la sesión de este sistema
define("APP_SESSION_NAME", "CONTABILITY_DEMO");

// ----------------------------------------------------------
//  5. DATOS GENERALES DE LA APLICACIÓN
// ----------------------------------------------------------
define("APP_NAME", "CONTABILITY DEMO");
define("APP_ENV",  "development"); // Cambiar a "production" en producción

// ----------------------------------------------------------
//  6. RUTAS DE RECURSOS ESTÁTICOS
// ----------------------------------------------------------
// Todas las rutas apuntan a carpetas dentro de app/views/
define("PATH_VIEWS",       APP_URL . "app/views/");
define("PATH_IMG",         APP_URL . "app/views/img/");
define("PATH_BOOTSTRAP",   APP_URL . "app/views/bootstrap/");
define("PATH_DATATABLES",  APP_URL . "app/views/datatables/");  // Instalar DataTables
define("PATH_CSS",         APP_URL . "app/views/css/");
define("PATH_JS",          APP_URL . "app/views/js/");
define("PATH_FONTAWESOME", APP_URL . "app/views/fontawesome/");
define("PATH_SELECT2",     APP_URL . "app/views/select2/");      // Instalar Select2
define("PATH_DOCUMENTS",   APP_URL . "app/views/documents/");

// ----------------------------------------------------------
//  7. CONFIGURACIÓN DE BASE DE DATOS
// ----------------------------------------------------------
/*
 *  DB_SERVERS es un array de configuraciones.
 *  El sistema intenta cada una en orden (fallback automático).
 *
 *  Campos de cada config:
 *   - server   : IP o nombre del servidor SQL Server
 *   - database : Nombre de la base de datos
 *   - user     : Usuario SQL (ignorado si trusted = 'yes')
 *   - password : Contraseña SQL (ignorada si trusted = 'yes')
 *   - encrypt  : 'yes' para cifrar la conexión (recomendado)
 *   - trusted  : 'yes' = Windows Auth | 'no' = SQL Auth
 *
 *  ⚠️  DEMO: Reemplaza estos valores con variables de entorno
 *  o un archivo de configuración fuera del repositorio.
 */
define('DB_SERVERS', [
    [
        'server'   => getenv('DB_HOST')     ?: 'SERVIDOR_SQL_SERVER',   // Ej: 192.168.1.100 o MYSERVER\SQLEXPRESS
        'database' => getenv('DB_NAME')     ?: 'NOMBRE_BASE_DE_DATOS',
        'user'     => getenv('DB_USER')     ?: 'USUARIO_SQL',
        'password' => getenv('DB_PASS')     ?: 'CONTRASEÑA_SQL',
        'encrypt'  => getenv('DB_ENCRYPT')  ?: 'yes',
        'trusted'  => getenv('DB_TRUSTED')  ?: 'no',
    ],
    // Puedes agregar servidores de respaldo aquí:
    // [
    //     'server'   => 'SERVIDOR_BACKUP',
    //     'database' => 'NOMBRE_BASE_DE_DATOS',
    //     'user'     => 'USUARIO_SQL',
    //     'password' => 'CONTRASEÑA_SQL',
    //     'encrypt'  => 'yes',
    //     'trusted'  => 'no',
    // ],
]);

// ----------------------------------------------------------
//  8. REGENERACIÓN DE SESIÓN (Anti Session Hijacking)
// ----------------------------------------------------------
// Cada 30 minutos se regenera el ID de sesión para reducir
// el riesgo de que un atacante use un ID de sesión robado.
if (!isset($_SESSION['CREATED'])) {
    $_SESSION['CREATED'] = time();
} elseif (time() - $_SESSION['CREATED'] > 1800) {
    session_regenerate_id(true);  // Crea nuevo ID, invalida el anterior
    $_SESSION['CREATED'] = time();
}

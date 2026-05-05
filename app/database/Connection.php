<?php
/**
 * ============================================================
 *  Connection.php — Gestión de Conexión a Base de Datos
 * ============================================================
 *
 *  PROPÓSITO:
 *  Clase estática (Singleton) que gestiona la conexión PDO
 *  hacia SQL Server. Soporta múltiples servidores (principal +
 *  respaldos) definidos en la constante DB_SERVERS de app.php.
 *
 *  PATRÓN DE DISEÑO: Singleton
 *  - La conexión se crea UNA SOLA VEZ (primera llamada a connect())
 *  - Las llamadas siguientes reutilizan la misma instancia PDO
 *  - reset() destruye la instancia para forzar reconexión
 *
 *  DRIVER: php_pdo_sqlsrv (requiere habilitarlo en php.ini)
 *
 *  ⚠️  CREDENCIALES:
 *  Las credenciales reales NO deben estar hardcodeadas.
 *  Usa variables de entorno (.env) o un archivo de config
 *  que esté en .gitignore. Ver app/config/app.php.
 * ============================================================
 */

namespace app\database;

use PDO;
use PDOException;

class Connection
{
    /** @var PDO|null  Instancia Singleton de la conexión */
    private static ?PDO $connection = null;

    /**
     * connect() — Retorna la conexión PDO activa.
     *
     * Intenta los servidores de DB_SERVERS en orden (fallback).
     * Si todos fallan, detiene la app y retorna JSON de error.
     */
    public static function connect(): PDO
    {
        if (self::$connection !== null) {
            return self::$connection;
        }

        $lastException = null;

        foreach (DB_SERVERS as $index => $config) {
            try {
                // DSN para SQL Server: sqlsrv:Server=HOST;Database=DBNAME;Encrypt=...
                $dsn = "sqlsrv:Server={$config['server']};Database={$config['database']};Encrypt={$config['encrypt']};TrustServerCertificate=yes";

                // trusted='yes' → Windows Auth (sin user/pass)
                // trusted='no'  → SQL Auth (user + password)
                $user     = $config['trusted'] === 'yes' ? null : $config['user'];
                $password = $config['trusted'] === 'yes' ? null : $config['password'];

                self::$connection = new PDO($dsn, $user, $password, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]);

                if ($index > 0) {
                    error_log("[" . APP_NAME . "] Conectado al servidor de respaldo #{$index}: {$config['server']}");
                }

                return self::$connection;

            } catch (PDOException $e) {
                $lastException = $e;
                error_log("[" . APP_NAME . "] Fallo servidor #{$index} ({$config['server']}): " . $e->getMessage());
            }
        }

        error_log("[" . APP_NAME . "] Todos los servidores fallaron: " . $lastException->getMessage());
        die(json_encode(['status' => false, 'msg' => $lastException->getMessage()]));
    }

    /**
     * reset() — Destruye la conexión actual (útil en tests).
     */
    public static function reset(): void
    {
        self::$connection = null;
    }
}

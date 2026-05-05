<?php
/**
 * ============================================================
 *  UserModel.php — Modelo de Usuarios
 * ============================================================
 *
 *  PROPÓSITO:
 *  Gestiona las consultas de base de datos relacionadas con la
 *  tabla `Usuarios`. Es extendida por UserController para
 *  simplificar el acceso sin necesitar instanciar el modelo
 *  explícitamente desde el controlador.
 *
 *  TABLA PRINCIPAL: Usuarios
 *  ┌─────────────────────────────────────────────────────────┐
 *  │ id            INT  PK IDENTITY                          │
 *  │ nombre        NVARCHAR(100)  (nombre de usuario/login)  │
 *  │ password_hash NVARCHAR(255)  (hash bcrypt)              │
 *  │ activo        INT  (1 = activo, 0 = inactivo)           │
 *  └─────────────────────────────────────────────────────────┘
 *
 *  SEGURIDAD DE CONTRASEÑAS:
 *  Las contraseñas NUNCA se almacenan en texto plano.
 *  Se usa bcrypt via password_hash() al registrar y
 *  password_verify() al autenticar (ver UserController).
 *
 *  Para crear un usuario de prueba en SQL Server:
 *    INSERT INTO Usuarios (nombre, password_hash, activo)
 *    VALUES ('admin', '<hash_generado_por_php>', 1);
 *
 *  Hash de ejemplo (contraseña: "demo1234"):
 *    php -r "echo password_hash('demo1234', PASSWORD_BCRYPT);"
 * ============================================================
 */

namespace app\models;

use app\database\Database;

class UserModel extends Database
{
    /**
     * getUser() — Buscar un usuario por nombre y estado activo
     *
     * Retorna el registro completo del usuario si existe y está activo.
     * Se usa en UserController::loginAction() para verificar credenciales.
     *
     * @param string $nombre  Nombre de usuario (login) enviado desde el formulario
     * @param int    $activo  Estado del usuario (1 = activo, 0 = inactivo)
     * @return array          Array con los datos del usuario o array vacío si no existe
     *
     * SQL generado:
     *   SELECT * FROM Usuarios
     *   WHERE nombre = ? AND activo = ?
     *   Parámetros: [$nombre, $activo]
     *
     * NOTA SEGURIDAD:
     * - La verificación del password NO se hace aquí (es responsabilidad
     *   del controlador con password_verify()).
     * - Buscar por nombre + activo evita que usuarios desactivados accedan.
     * - Un resultado vacío y uno con password incorrecto retornan el
     *   mismo mensaje de error genérico (evita enumeración de usuarios).
     */
    public function getUser(string $nombre, int $activo): array
    {
        $response = $this->get("Usuarios")
            ->where(["nombre", "activo"], ["=", "="], ["AND"])
            ->execute([$nombre, $activo]);

        return $response;
    }
}

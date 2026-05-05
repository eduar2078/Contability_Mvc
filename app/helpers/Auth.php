<?php
/**
 * ============================================================
 *  Auth.php — Helper de Autenticación y Control de Acceso
 * ============================================================
 *
 *  PROPÓSITO:
 *  Clase utilitaria estática que centraliza la lógica de
 *  verificación de sesión y control de acceso por roles.
 *  Es utilizada al inicio de cada controlador protegido.
 *
 *  MÉTODOS:
 *  ┌───────────────────────────────────────────────────────┐
 *  │ check()         → bool: ¿Hay sesión activa?           │
 *  │ allow()         → void: Redirige si NO hay sesión     │
 *  │ role($roles)    → void: Redirige si el rol no coincide│
 *  └───────────────────────────────────────────────────────┘
 *
 *  USO EN CONTROLADORES:
 *
 *  // Cualquier usuario logueado:
 *  public function __construct() {
 *      Auth::allow();
 *  }
 *
 *  // Solo roles específicos:
 *  public function __construct() {
 *      Auth::role(['admin', 'contador']);
 *  }
 *
 *  DEPENDENCIAS:
 *  - Constante APP_SESSION_NAME definida en app/config/app.php
 *  - Constante APP_URL definida en app/config/app.php
 *  - $_SESSION["ACCESS_CONTABILITY_DEMO"] establecido en login
 *  - $_SESSION["ROL_CONTABILITY_DEMO"] establecido en login (para roles)
 * ============================================================
 */

namespace app\helpers;

class Auth
{
    /**
     * check() — Verifica si hay una sesión activa
     *
     * @return bool  true si el usuario está autenticado, false si no
     *
     * Condición: la clave ACCESS_{APP_SESSION_NAME} debe existir
     * en $_SESSION y ser explícitamente true.
     * Esto evita que valores truthy accidentales abran el acceso.
     */
    public static function check(): bool
    {
        return isset($_SESSION["ACCESS_" . APP_SESSION_NAME]) &&
            $_SESSION["ACCESS_" . APP_SESSION_NAME] === true;
    }

    /**
     * allow() — Protege un controlador para usuarios logueados
     *
     * Si no hay sesión activa → redirige a la raíz (login).
     * Si hay sesión → no hace nada (el controlador continúa).
     *
     * @return void
     */
    public static function allow(): void
    {
        if (!self::check()) {
            header("Location: " . APP_URL);
            exit;
        }
    }

    /**
     * role() — Protege un controlador para roles específicos
     *
     * Primero verifica que haya sesión activa.
     * Luego verifica que el rol del usuario esté en la lista permitida.
     * Si alguna condición falla → redirige a la raíz.
     *
     * @param array $roles  Lista de roles permitidos, ej: ['admin', 'contador']
     * @return void
     *
     * Nota: El rol debe estar guardado en $_SESSION["ROL_APP_SESSION_NAME"]
     * durante el proceso de login en UserController.
     */
    public static function role(array $roles): void
    {
        // Primero: debe haber sesión
        if (!self::check()) {
            header("Location: " . APP_URL);
            exit;
        }

        // Segundo: el rol del usuario debe estar en la lista permitida
        if (!in_array($_SESSION["ROL_" . APP_SESSION_NAME], $roles)) {
            header("Location: " . APP_URL);
            exit;
        }
    }
}

<?php
/**
 * ============================================================
 *  UserController.php — Autenticación de Usuarios
 * ============================================================
 *
 *  PROPÓSITO:
 *  Maneja el inicio y cierre de sesión de la aplicación.
 *  Es la puerta de entrada para usuarios no autenticados.
 *
 *  HERENCIA:
 *  Extiende UserModel para acceder directamente a getUser()
 *  sin necesitar instanciar el modelo explícitamente.
 *  (Patrón: Controller hereda Model para simplificar el código)
 *
 *  ACCIONES:
 *  ┌──────────────────────────────────────────────────────┐
 *  │ loginAction()  → GET: muestra el formulario          │
 *  │                → POST: valida credenciales y loguea  │
 *  │ logoutAction() → Destruye la sesión y redirige       │
 *  └──────────────────────────────────────────────────────┘
 *
 *  SEGURIDAD DEL LOGIN:
 *  - Las contraseñas se almacenan como hash bcrypt en la BD
 *  - Se usa password_verify() para comparar (nunca comparación directa)
 *  - La sesión se crea solo si el hash coincide
 *  - Un mensaje de error genérico evita enumerar usuarios válidos
 * ============================================================
 */

namespace app\controllers;

use app\models\UserModel;

class UserController extends UserModel
{
    /**
     * loginAction()
     * ─────────────
     * GET:  Renderiza el formulario de login (app/login.php)
     * POST: Valida credenciales y crea la sesión si son correctas
     *
     * Variables disponibles en la vista:
     *   $error → string|null  Mensaje de error si el login falló
     */
    public function loginAction(): void
    {
        // Si ya hay sesión activa, redirige directo al dashboard
        if (!empty($_SESSION["ACCESS_" . APP_SESSION_NAME])) {
            header("Location: " . APP_URL . "?controller=Home&action=dashboard");
            exit;
        }

        $error = null;

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $usuario  = trim($_POST["usuario"]  ?? '');
            $password = trim($_POST["password"] ?? '');

            // Validación básica: campos no vacíos
            if ($usuario === '' || $password === '') {
                $error = "Todos los campos son obligatorios";
            } else {
                // Busca el usuario por nombre en la tabla Usuarios (activo = 1)
                // getUser() viene de UserModel (clase padre)
                $response = $this->getUser($usuario, 1);

                if (!empty($response)) {
                    $user = $response[0];

                    // Verificación del password con bcrypt
                    // password_verify compara el texto plano con el hash almacenado
                    if (!password_verify($password, $user["password_hash"])) {
                        // Mensaje genérico: no revela si el usuario existe o no
                        $error = "Usuario o contraseña incorrectos";
                    } else {
                        // ✅ Credenciales válidas → Crear sesión
                        $_SESSION["ACCESS_" . APP_SESSION_NAME] = true;
                        $_SESSION["USER_"   . APP_SESSION_NAME] = $user["nombre"];
                        $_SESSION["ID_"     . APP_SESSION_NAME] = $user["id"];
                        // Opcional: $_SESSION["ROL_" . APP_SESSION_NAME] = $user["rol"];

                        header("Location: " . APP_URL . "?controller=Home&action=dashboard");
                        exit;
                    }
                } else {
                    $error = "Usuario o contraseña incorrectos";
                }
            }
        }

        // Renderiza el formulario de login
        // La variable $error estará disponible en la vista
        require_once "app/login.php";
    }

    /**
     * logoutAction()
     * ──────────────
     * Cierra la sesión del usuario de forma segura:
     * 1. Limpia todas las variables de sesión
     * 2. Destruye el archivo de sesión en el servidor
     * 3. Redirige a la raíz (login)
     */
    public function logoutAction(): void
    {
        session_unset();   // Elimina todas las variables $_SESSION
        session_destroy(); // Destruye el archivo de sesión del servidor
        header("Location: " . APP_URL);
        exit;
    }
}

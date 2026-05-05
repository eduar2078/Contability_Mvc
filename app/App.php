<?php
/**
 * ============================================================
 *  App.php — Núcleo del Router / Front Controller
 * ============================================================
 *
 *  PROPÓSITO:
 *  Es el "cerebro" de la aplicación. Su método run() recibe
 *  cada petición HTTP y decide qué controlador y método invocar.
 *
 *  PATRÓN DE DISEÑO: Front Controller
 *  Todas las peticiones pasan por index.php → App::run()
 *  antes de llegar a cualquier controlador.
 *
 *  FLUJO DE DECISIÓN (en orden):
 *  ┌─────────────────────────────────────────────────────────┐
 *  │ 1. Configura display_errors según si es local o público │
 *  │ 2. Detecta si la sesión está activa ($isLogged)         │
 *  │ 3. Parsea la URL para extraer controller y action       │
 *  │    - Soporta ?controller=X&action=Y  (query string)     │
 *  │    - Soporta /Controller/action      (URL amigable)     │
 *  │ 4. Si es ruta AJAX  → AjaxController (requiere sesión)  │
 *  │ 5. Si es ruta pública → no requiere sesión              │
 *  │ 6. Si no hay sesión → muestra Login                     │
 *  │ 7. Si hay sesión + ruta → invoca Controller::Action     │
 *  │ 8. Si hay sesión sin ruta → redirige al Dashboard       │
 *  └─────────────────────────────────────────────────────────┘
 *
 *  NOMENCLATURA DE MÉTODOS EN CONTROLADORES:
 *  La action 'dashboard' invoca el método 'dashboardAction()'
 *  Esto evita conflictos con palabras reservadas de PHP.
 * ============================================================
 */

namespace app;

class App
{
    public function __construct()
    {
        // app/config/app.php ya fue cargado desde index.php
        // No se necesita lógica aquí
    }

    /**
     * run() — Punto de entrada principal del Router
     */
    public function run(): void
    {
        // ────────────────────────────────────────────────────
        //  A) CONTROL DE ENTORNO: errores visibles o no
        // ────────────────────────────────────────────────────
        // Detecta si la petición viene de localhost
        $ip_cliente = $_SERVER['REMOTE_ADDR'] ?? '';
        $isLocal    = in_array($ip_cliente, ['127.0.0.1', '::1']);

        if (!defined('APP_DEBUG')) {
            define('APP_DEBUG', $isLocal);
        }

        // En producción (IP pública), los errores se ocultan al usuario
        // y solo se registran en el log del servidor.
        if (!APP_DEBUG) {
            ini_set('display_errors', 0);
            error_reporting(0);
        } else {
            ini_set('display_errors', 1);
            error_reporting(E_ALL);
        }

        // ────────────────────────────────────────────────────
        //  B) ESTADO DE SESIÓN
        // ────────────────────────────────────────────────────
        // La sesión se valida verificando que $_SESSION['ACCESS_CONTABILITY_DEMO']
        // exista y sea explícitamente true (establecido en UserController::loginAction)
        $isLogged = isset($_SESSION["ACCESS_" . APP_SESSION_NAME]) &&
                    $_SESSION["ACCESS_" . APP_SESSION_NAME] === true;

        // ────────────────────────────────────────────────────
        //  C) PARSEO DE URL
        //  Soporta dos formatos:
        //    - Query string:  ?controller=Home&action=dashboard
        //    - URL amigable:  /CONTABILITY/Home/dashboard
        // ────────────────────────────────────────────────────
        if (!isset($_GET["controller"], $_GET["action"])) {
            $uri      = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
            $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

            // Quita el subdirectorio base (ej: /CONTABILITY)
            if ($basePath !== '' && $basePath !== '/') {
                $uri = substr($uri, strlen($basePath));
            }

            $uri = trim($uri, '/');

            if ($uri !== '') {
                $segments = explode('/', $uri);
                // Solo acepta el primer segmento si es texto puro (evita inyecciones en la URL)
                if (!empty($segments[0]) && ctype_alpha($segments[0])) {
                    $_GET['controller'] = ucfirst(strtolower($segments[0]));
                    $_GET['action']     = isset($segments[1]) && $segments[1] !== ''
                        ? $segments[1]
                        : 'dashboard';
                }
            }
        }

        $hasController = isset($_GET["controller"], $_GET["action"]);
        $controller    = $hasController ? $_GET["controller"] : null;
        $action        = $hasController ? $_GET["action"]     : null;

        // ────────────────────────────────────────────────────
        //  D) RUTAS AJAX — No generan HTML, solo JSON
        // ────────────────────────────────────────────────────
        if ($hasController && $controller === "Ajax") {
            header('Content-Type: application/json');

            // PROTECCIÓN: Las rutas AJAX requieren sesión activa
            if (!$isLogged) {
                http_response_code(403);
                echo json_encode(['status' => 'error', 'message' => 'No autorizado']);
                return;
            }

            $class  = '\app\controllers\AjaxController';
            $method = $action . 'Action';

            if (class_exists($class) && method_exists($class, $method)) {
                $object = new $class();
                $object->$method();
            } else {
                http_response_code(404);
                echo json_encode(['status' => 'error', 'message' => 'Ruta AJAX no encontrada']);
            }
            return;
        }

        // ────────────────────────────────────────────────────
        //  E) RUTAS PÚBLICAS — No requieren sesión
        //  Agrega aquí los controladores de acceso libre
        // ────────────────────────────────────────────────────
        if ($hasController && in_array($controller, ["Public", "Documents"])) {
            require_once 'app/views/inc/head.php';
            $class  = '\app\controllers\\' . $controller . 'Controller';
            $method = $action . 'Action';
            if (class_exists($class) && method_exists($class, $method)) {
                $object = new $class();
                $object->$method();
            } else {
                echo "<div class='alert alert-danger text-center m-5'>Página no encontrada.</div>";
            }
            require_once 'app/views/inc/footer.php';
            return;
        }

        // ────────────────────────────────────────────────────
        //  F) SIN SESIÓN → Mostrar formulario de Login
        // ────────────────────────────────────────────────────
        if (!$isLogged) {
            require_once 'app/views/inc/head.php';
            $object = new \app\controllers\UserController();
            $object->LoginAction();
            require_once 'app/views/inc/footer.php';
            return;
        }

        // ────────────────────────────────────────────────────
        //  G) CON SESIÓN + RUTA ESPECÍFICA → Invocar Controller
        // ────────────────────────────────────────────────────
        if ($hasController) {
            $class  = '\app\controllers\\' . $controller . 'Controller';
            $method = $action . 'Action';

            if (class_exists($class) && method_exists($class, $method)) {
                require_once 'app/views/inc/head.php';
                $object = new $class();
                $object->$method();
                require_once 'app/views/inc/footer.php';
            } else {
                // Controlador o método inválido → redirige al dashboard
                // Esto previene errores fatales por URLs manipuladas
                header("Location: " . APP_URL . "?controller=Home&action=dashboard");
                exit;
            }
            return;
        }

        // ────────────────────────────────────────────────────
        //  H) CON SESIÓN SIN RUTA → Redirigir al Dashboard
        // ────────────────────────────────────────────────────
        header("Location: " . APP_URL . "?controller=Home&action=dashboard");
        exit;
    }
}

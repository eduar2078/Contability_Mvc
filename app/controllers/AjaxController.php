<?php
/**
 * ============================================================
 *  AjaxController.php — Controlador de la API AJAX Interna
 * ============================================================
 *
 *  PROPÓSITO:
 *  Maneja todas las peticiones AJAX del frontend, respondiendo
 *  siempre en formato JSON. Actúa como una API REST interna.
 *
 *  SEGURIDAD:
 *  App::run() ya verificó que el usuario tiene sesión activa
 *  antes de llegar aquí (HTTP 403 si no hay sesión).
 *  Adicionalmente, cada método verifica $this->userId como
 *  segunda capa de seguridad.
 *
 *  CONVENCIÓN DE RESPUESTA JSON:
 *  ┌────────────────────────────────────────────────────────┐
 *  │ Éxito con datos:  {"status":"success", datos...}       │
 *  │ Éxito sin datos:  {"status":"success","message":"..."}  │
 *  │ Error:            {"status":"error","message":"..."}    │
 *  └────────────────────────────────────────────────────────┘
 *
 *  NOMENCLATURA:
 *  Cada método termina en "Action" por convención del router.
 *  URL: ?controller=Ajax&action=getNombreMetodo
 *  → invoca: getNombreMetodoAction()
 *
 *  MÉTODOS DISPONIBLES:
 *  GET/POST datos del usuario:
 *    getSessionUserAction()       → ID del usuario en sesión
 *  Transacciones (financiero):
 *    getmontomesAction()          → Ingresos del mes
 *    getmontomesegresosAction()   → Egresos del mes
 *    getbalancetotalAction()      → Balance total
 *    getVerTransaccionesAction()  → Lista filtrada de transacciones
 *    setTransactionAction()       → Registrar transacción
 *    getEditTransactionAction()   → Obtener datos para editar
 *    updateTransactionAction()    → Actualizar transacción
 *    deleteTransactionAction()    → Eliminar transacción (soft delete)
 *  Cuentas:
 *    getCountsAction()            → Cuentas activas
 *    getAllcountUserAction()       → Todas las cuentas del usuario
 *    getCountsUserAction()        → Cuentas filtradas por tipo/estado
 *    setCreateaacountAction()     → Crear nueva cuenta
 *  Préstamos:
 *    getPrestamosAction()         → Conteo de préstamos activos
 * ============================================================
 */

namespace app\controllers;

use app\models\TransacionModel;
use app\models\PrestamoModel;
use app\models\CuentasModel;

class AjaxController
{
    /** @var int|null  ID del usuario autenticado, extraído de la sesión */
    private ?int $userId;

    // Modelos instanciados bajo demanda (lazy initialization)
    private ?TransacionModel $TransacionModel = null;
    private ?PrestamoModel   $PrestamoModel   = null;
    private ?CuentasModel    $CuentasModel    = null;

    /**
     * Constructor
     * ───────────
     * Captura el ID de sesión del usuario (establecido en
     * UserController::loginAction al autenticarse).
     */
    public function __construct()
    {
        $this->userId = $_SESSION["ID_" . APP_SESSION_NAME] ?? null;
    }

    // ============================================================
    //  HELPERS PRIVADOS
    // ============================================================

    /**
     * noSession() — Verifica sesión y responde error si no existe
     * Retorna true si NO hay sesión (el método debe hacer return).
     */
    private function noSession(): bool
    {
        if (!$this->userId) {
            echo json_encode(["status" => "error", "message" => "No hay sesión activa"]);
            return true;
        }
        return false;
    }

    // ============================================================
    //  SESIÓN
    // ============================================================

    /**
     * getSessionUserAction() — Retorna el ID del usuario en sesión
     *
     * Usado por el frontend para conocer el ID del usuario actual
     * sin exponer otros datos de la sesión.
     *
     * Respuesta: {"id": 5}
     */
    public function getSessionUserAction(): void
    {
        echo json_encode(['id' => $this->userId]);
    }

    // ============================================================
    //  TRANSACCIONES — CONSULTAS
    // ============================================================

    /**
     * getmontomesAction() — Suma de ingresos en un rango de fechas
     *
     * POST params:
     *   anterior  → Fecha inicio (YYYY-MM-DD)
     *   hoy       → Fecha fin    (YYYY-MM-DD)
     *
     * Respuesta: [{"total": "150000.00"}]
     */
    public function getmontomesAction(): void
    {
        if ($this->noSession()) return;

        $this->TransacionModel = new TransacionModel();
        $results = $this->TransacionModel->getmontomes(
            $this->userId,
            $_POST["anterior"],
            $_POST["hoy"]
        );

        echo json_encode($results);
    }

    /**
     * getmontomesegresosAction() — Suma de egresos en un rango de fechas
     *
     * POST params:
     *   anterior  → Fecha inicio (YYYY-MM-DD)
     *   hoy       → Fecha fin    (YYYY-MM-DD)
     *
     * Respuesta: [{"total": "80000.00"}]
     */
    public function getmontomesegresosAction(): void
    {
        if ($this->noSession()) return;

        $this->TransacionModel = new TransacionModel();
        $results = $this->TransacionModel->getmontomesegresos(
            $this->userId,
            $_POST["anterior"],
            $_POST["hoy"]
        );

        echo json_encode($results);
    }

    /**
     * getbalancetotalAction() — Balance neto total del usuario
     *
     * No requiere parámetros POST (usa el userId de sesión).
     *
     * Respuesta: [{"total": "70000.00"}]
     */
    public function getbalancetotalAction(): void
    {
        if ($this->noSession()) return;

        $this->TransacionModel = new TransacionModel();
        $results = $this->TransacionModel->getbalancetotal($this->userId);

        echo json_encode($results);
    }

    /**
     * getVerTransaccionesAction() — Lista de transacciones con filtros
     *
     * POST params:
     *   filtroCuenta     → ID de cuenta    (int)
     *   filtroCategoria  → ID de categoría (int)
     *   filtroTipoCuenta → ID de tipo      (int)
     *   fecha_desde      → Inicio del rango (YYYY-MM-DD)
     *   fecha_hasta      → Fin del rango    (YYYY-MM-DD)
     *
     * Respuesta: [{"id":1, "tipo_movimiento":"Ingreso", "monto":"50000"}, ...]
     */
    public function getVerTransaccionesAction(): void
    {
        if ($this->noSession()) return;

        $this->TransacionModel = new TransacionModel();
        $results = $this->TransacionModel->getVerTransacciones(
            $this->userId,
            (int) $_POST["filtroCuenta"],
            (int) $_POST["filtroCategoria"],
            (int) $_POST["filtroTipoCuenta"],
            $_POST["fecha_desde"],
            $_POST["fecha_hasta"]
        );

        echo json_encode($results);
    }

    /**
     * getEditTransactionAction() — Datos de una transacción para editar
     *
     * POST params:
     *   idTransaccion  → ID de la transacción (int)
     *
     * Respuesta: [{ todos los campos de la transacción }]
     */
    public function getEditTransactionAction(): void
    {
        if ($this->noSession()) return;

        $this->TransacionModel = new TransacionModel();
        $results = $this->TransacionModel->getEditTransaction(
            (int) $_POST["idTransaccion"]
        );

        echo json_encode($results);
    }

    // ============================================================
    //  TRANSACCIONES — MUTACIONES
    // ============================================================

    /**
     * setTransactionAction() — Registrar una nueva transacción
     *
     * POST params:
     *   select_Create_aacount_transaction     → cuenta_id (int)
     *   input_destination_aacount_transaction → cuenta_destino_id (int)
     *   select_Create_Category_transaction    → categoria_id (int)
     *   select_Create_Type_Transaction        → tipo (int: 1=ingreso, 2=egreso)
     *   input_Monto_aacount_transaction       → monto (decimal)
     *   input_Notes_aacount_transaction       → descripcion (string)
     *   Date_aacount_transaction              → creado_en (YYYY-MM-DD)
     *
     * Respuesta éxito:  {"status":"success","message":"..."}
     * Respuesta error:  {"status":"error","message":"..."}
     */
    public function setTransactionAction(): void
    {
        if ($this->noSession()) return;

        $this->TransacionModel = new TransacionModel();

        // Construcción explícita del payload para claridad y trazabilidad
        $data = [
            'usuario_id'        => $this->userId,
            'cuenta_id'         => (int) $_POST["select_Create_aacount_transaction"],
            'cuenta_destino_id' => (int) $_POST["input_destination_aacount_transaction"],
            'categoria_id'      => (int) $_POST["select_Create_Category_transaction"],
            'tipo'              => (int) $_POST["select_Create_Type_Transaction"],
            'monto'             => $_POST["input_Monto_aacount_transaction"],
            'descripcion'       => $_POST["input_Notes_aacount_transaction"],
            'estado'            => 1,   // 1 = activa por defecto
            'creado_en'         => $_POST["Date_aacount_transaction"]
        ];

        $results = $this->TransacionModel->setTransaction($data);

        if ($results) {
            echo json_encode(["status" => "success", "message" => "¡Transacción registrada correctamente!"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Hubo un problema al registrar en la base de datos"]);
        }
    }

    /**
     * updateTransactionAction() — Actualizar una transacción existente
     *
     * POST params:
     *   cuenta_id    → ID de cuenta origen   (int)
     *   destino      → ID de cuenta destino  (int)
     *   categoria_id → ID de categoría       (int)
     *   tipo         → Tipo de movimiento    (int)
     *   monto        → Monto de la operación (decimal)
     *   notas        → Descripción/notas     (string)
     *   fecha        → Fecha del movimiento  (YYYY-MM-DD)
     *
     * Respuesta éxito:  {"status":"success","message":"..."}
     * Respuesta error:  {"status":"error","message":"..."}
     *
     * ⚠️  PENDIENTE: Agregar idTransaccion al POST y migrar
     *     updateTransaction() a put() en el modelo.
     */
    public function updateTransactionAction(): void
    {
        if ($this->noSession()) return;

        $this->TransacionModel = new TransacionModel();

        $data = [
            'usuario_id'        => $this->userId,
            'cuenta_id'         => (int) $_POST["cuenta_id"],
            'cuenta_destino_id' => (int) $_POST["destino"],
            'categoria_id'      => (int) $_POST["categoria_id"],
            'tipo'              => (int) $_POST["tipo"],
            'monto'             => $_POST["monto"],
            'descripcion'       => $_POST["notas"],
            'estado'            => 1,
            'creado_en'         => $_POST["fecha"]
        ];

        $results = $this->TransacionModel->updateTransaction($data);

        if ($results) {
            echo json_encode(["status" => "success", "message" => "¡Transacción actualizada correctamente!"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Hubo un problema al actualizar la transacción"]);
        }
    }

    /**
     * deleteTransactionAction() — Eliminar lógicamente una transacción
     *
     * Marca la transacción como eliminada (estado = 3) sin
     * borrar el registro físicamente de la base de datos.
     *
     * POST params:
     *   id  → ID de la transacción a eliminar (int)
     *
     * Respuesta éxito:  {"status":"success","message":"..."}
     * Respuesta error:  {"status":"error","message":"..."}
     */
    public function deleteTransactionAction(): void
    {
        if ($this->noSession()) return;

        $this->TransacionModel = new TransacionModel();
        $results = $this->TransacionModel->deleteTransaction((int) $_POST["id"]);

        if ($results) {
            echo json_encode(['status' => 'success', 'message' => 'Transacción eliminada correctamente']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'No se pudo eliminar la transacción']);
        }
    }

    // ============================================================
    //  CUENTAS
    // ============================================================

    /**
     * getCountsAction() — Cuentas activas del usuario (para selectores)
     *
     * Respuesta: [{"id":1,"nombre":"Bancolombia"},{"id":2,"nombre":"Efectivo"}]
     */
    public function getCountsAction(): void
    {
        if ($this->noSession()) return;

        $this->CuentasModel = new CuentasModel();
        $results = $this->CuentasModel->getCounts($this->userId);

        echo json_encode($results);
    }

    /**
     * getAllcountUserAction() — Todas las cuentas del usuario
     *
     * Retorna todas las cuentas sin filtrar por estado.
     * Respuesta: [{"id":1,"nombre":"..."},...]
     */
    public function getAllcountUserAction(): void
    {
        if ($this->noSession()) return;

        $this->CuentasModel = new CuentasModel();
        $results = $this->CuentasModel->getAllcountUser($this->userId);

        echo json_encode($results);
    }

    /**
     * getCountsUserAction() — Cuentas filtradas por tipo y estado
     *
     * POST params:
     *   tipo_cuenta → ID del tipo de cuenta (int)
     *   estado      → ID del estado         (int)
     *
     * Respuesta: [{"nombre":"Bancolombia","tipo_estado":"Activo"},...]
     */
    public function getCountsUserAction(): void
    {
        if ($this->noSession()) return;

        $this->CuentasModel = new CuentasModel();
        $results = $this->CuentasModel->getCountsUser(
            $this->userId,
            (int) $_POST["tipo_cuenta"],
            (int) $_POST["estado"]
        );

        echo json_encode($results);
    }

    /**
     * setCreateaacountAction() — Crear una nueva cuenta financiera
     *
     * POST params:
     *   input_create_aacount       → Nombre de la cuenta  (string)
     *   select_create_aacount      → Tipo de cuenta        (int)
     *   description_create_aacount → Descripción           (string)
     *
     * Respuesta éxito:  {"status":"success","message":"Cuenta creada exitosamente"}
     * Respuesta error:  {"status":"error","message":"..."}
     */
    public function setCreateaacountAction(): void
    {
        if ($this->noSession()) return;

        $this->CuentasModel = new CuentasModel();
        $results = $this->CuentasModel->setCreateaacount(
            $this->userId,
            $_POST["input_create_aacount"],
            (int) $_POST["select_create_aacount"],
            $_POST["description_create_aacount"]
        );

        if ($results) {
            echo json_encode(["status" => "success", "message" => "Cuenta creada exitosamente"]);
        } else {
            echo json_encode(["status" => "error", "message" => "No se pudo registrar en la base de datos"]);
        }
    }

    // ============================================================
    //  PRÉSTAMOS
    // ============================================================

    /**
     * getPrestamosAction() — Conteo de préstamos activos
     *
     * Respuesta: [{"total": 3}]
     */
    public function getPrestamosAction(): void
    {
        if ($this->noSession()) return;

        $this->PrestamoModel = new PrestamoModel();
        $results = $this->PrestamoModel->getPrestamos($this->userId);

        echo json_encode($results);
    }
}

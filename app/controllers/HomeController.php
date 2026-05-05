<?php
/**
 * ============================================================
 *  HomeController.php — Controlador del Dashboard Principal
 * ============================================================
 *
 *  PROPÓSITO:
 *  Provee los datos necesarios para renderizar el dashboard.
 *  Carga los catálogos (tipos, categorías, estados, tipos de cuenta)
 *  que se usan en los filtros y formularios del frontend.
 *
 *  ACCESO:
 *  Requiere sesión activa. Auth::allow() lo garantiza.
 *  URL: ?controller=Home&action=dashboard
 *
 *  FLUJO:
 *  1. Auth::allow() → verifica sesión, redirige si no hay
 *  2. dashboardAction() → carga catálogos desde BD
 *  3. Renderiza app/views/content/dashboard.home.php
 *     con los arrays de datos disponibles como variables PHP
 *
 *  DATOS QUE PROVEE AL VIEW:
 *  ┌───────────────────────────────────────────────────────┐
 *  │ $arrayTipoMovimiento → tipos de movimiento activos    │
 *  │ $arrayCategorias     → categorías activas             │
 *  │ $arrayEstado         → estados activos                │
 *  │ $arrayTipoCuenta     → tipos de cuenta activos        │
 *  └───────────────────────────────────────────────────────┘
 *
 *  NOTA: Los datos transaccionales del dashboard (balances,
 *  gráficas, tablas) se cargan vía AJAX desde AjaxController
 *  una vez que la página ya está en el navegador.
 * ============================================================
 */

namespace app\controllers;

use app\helpers\Auth;
use app\models\TipoMovimientoModel;
use app\models\CategoriasModel;
use app\models\EstadoModel;
use app\models\TipoCuentaModel;

class HomeController
{
    private $TipoMovimientoModel;
    private $CategoriasModel;
    private $EstadoModel;
    private $TipoCuentaModel;

    /**
     * Constructor
     * Protege todo el controlador: cualquier acción requiere sesión.
     * Auth::allow() redirige al login si no hay sesión activa.
     */
    public function __construct()
    {
        Auth::allow(); // cualquier usuario logueado puede acceder
    }

    /**
     * dashboardAction()
     * ─────────────────
     * Carga los catálogos de la BD y renderiza el dashboard.
     * El argumento "1" en cada modelo filtra solo registros activos
     * (estado = 1 en la base de datos).
     */
    public function dashboardAction(): void
    {
        // Instancia de modelos de catálogo
        $this->TipoMovimientoModel = new TipoMovimientoModel();
        $this->CategoriasModel     = new CategoriasModel();
        $this->EstadoModel         = new EstadoModel();
        $this->TipoCuentaModel     = new TipoCuentaModel();

        // Carga de datos activos (estado = 1)
        $arrayTipoMovimiento = $this->TipoMovimientoModel->getTipoMovimiento(1);
        $arrayCategorias     = $this->CategoriasModel->getCategorias(1);
        $arrayEstado         = $this->EstadoModel->getStatus(1);
        $arrayTipoCuenta     = $this->TipoCuentaModel->getTypeAccount(1);

        // Los arrays quedan disponibles como variables en la vista
        require_once "app/views/content/dashboard.home.php";
    }
}

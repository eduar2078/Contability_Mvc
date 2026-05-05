<?php
/**
 * ============================================================
 *  EstadoModel.php — Modelo de Estados
 * ============================================================
 *
 *  PROPÓSITO:
 *  Gestiona la consulta del catálogo de estados del sistema.
 *  La tabla `estados` actúa como tabla maestra de estados
 *  reutilizable por múltiples entidades (cuentas, transacciones, etc.).
 *
 *  TABLA: estados
 *  ┌─────────────────────────────────────────────────────────┐
 *  │ id          INT  PK IDENTITY                            │
 *  │ tipo_estado NVARCHAR(50)  (ej: "Activo", "Inactivo")    │
 *  │ estado      INT  (1 = visible en catálogos, 0 = oculto) │
 *  └─────────────────────────────────────────────────────────┘
 *
 *  USO:
 *  HomeController::dashboardAction() carga los estados activos
 *  para los filtros de la tabla de transacciones.
 *  CuentasModel::getCountsUser() hace JOIN con esta tabla para
 *  mostrar la descripción textual del estado de cada cuenta.
 * ============================================================
 */

namespace app\models;

use app\database\Database;

class EstadoModel extends Database
{
    /**
     * getStatus() — Obtener estados filtrados por su propio campo estado
     *
     * Retorna los registros de la tabla `estados` que estén
     * marcados como activos/visibles (estado = 1).
     *
     * @param int $status  Valor del campo `estado` a filtrar (1 = activo)
     * @return array       Lista de estados disponibles
     *
     * SQL generado:
     *   SELECT * FROM estados WHERE estado = ?
     *   Parámetros: [$status]
     *
     * NOTA: El campo `estado` en esta tabla indica si el propio
     * estado está habilitado para mostrarse en los selectores
     * (no confundir con el estado de otras entidades).
     */
    public function getStatus(int $status): array
    {
        $response = $this->get("estados")
            ->where(["estado"], ["="], [])
            ->execute([$status]);

        return $response;
    }
}

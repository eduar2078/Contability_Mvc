<?php
/**
 * ============================================================
 *  TipoMovimientoModel.php — Modelo de Tipos de Movimiento
 * ============================================================
 *
 *  PROPÓSITO:
 *  Gestiona la consulta del catálogo de tipos de movimiento financiero.
 *  Define las opciones disponibles al registrar una transacción:
 *  Ingreso, Egreso, Transferencia, etc.
 *
 *  TABLA: mm_tipo_movimiento
 *  ┌─────────────────────────────────────────────────────────┐
 *  │ id              INT  PK IDENTITY                        │
 *  │ tipo_movimiento NVARCHAR(50) (ej: "Ingreso", "Egreso")  │
 *  │ estado          INT  (1 = activo, 0 = inactivo)         │
 *  └─────────────────────────────────────────────────────────┘
 *
 *  CONVENCIÓN DE PREFIJO "mm_":
 *  El prefijo `mm_` (posiblemente de "Master/Maestro") indica
 *  que es una tabla de catálogo o maestro de datos, no una
 *  tabla transaccional principal.
 *
 *  USO:
 *  HomeController::dashboardAction() carga los tipos activos
 *  para el selector del formulario de nueva transacción y
 *  los filtros de la tabla de movimientos.
 *
 *  TransacionModel::getVerTransacciones() hace JOIN con esta
 *  tabla para mostrar el nombre del tipo en la lista.
 * ============================================================
 */

namespace app\models;

use app\database\Database;

class TipoMovimientoModel extends Database
{
    /**
     * getTipoMovimiento() — Obtener tipos de movimiento por estado
     *
     * Retorna todos los tipos de movimiento que tengan el estado indicado.
     * En uso normal se pasa 1 para obtener los tipos activos/visibles.
     *
     * @param int $status  Estado a filtrar: 1 = activos, 0 = inactivos
     * @return array       Lista de tipos de movimiento con ese estado
     *
     * SQL generado:
     *   SELECT * FROM mm_tipo_movimiento WHERE estado = ?
     *   Parámetros: [$status]
     */
    public function getTipoMovimiento(int $status): array
    {
        $response = $this->get("mm_tipo_movimiento")
            ->where(["estado"], ["="], [])
            ->execute([$status]);

        return $response;
    }
}

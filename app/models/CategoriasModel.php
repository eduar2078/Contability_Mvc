<?php
/**
 * ============================================================
 *  CategoriasModel.php — Modelo de Categorías
 * ============================================================
 *
 *  PROPÓSITO:
 *  Gestiona la consulta del catálogo de categorías de transacciones.
 *  Las categorías permiten clasificar los movimientos financieros
 *  (ej: Alimentación, Transporte, Salario, Arriendo, etc.).
 *
 *  TABLA: categorias
 *  ┌─────────────────────────────────────────────────────────┐
 *  │ id      INT  PK IDENTITY                                │
 *  │ nombre  NVARCHAR(100)                                   │
 *  │ estado  INT  (1 = activa, 0 = inactiva)                 │
 *  └─────────────────────────────────────────────────────────┘
 *
 *  USO:
 *  HomeController::dashboardAction() llama getCategorias(1)
 *  para cargar el selector de categorías en los formularios
 *  de nueva transacción y filtros del dashboard.
 * ============================================================
 */

namespace app\models;

use app\database\Database;

class CategoriasModel extends Database
{
    /**
     * getCategorias() — Obtener categorías filtradas por estado
     *
     * Retorna todas las categorías que coincidan con el estado dado.
     * En uso normal se pasa 1 (activas) para poblar los selectores.
     *
     * @param int $status  Estado a filtrar: 1 = activas, 0 = inactivas
     * @return array       Lista completa de categorías con ese estado
     *
     * SQL generado:
     *   SELECT * FROM categorias WHERE estado = ?
     *   Parámetros: [$status]
     */
    public function getCategorias(int $status): array
    {
        $response = $this->get("categorias")
            ->where(["estado"], ["="], [])
            ->execute([$status]);

        return $response;
    }
}

<?php
/**
 * ============================================================
 *  PrestamoModel.php — Modelo de Préstamos
 * ============================================================
 *
 *  PROPÓSITO:
 *  Gestiona las consultas relacionadas con la tabla `Prestamos`.
 *  Actualmente provee el conteo de préstamos activos por usuario,
 *  usado en la tarjeta de resumen del dashboard.
 *
 *  TABLA PRINCIPAL: Prestamos
 *  ┌─────────────────────────────────────────────────────────┐
 *  │ id          INT  PK IDENTITY                            │
 *  │ usuario_id  INT  FK → Usuarios.id                       │
 *  │ estado      INT  (1 = activo, 0 = pagado/cerrado)       │
 *  │ ...         (otras columnas del préstamo)               │
 *  └─────────────────────────────────────────────────────────┘
 * ============================================================
 */

namespace app\models;

use app\database\Database;

class PrestamoModel extends Database
{
    /**
     * getPrestamos() — Conteo de préstamos activos del usuario
     *
     * Retorna el número total de préstamos con estado = 1 (activo)
     * para el usuario indicado. Se muestra en la tarjeta del dashboard.
     *
     * @param int $id  ID del usuario en sesión
     * @return array   Array con ['total' => N] donde N es el conteo
     *
     * SQL generado:
     *   SELECT COUNT(id) AS total FROM Prestamos
     *   WHERE usuario_id = ? AND estado = ?
     *   Parámetros: [$id, 1]
     *
     * NOTA: Se usa COUNT(id) en lugar de COUNT(*) para mayor claridad,
     * aunque en SQL Server ambos son equivalentes en rendimiento.
     */
    public function getPrestamos(int $id): array
    {
        $response = $this->get("Prestamos", ["COUNT(id) AS total"])
            ->where(["usuario_id", "estado"], ["=", "="], ["AND"])
            ->execute([$id, 1]);

        return $response;
    }
}

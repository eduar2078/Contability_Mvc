<?php
/**
 * ============================================================
 *  TipoCuentaModel.php — Modelo de Tipos de Cuenta
 * ============================================================
 *
 *  PROPÓSITO:
 *  Gestiona la consulta del catálogo de tipos de cuenta financiera.
 *  Los tipos de cuenta categorizan cómo está organizado el dinero
 *  del usuario (ej: Ahorros, Corriente, Efectivo, Inversión, etc.).
 *
 *  TABLA: Tipo_cuenta
 *  ┌─────────────────────────────────────────────────────────┐
 *  │ id      INT  PK IDENTITY                                │
 *  │ nombre  NVARCHAR(100)  (ej: "Ahorros", "Efectivo")      │
 *  │ estado  INT  (1 = activo, 0 = inactivo)                 │
 *  └─────────────────────────────────────────────────────────┘
 *
 *  USO:
 *  HomeController::dashboardAction() carga los tipos activos
 *  para el selector al crear una nueva cuenta y para los
 *  filtros de la tabla de transacciones.
 * ============================================================
 */

namespace app\models;

use app\database\Database;

class TipoCuentaModel extends Database
{
    /**
     * getTypeAccount() — Obtener tipos de cuenta por estado
     *
     * Retorna todos los tipos de cuenta que tengan el estado indicado.
     * En uso normal se pasa 1 para obtener los tipos activos.
     *
     * @param int $status  Estado a filtrar: 1 = activos, 0 = inactivos
     * @return array       Lista de tipos de cuenta con ese estado
     *
     * SQL generado:
     *   SELECT * FROM Tipo_cuenta WHERE estado = ?
     *   Parámetros: [$status]
     */
    public function getTypeAccount(int $status): array
    {
        $response = $this->get("Tipo_cuenta")
            ->where(["estado"], ["="], [])
            ->execute([$status]);

        return $response;
    }
}

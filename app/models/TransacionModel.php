<?php
/**
 * ============================================================
 *  TransacionModel.php — Modelo de Transacciones
 * ============================================================
 *
 *  PROPÓSITO:
 *  Centraliza todas las operaciones de base de datos relacionadas
 *  con la tabla `Transacciones`. Extiende Database para heredar
 *  el Query Builder (get, set, put, delete, where, whereBetween).
 *
 *  TABLA PRINCIPAL: Transacciones
 *  ┌─────────────────────────────────────────────────────────┐
 *  │ id                INT  PK IDENTITY                      │
 *  │ usuario_id        INT  FK → Usuarios.id                 │
 *  │ cuenta_id         INT  FK → Cuentas.id                  │
 *  │ cuenta_destino_id INT  (nullable, para transferencias)  │
 *  │ categoria_id      INT  FK → categorias.id               │
 *  │ tipo              INT  FK → mm_tipo_movimiento.id        │
 *  │ monto             DECIMAL(18,2)                         │
 *  │ descripcion       NVARCHAR(255)                         │
 *  │ estado            INT  (1=activo, 2=pendiente,          │
 *  │                         3=eliminado)                    │
 *  │ creado_en         DATETIME                              │
 *  └─────────────────────────────────────────────────────────┘
 *
 *  TIPOS DE MOVIMIENTO:
 *  - tipo = 1 → Ingreso
 *  - tipo = 2 → Egreso
 *  - tipo = 3 → Transferencia
 *
 *  SEGURIDAD:
 *  Todos los métodos usan Prepared Statements heredados de
 *  Database::execute() con parámetros posicionales (?).
 * ============================================================
 */

namespace app\models;

use app\database\Database;

class TransacionModel extends Database
{
    /**
     * getmontomes() — Suma total de ingresos en un rango de fechas
     *
     * Calcula la suma de todos los movimientos de TIPO INGRESO (tipo = 1)
     * de un usuario en el periodo indicado.
     *
     * @param int    $id       ID del usuario en sesión
     * @param string $Anterior Fecha inicio del rango (YYYY-MM-DD)
     * @param string $Hoy      Fecha fin del rango    (YYYY-MM-DD)
     * @return array           Array con ['total' => valor] o vacío
     *
     * SQL generado:
     *   SELECT SUM(monto) AS total FROM Transacciones
     *   WHERE usuario_id = ? AND tipo = ?
     *   AND creado_en BETWEEN ? AND ?
     */
    public function getmontomes(int $id, string $Anterior, string $Hoy): array
    {
        $response = $this->get("Transacciones", ["SUM(monto) AS total"])
            ->where(
                ["usuario_id", "tipo"],
                ["=", "="],
                ["AND"]
            )
            ->whereBetween("creado_en")
            // Orden de parámetros: WHERE primero, BETWEEN después
            ->execute([$id, 1, $Anterior, $Hoy]);

        return $response;
    }

    /**
     * getmontomesegresos() — Suma total de egresos en un rango de fechas
     *
     * Igual que getmontomes() pero filtra por TIPO EGRESO (tipo = 2).
     *
     * @param int    $id       ID del usuario en sesión
     * @param string $Anterior Fecha inicio del rango (YYYY-MM-DD)
     * @param string $Hoy      Fecha fin del rango    (YYYY-MM-DD)
     * @return array           Array con ['total' => valor] o vacío
     */
    public function getmontomesegresos(int $id, string $Anterior, string $Hoy): array
    {
        $response = $this->get("Transacciones", ["SUM(monto) AS total"])
            ->where(
                ["usuario_id", "tipo"],
                ["=", "="],
                ["AND"]
            )
            ->whereBetween("creado_en")
            ->execute([$id, 2, $Anterior, $Hoy]);

        return $response;
    }

    /**
     * getbalancetotal() — Balance neto total del usuario
     *
     * Calcula la diferencia entre todos los ingresos y egresos
     * históricos del usuario usando CASE WHEN dentro de SUM().
     *
     * @param int $id  ID del usuario en sesión
     * @return array   Array con ['total' => valor_neto]
     *
     * SQL generado:
     *   SELECT COALESCE(SUM(
     *     CASE WHEN tipo = 1 THEN monto
     *          WHEN tipo = 2 THEN -monto
     *          ELSE 0 END
     *   ), 0) AS total
     *   FROM Transacciones WHERE usuario_id = ?
     *
     * COALESCE garantiza retornar 0 si no hay registros (evita NULL).
     */
    public function getbalancetotal(int $id): array
    {
        $response = $this->get("Transacciones", [
            "COALESCE(SUM(CASE WHEN tipo = 1 THEN monto WHEN tipo = 2 THEN -monto ELSE 0 END), 0) AS total"
        ])
            ->where(["usuario_id"], ["="], [])
            ->execute([$id]);

        return $response;
    }

    /**
     * getVerTransacciones() — Lista de transacciones con filtros combinados
     *
     * Retorna transacciones activas (estado = 1) de un usuario
     * aplicando múltiples filtros y un rango de fechas.
     *
     * @param int    $id              ID del usuario en sesión
     * @param int    $filtroCuenta    ID de cuenta a filtrar
     * @param int    $filtroCategoria ID de categoría a filtrar
     * @param int    $filtroTipo      ID de tipo de movimiento a filtrar
     * @param string $fecha_desde     Inicio del rango (YYYY-MM-DD)
     * @param string $fecha_hasta     Fin del rango    (YYYY-MM-DD)
     * @return array                  Lista de transacciones encontradas
     *
     * SQL generado:
     *   SELECT Transacciones.id, tipo_movimiento, monto
     *   FROM Transacciones
     *   INNER JOIN mm_tipo_movimiento ON mm_tipo_movimiento.id = tipo
     *   WHERE usuario_id=? AND cuenta_id=? AND categoria_id=?
     *     AND tipo=? AND Transacciones.estado=?
     *   AND creado_en BETWEEN ? AND ?
     */
    public function getVerTransacciones(
        int    $id,
        int    $filtroCuenta,
        int    $filtroCategoria,
        int    $filtroTipo,
        string $fecha_desde,
        string $fecha_hasta
    ): array {
        $response = $this->get("Transacciones", ["Transacciones.id", "tipo_movimiento", "monto"])
            ->join(["mm_tipo_movimiento"], ["mm_tipo_movimiento.id"], ["tipo"])
            ->where(
                ["usuario_id", "cuenta_id", "categoria_id", "tipo", "Transacciones.estado"],
                ["=", "=", "=", "=", "="],
                ["AND", "AND", "AND", "AND"]
            )
            ->whereBetween("creado_en")
            // Orden estricto: parámetros WHERE primero, BETWEEN al final
            ->execute([
                $id,
                $filtroCuenta,
                $filtroCategoria,
                $filtroTipo,
                1,            // estado = 1 (activa, no eliminada)
                $fecha_desde,
                $fecha_hasta
            ]);

        return $response;
    }

    /**
     * setTransaction() — Insertar una nueva transacción
     *
     * Recibe un array asociativo donde las KEYS son los nombres
     * de las columnas y los VALUES son los datos a insertar.
     * Esto permite que el controlador construya el payload
     * de forma explícita y legible.
     *
     * @param array $data  Ej: ['usuario_id'=>1, 'monto'=>50000, ...]
     * @return bool        true si se insertó, false si hubo error
     *
     * Columnas esperadas en $data:
     *   usuario_id, cuenta_id, cuenta_destino_id, categoria_id,
     *   tipo, monto, descripcion, estado, creado_en
     */
    public function setTransaction(array $data): bool
    {
        $response = $this->set("Transacciones", array_keys($data))
            ->execute(array_values($data));

        return (bool) $response;
    }

    /**
     * getEditTransaction() — Obtener datos de una transacción por ID
     *
     * Usado para precargar el formulario de edición con los datos
     * actuales de la transacción seleccionada.
     *
     * @param int $idTransaccion  ID de la transacción a consultar
     * @return array              Datos de la transacción o array vacío
     */
    public function getEditTransaction(int $idTransaccion): array
    {
        $response = $this->get("Transacciones")
            ->where(["id"], ["="], [])
            ->execute([$idTransaccion]);

        return $response;
    }

    /**
     * updateTransaction() — Actualizar una transacción existente
     *
     * ⚠️  PENDIENTE DE MEJORA:
     * Actualmente usa set() (INSERT). Para un UPDATE real debe usarse
     * put() con where(). Requiere que AjaxController envíe el ID
     * de la transacción a modificar.
     *
     * Implementación correcta futura:
     *   $this->put("Transacciones", $columnas)
     *        ->where(["id"], ["="], [])
     *        ->execute([...$valores, $id_transaccion]);
     *
     * @param array $data  Datos a actualizar
     * @return bool        true si se procesó, false si hubo error
     */
    public function updateTransaction(array $data): bool
    {
        // TODO: Migrar a put() cuando el controlador envíe el ID de la transacción
        $response = $this->set("Transacciones", array_keys($data))
            ->execute(array_values($data));

        return (bool) $response;
    }

    /**
     * deleteTransaction() — Eliminación lógica (Soft Delete)
     *
     * NO elimina físicamente el registro.
     * Solo cambia el campo `estado` a 3 (eliminado).
     * Preserva el historial y permite auditorías.
     *
     * @param int $id  ID de la transacción a eliminar lógicamente
     * @return bool    true si se actualizó el estado, false si no
     *
     * SQL generado:
     *   UPDATE Transacciones SET estado = ? WHERE Transacciones.id = ?
     *   Parámetros: [3, $id]
     */
    public function deleteTransaction(int $id): bool
    {
        $response = $this->put("Transacciones", ["estado"])
            ->where(["Transacciones.id"], ["="], [])
            ->execute([3, $id]);

        return (bool) $response;
    }
}

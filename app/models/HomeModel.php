<?php
/**
 * ============================================================
 *  HomeModel.php — Modelo de Datos del Dashboard
 * ============================================================
 *
 *  PROPÓSITO:
 *  Provee consultas de resumen para las tarjetas del dashboard.
 *  Actualmente estos métodos NO están siendo utilizados por
 *  HomeController (los datos del dashboard se cargan vía AJAX
 *  desde AjaxController usando TransacionModel y PrestamoModel).
 *
 *  ESTADO: Disponible para uso futuro o integración SSR.
 *
 *  TABLAS INVOLUCRADAS:
 *  - Transacciones  (ingresos y egresos)
 *  - Prestamos      (préstamos activos)
 *  - Cuentas        (cuentas del usuario)
 *
 *  DIFERENCIA CON TransacionModel:
 *  HomeModel usa filtros por campo de texto ('ingreso', 'gasto')
 *  mientras que TransacionModel usa IDs numéricos (1, 2).
 *  Verificar con el esquema real cuál convención usa la BD.
 * ============================================================
 */

namespace app\models;

use app\database\Database;

class HomeModel extends Database
{
    /**
     * getTotalIngresosMes() — Total de ingresos del mes actual
     *
     * Suma todos los movimientos de tipo 'ingreso' del mes y año
     * corriente para un usuario. Usa funciones SQL MONTH() y YEAR()
     * sobre el campo `fecha`.
     *
     * @param int $usuario_id  ID del usuario en sesión
     * @return array           Array con la suma total o array vacío
     *
     * SQL generado:
     *   SELECT * FROM Transacciones
     *   WHERE usuario_id=? AND tipo=? AND MONTH(fecha)=? AND YEAR(fecha)=?
     *
     * NOTA: Si la BD usa `creado_en` en lugar de `fecha`, actualizar
     * los nombres de columna en where() y en el nombre del campo.
     */
    public function getTotalIngresosMes(int $usuario_id): array
    {
        $response = $this->get("Transacciones")
            ->where(
                ["usuario_id", "tipo", "MONTH(fecha)", "YEAR(fecha)"],
                ["=", "=", "=", "="],
                ["AND", "AND", "AND"]
            )
            ->execute([$usuario_id, 'ingreso', date('n'), date('Y')]);

        return $response;
    }

    /**
     * getTotalGastosMes() — Total de gastos del mes actual
     *
     * Igual que getTotalIngresosMes() pero filtra por tipo 'gasto'.
     *
     * @param int $usuario_id  ID del usuario en sesión
     * @return array           Array con la suma total o array vacío
     */
    public function getTotalGastosMes(int $usuario_id): array
    {
        $response = $this->get("Transacciones")
            ->where(
                ["usuario_id", "tipo", "MONTH(fecha)", "YEAR(fecha)"],
                ["=", "=", "=", "="],
                ["AND", "AND", "AND"]
            )
            ->execute([$usuario_id, 'gasto', date('n'), date('Y')]);

        return $response;
    }

    /**
     * getPrestamosActivos() — Préstamos con estado 'activo'
     *
     * Retorna todos los préstamos del usuario que están en estado activo.
     *
     * @param int $usuario_id  ID del usuario en sesión
     * @return array           Lista de préstamos activos
     *
     * SQL generado:
     *   SELECT * FROM Prestamos WHERE usuario_id=? AND estado=?
     *   Parámetros: [$usuario_id, 'activo']
     */
    public function getPrestamosActivos(int $usuario_id): array
    {
        $response = $this->get("Prestamos")
            ->where(["usuario_id", "estado"], ["=", "="], ["AND"])
            ->execute([$usuario_id, 'activo']);

        return $response;
    }

    /**
     * getCuentas() — Cuentas activas del usuario
     *
     * Retorna todas las cuentas donde `activa = 1`.
     *
     * @param int $usuario_id  ID del usuario en sesión
     * @return array           Lista de cuentas activas
     *
     * SQL generado:
     *   SELECT * FROM Cuentas WHERE usuario_id=? AND activa=?
     *   Parámetros: [$usuario_id, 1]
     *
     * NOTA: Verifica si el campo en tu BD es `activa` o `estado`.
     * CuentasModel usa `estado`, aquí se usa `activa`.
     * Unificar el nombre de columna según el esquema real.
     */
    public function getCuentas(int $usuario_id): array
    {
        $response = $this->get("Cuentas")
            ->where(["usuario_id", "activa"], ["=", "="], ["AND"])
            ->execute([$usuario_id, 1]);

        return $response;
    }
}

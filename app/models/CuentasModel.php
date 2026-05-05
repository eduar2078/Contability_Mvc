<?php
/**
 * ============================================================
 *  CuentasModel.php — Modelo de Cuentas Financieras
 * ============================================================
 *
 *  PROPÓSITO:
 *  Gestiona todas las operaciones de base de datos sobre la
 *  tabla `Cuentas`. Permite consultar, filtrar y crear cuentas
 *  financieras asociadas a un usuario.
 *
 *  TABLA PRINCIPAL: Cuentas
 *  ┌─────────────────────────────────────────────────────────┐
 *  │ id          INT  PK IDENTITY                            │
 *  │ usuario_id  INT  FK → Usuarios.id                       │
 *  │ nombre      NVARCHAR(100)                               │
 *  │ tipo_cuenta INT  FK → Tipo_cuenta.id                    │
 *  │ descripcion NVARCHAR(255)                               │
 *  │ estado      INT  (1 = activa, 0 = inactiva)             │
 *  └─────────────────────────────────────────────────────────┘
 *
 *  MÉTODOS:
 *  ┌─────────────────────────────────────────────────────────┐
 *  │ getCounts()         → Cuentas activas (para selects)    │
 *  │ getAllcountUser()    → Todas las cuentas del usuario     │
 *  │ getCountsUser()     → Cuentas filtradas por tipo/estado │
 *  │ setCreateaacount()  → Crear nueva cuenta                │
 *  └─────────────────────────────────────────────────────────┘
 * ============================================================
 */

namespace app\models;

use app\database\Database;

class CuentasModel extends Database
{
    /**
     * getCounts() — Cuentas activas de un usuario (para dropdowns)
     *
     * Retorna solo id y nombre de las cuentas activas (estado = 1).
     * Se usa principalmente para poblar los selectores del formulario
     * de transacciones.
     *
     * @param int $id  ID del usuario en sesión
     * @return array   Lista de ['id' => ..., 'nombre' => ...]
     *
     * SQL generado:
     *   SELECT id, nombre FROM Cuentas
     *   WHERE usuario_id = ? AND estado = ?
     *   Parámetros: [$id, 1]
     */
    public function getCounts(int $id): array
    {
        $response = $this->get("Cuentas", ["id", "nombre"])
            ->where(["usuario_id", "estado"], ["=", "="], ["AND"])
            ->execute([$id, 1]);

        return $response;
    }

    /**
     * getAllcountUser() — Todas las cuentas del usuario (sin filtro de estado)
     *
     * A diferencia de getCounts(), este método retorna TODAS las cuentas
     * del usuario independientemente de si están activas o no.
     * Útil para vistas de administración o reportes completos.
     *
     * @param int $id  ID del usuario en sesión
     * @return array   Lista de ['id' => ..., 'nombre' => ...]
     *
     * SQL generado:
     *   SELECT id, nombre FROM Cuentas WHERE usuario_id = ?
     */
    public function getAllcountUser(int $id): array
    {
        $response = $this->get("Cuentas", ["id", "nombre"])
            ->where(["usuario_id"], ["="], [])
            ->execute([$id]);

        return $response;
    }

    /**
     * getCountsUser() — Cuentas filtradas por tipo y estado con JOIN a estados
     *
     * Retorna cuentas de un usuario aplicando filtros de tipo de cuenta
     * y estado. Hace JOIN con la tabla `estados` para obtener la
     * descripción textual del estado (ej: "Activa", "Inactiva").
     *
     * @param int $id          ID del usuario en sesión
     * @param int $tipo_cuenta ID del tipo de cuenta a filtrar (FK → Tipo_cuenta.id)
     * @param int $estado      ID del estado a filtrar (FK → estados.id)
     * @return array           Lista con nombre de cuenta y descripción del estado
     *
     * SQL generado:
     *   SELECT Cuentas.nombre, estados.tipo_estado
     *   FROM Cuentas
     *   INNER JOIN estados ON estados.id = Cuentas.estado
     *   WHERE usuario_id = ? AND tipo_cuenta = ? AND Cuentas.estado = ?
     */
    public function getCountsUser(int $id, int $tipo_cuenta, int $estado): array
    {
        $response = $this->get("Cuentas", ["Cuentas.nombre", "estados.tipo_estado"])
            ->join("estados", "estados.id", "Cuentas.estado", "INNER")
            ->where(
                ["usuario_id", "tipo_cuenta", "Cuentas.estado"],
                ["=", "=", "="],
                ["AND", "AND"]
            )
            ->execute([$id, $tipo_cuenta, $estado]);

        return $response;
    }

    /**
     * setCreateaacount() — Crear una nueva cuenta financiera
     *
     * Inserta un nuevo registro en la tabla Cuentas vinculado
     * al usuario en sesión. El estado inicial siempre es 1 (activa).
     *
     * @param int    $id                         ID del usuario propietario
     * @param string $input_create_aacount       Nombre de la cuenta
     * @param int    $select_create_aacount      ID del tipo de cuenta
     * @param string $description_create_aacount Descripción opcional
     * @return bool                              true si se creó, false si falló
     *
     * SQL generado:
     *   INSERT INTO Cuentas (usuario_id, nombre, Tipo_cuenta, descripcion, estado)
     *   VALUES (?, ?, ?, ?, ?)
     *   Parámetros: [$id, $nombre, $tipo, $descripcion, 1]
     *
     * NOTA: La columna en BD se llama `Tipo_cuenta` (con mayúscula).
     *       Verificar que coincida exactamente con el esquema.
     */
    public function setCreateaacount(
        int    $id,
        string $input_create_aacount,
        int    $select_create_aacount,
        string $description_create_aacount
    ): bool {
        $response = $this->set("Cuentas", ["usuario_id", "nombre", "Tipo_cuenta", "descripcion", "estado"])
            ->execute([$id, $input_create_aacount, $select_create_aacount, $description_create_aacount, 1]);

        return (bool) $response;
    }
}

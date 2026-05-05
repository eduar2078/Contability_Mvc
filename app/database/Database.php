<?php
/**
 * ============================================================
 *  Database.php — Query Builder Personalizado
 * ============================================================
 *
 *  PROPÓSITO:
 *  Clase base que actúa como un Query Builder ligero sobre PDO.
 *  Todos los Models extienden esta clase para heredar los
 *  métodos de construcción y ejecución de consultas SQL.
 *
 *  ARQUITECTURA:
 *  Database  ← Connection::connect()
 *      ↑
 *  Todos los Models (UserModel, TransaccionModel, etc.)
 *      ↑
 *  Controllers usan los Models para operar la BD
 *
 *  MÉTODOS PRINCIPALES:
 *  ┌──────────────────────────────────────────────────────┐
 *  │ get($table, $cols)  → SELECT cols FROM table         │
 *  │ set($table, $cols)  → INSERT INTO table (cols)       │
 *  │ put($table, $cols)  → UPDATE table SET col=?         │
 *  │ delete($table)      → DELETE FROM table              │
 *  │                                                      │
 *  │ where($cols, $ops, $logic) → agrega cláusula WHERE  │
 *  │ join($tbl, $on, $col, $type) → agrega JOIN           │
 *  │ whereBetween($col)  → agrega WHERE col BETWEEN ? AND?│
 *  │                                                      │
 *  │ execute($params)    → ejecuta y retorna resultados   │
 *  └──────────────────────────────────────────────────────┘
 *
 *  PATRÓN: Fluent Interface (Method Chaining)
 *  Ejemplo de uso:
 *    $this->get("Usuarios", ["id", "nombre"])
 *         ->where(["activo"], ["="], [])
 *         ->execute([1]);
 *
 *  SEGURIDAD:
 *  Todas las consultas usan Prepared Statements con parámetros
 *  posicionales (?), lo que previene SQL Injection.
 * ============================================================
 */

namespace app\database;

use PDO;
use PDOException;

class Database
{
    /** @var PDO  Conexión activa reutilizada de Connection::connect() */
    protected PDO $db;

    /** @var string  Consulta SQL en construcción (se arma con cada método) */
    private string $query = '';

    /** @var string  Tipo de operación: 'SELECT', 'INSERT', 'UPDATE', 'DELETE' */
    private string $queryType = '';

    /** @var string  Nombre de la tabla objetivo */
    private string $table = '';

    /** @var string  Cláusulas WHERE acumuladas */
    private string $whereClause = '';

    /** @var string  Cláusulas JOIN acumuladas */
    private string $joinClause = '';

    /** @var string  Cláusula BETWEEN acumulada */
    private string $betweenClause = '';

    /**
     * Constructor
     * ───────────
     * Obtiene la conexión Singleton desde Connection::connect().
     * Al extender Database, todos los Models ya tienen $this->db lista.
     */
    public function __construct()
    {
        $this->db = Connection::connect();
    }

    // ============================================================
    //  MÉTODOS DE CONSTRUCCIÓN DE CONSULTAS (Method Chaining)
    // ============================================================

    /**
     * get() — Inicia un SELECT
     *
     * @param string $table  Tabla a consultar
     * @param array  $cols   Columnas a seleccionar ([] = SELECT *)
     * @return $this
     */
    public function get(string $table, array $cols = []): static
    {
        $this->reset();
        $this->queryType = 'SELECT';
        $this->table     = $table;

        // Si no se especifican columnas, selecciona todo (*)
        $columns    = empty($cols) ? '*' : implode(', ', $cols);
        $this->query = "SELECT $columns FROM $table";

        return $this;
    }

    /**
     * set() — Inicia un INSERT
     *
     * @param string $table  Tabla donde insertar
     * @param array  $cols   Nombres de las columnas
     * @return $this
     *
     * Los valores se pasan como '?' y se proveen en execute().
     */
    public function set(string $table, array $cols): static
    {
        $this->reset();
        $this->queryType = 'INSERT';
        $this->table     = $table;

        $colNames    = implode(', ', $cols);
        $placeholders = implode(', ', array_fill(0, count($cols), '?'));

        $this->query = "INSERT INTO $table ($colNames) VALUES ($placeholders)";

        return $this;
    }

    /**
     * put() — Inicia un UPDATE
     *
     * @param string $table  Tabla a actualizar
     * @param array  $cols   Columnas a modificar
     * @return $this
     *
     * Genera: UPDATE table SET col1=?, col2=?, ...
     * Los valores nuevos + condiciones WHERE se pasan en execute().
     */
    public function put(string $table, array $cols): static
    {
        $this->reset();
        $this->queryType = 'UPDATE';
        $this->table     = $table;

        $setClauses  = implode(', ', array_map(fn($c) => "$c = ?", $cols));
        $this->query = "UPDATE $table SET $setClauses";

        return $this;
    }

    /**
     * delete() — Inicia un DELETE
     *
     * @param string $table  Tabla de la que eliminar
     * @return $this
     *
     * ⚠️  Siempre acompaña con where() para no borrar todo.
     */
    public function delete(string $table): static
    {
        $this->reset();
        $this->queryType = 'DELETE';
        $this->table     = $table;
        $this->query     = "DELETE FROM $table";

        return $this;
    }

    /**
     * where() — Agrega cláusula WHERE con múltiples condiciones
     *
     * @param array $cols      Columnas a comparar
     * @param array $operators Operadores SQL (=, <>, >, <, LIKE, etc.)
     * @param array $logic     Conectores entre condiciones (AND, OR)
     * @return $this
     *
     * Ejemplo: ->where(["activo","tipo"], ["=","="], ["AND"])
     *   → WHERE activo = ? AND tipo = ?
     */
    public function where(array $cols, array $operators, array $logic): static
    {
        $conditions = [];
        foreach ($cols as $i => $col) {
            $conditions[] = "$col {$operators[$i]} ?";
        }

        // Une condiciones con los conectores lógicos (AND/OR)
        $result = '';
        foreach ($conditions as $i => $cond) {
            $result .= ($i === 0 ? $cond : ' ' . ($logic[$i - 1] ?? 'AND') . ' ' . $cond);
        }

        $this->whereClause = " WHERE $result";

        return $this;
    }

    /**
     * join() — Agrega una cláusula JOIN
     *
     * @param array|string $tables   Tabla(s) a unir
     * @param array|string $onLeft   Columna(s) izquierda del ON
     * @param array|string $onRight  Columna(s) derecha del ON
     * @param string       $type     Tipo de JOIN (INNER, LEFT, RIGHT)
     * @return $this
     *
     * Ejemplo: ->join("categorias", "categorias.id", "categoria_id")
     */
    public function join($tables, $onLeft, $onRight, string $type = 'INNER'): static
    {
        $tables   = (array) $tables;
        $onLeft   = (array) $onLeft;
        $onRight  = (array) $onRight;

        foreach ($tables as $i => $table) {
            $left  = $onLeft[$i]  ?? $onLeft[0];
            $right = $onRight[$i] ?? $onRight[0];
            $this->joinClause .= " $type JOIN $table ON $left = $right";
        }

        return $this;
    }

    /**
     * whereBetween() — Agrega WHERE col BETWEEN ? AND ?
     *
     * @param string $col  Columna a filtrar por rango
     * @return $this
     *
     * Los dos valores (inicio y fin) se pasan al final de execute().
     */
    public function whereBetween(string $col): static
    {
        // Si ya hay un WHERE, agrega AND; si no, agrega WHERE
        if ($this->whereClause !== '') {
            $this->betweenClause = " AND $col BETWEEN ? AND ?";
        } else {
            $this->betweenClause = " WHERE $col BETWEEN ? AND ?";
        }

        return $this;
    }

    // ============================================================
    //  EJECUCIÓN
    // ============================================================

    /**
     * execute() — Ejecuta la consulta construida
     *
     * @param array $params  Parámetros en orden para los '?' de la consulta
     * @return array|bool
     *   - SELECT → array de resultados (puede estar vacío)
     *   - INSERT/UPDATE/DELETE → true si tuvo efecto, false si no
     *
     * Manejo de errores:
     *   Si PDO lanza una excepción, se registra en error_log
     *   y se retorna false (no se rompe la app).
     */
    public function execute(array $params = []): array|bool
    {
        // Ensamblado final del SQL: base + JOINs + WHERE + BETWEEN
        $fullQuery = $this->query
            . $this->joinClause
            . $this->whereClause
            . $this->betweenClause;

        try {
            $stmt = $this->db->prepare($fullQuery);
            $stmt->execute($params);

            // SELECT retorna todos los resultados como array asociativo
            if ($this->queryType === 'SELECT') {
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            }

            // Para INSERT/UPDATE/DELETE: retorna true si afectó alguna fila
            return $stmt->rowCount() > 0;

        } catch (PDOException $e) {
            error_log("[Database] Error en query: $fullQuery | Params: " . json_encode($params) . " | Error: " . $e->getMessage());
            return false;
        }
    }

    // ============================================================
    //  UTILIDADES INTERNAS
    // ============================================================

    /**
     * reset() — Limpia el estado interno del builder
     * Se llama automáticamente al iniciar get/set/put/delete
     * para que cada consulta empiece desde cero.
     */
    private function reset(): void
    {
        $this->query        = '';
        $this->queryType    = '';
        $this->table        = '';
        $this->whereClause  = '';
        $this->joinClause   = '';
        $this->betweenClause = '';
    }
}

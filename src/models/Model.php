<?php

namespace models;

use config\Database;
use const config\CONFIG_PATH;

/**
 * Clase abstracta base para todos los modelos de base de datos.
 * Define la estructura común y métodos genéricos que las clases hijas heredan.
 */
abstract class Model
{
    // Cada clase hija debe definir su propia tabla
    protected static $table;

    // MÉTODOS ABSTRACTOS — Las clases hijas están obligadas a implementarlos
    public abstract function save();
    public abstract function destroy();

    /**
     * Obtiene todos los registros de la tabla correspondiente al modelo.
     * Ejemplo: Employee::all() devuelve todos los empleados.
     */
    public static function all(): array
    {
        // 1. Conectar a la base de datos
        $db = new Database();
        $db->connectDB(CONFIG_PATH);

        // 2. Obtener el nombre de la tabla de la clase hija
        $table = static::$table;

        // 3. Obtener automáticamente los nombres de las columnas
        $columns = implode(', ', self::getTableColumns($db, $table));

        // 4. Construir y ejecutar la consulta SQL
        $sql = "SELECT $columns FROM $table ORDER BY 1"; // ORDER BY 1 = ordenar por primera columna
        $result = $db->conn->query($sql);

        // 5. Procesar los resultados
        $rows = [];
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $objecte = new static(...array_values($row));
                $rows[] = $objecte;
            }
        }

        // 6. Cerrar la conexión y devolver el resultado
        $db->closeDB();
        return $rows;
    }

    // MÉTODO GETTABLECOLUMNS() - Consulta la base de datos para saber qué columnas tiene cada tabla
    protected static function getTableColumns($db, $table): array
    {
        // Obtener el nombre de la base de datos actual (por ejemplo, 'HR')
        $databaseName = $db->conn->query("SELECT DATABASE()")->fetch_row()[0];

        // Consultar el diccionario de datos de MySQL
        $sql = "SELECT column_name 
                FROM information_schema.columns 
                WHERE table_schema = '$databaseName'  -- Base de datos actual
                AND table_name = '$table'             -- Tabla que nos interesa
                ORDER BY ordinal_position";           // En el orden correcto

        $result = $db->conn->query($sql);

        // Recoger todos los nombres de columna en un array
        $columns = [];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $columns[] = $row['COLUMN_NAME']; // Ejemplo: 'employee_id', 'first_name', etc.
            }
        }
        return $columns;
    }

    // MÉTODO GETPRIMARYKEY() - Encuentra la clave primaria de una tabla
    protected function getPrimaryKey($db, $table)
    {
        // Obtener el nombre de la base de datos actual
        $databaseName = $db->conn->query("SELECT DATABASE()")->fetch_row()[0];

        // Consultar las claves primarias en el diccionario de datos
        $sql = "SELECT column_name 
                FROM information_schema.key_column_usage 
                WHERE table_schema = '$databaseName' 
                AND table_name = '$table' 
                AND constraint_name = 'PRIMARY'";

        $result = $db->conn->query($sql);
        $row = $result->fetch_assoc();

        // Devolver el nombre de la columna PK o null si no existe
        return $row['COLUMN_NAME'] ?? null;
    }

    /**
     * MÉTODO GETPARAMTYPES() - Determina los tipos de datos para bind_param()
     * Convierte valores PHP en tipos MySQL para consultas preparadas
     */
    protected static function getParamTypes(array $values): string
    {
        $types = '';
        foreach ($values as $v) {
            if (is_int($v))
                $types .= 'i';
            elseif (is_float($v))
                $types .= 'd';
            else
                $types .= 's';
        }
        return $types;
    }
}

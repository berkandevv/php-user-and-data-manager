<?php

namespace models;

use config\Database;
use const config\CONFIG_PATH;

class Region extends Model
{
    protected static $table = 'regions';

    public function __construct(
        public ?int $region_id = null,
        public ?string $region_name = null
    ) {}

    /**
     * Guarda la región en la base de datos.
     * Si el registro ya existe (por clave primaria), actualiza sus datos.
     */
    public function save(): void
    {
        // Conectar a la base de datos
        $db = new Database();

        try {
            $db->connectDB(CONFIG_PATH);

            // Insertar o actualizar la región
            $sql = "INSERT INTO regions (region_id, region_name) 
                    VALUES (?, ?)
                    ON DUPLICATE KEY UPDATE
                        region_name = VALUES(region_name)";

            $stmt = $db->conn->prepare($sql);
            $stmt->bind_param("is", $this->region_id, $this->region_name);

            // Ejecutar sin guardar el resultado
            $stmt->execute();
            // Confirmar cambios
            $db->conn->commit();

        } catch (\Exception $e) {
            if ($db->conn) {
                $db->conn->rollback();
            }
            throw new \Exception("Error saving region: " . $e->getMessage());
        } finally {
            if ($db->conn) {
                $db->closeDB();
            }
        }
    }

    // Elimina una región de la base de datos según su ID.
    public function destroy(): void
    {
        $db = new Database();

        try {
            $db->connectDB(CONFIG_PATH);

            if (!$this->region_id) {
                throw new \Exception("Region ID not provided.");
            }

            $sql = "DELETE FROM regions WHERE region_id = ?";
            $stmt = $db->conn->prepare($sql);
            $stmt->bind_param("i", $this->region_id);

            $stmt->execute();
            $db->conn->commit();

        } catch (\Throwable $e) {
            // Maneja el error 1451: no permite eliminar el registro por referencias en otras tablas
            if ($db->conn && $db->conn->errno === 1451) {
                $db->conn->rollback();
                throw new \Exception(
                    "Cannot delete this region because it is referenced by other records (for example, countries). " .
                        "Please remove or update those related records before deleting this region."
                );
            }

            if ($db->conn) {
                $db->conn->rollback();
            }
            throw new \Exception("Error deleting region: " . $e->getMessage());
        } finally {
            if ($db->conn) {
                $db->closeDB();
            }
        }
    }
}

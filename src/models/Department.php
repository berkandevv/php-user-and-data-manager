<?php

namespace models;

use config\Database;
use const config\CONFIG_PATH;

class Department extends Model
{
    protected static $table = 'departments';

    public function __construct(
        public ?int $department_id = null,
        public ?string $department_name = null,
        public ?int $manager_id = null,
        public ?int $location_id = null
    ) {}

    /**
     * Guarda el departamento en la base de datos.
     * Si el registro ya existe (por clave primaria), actualiza sus datos.
     */
    public function save(): void
    {
        $db = new Database();

        try {
            $db->connectDB(CONFIG_PATH);

            // Insertar o actualizar el departamento
            $sql = "INSERT INTO departments 
                        (department_id, department_name, manager_id, location_id) 
                    VALUES (?, ?, ?, ?)
                    ON DUPLICATE KEY UPDATE
                        department_name = VALUES(department_name),
                        manager_id = VALUES(manager_id),
                        location_id = VALUES(location_id)";

            $stmt = $db->conn->prepare($sql);
            $stmt->bind_param(
                "isii",
                $this->department_id,
                $this->department_name,
                $this->manager_id,
                $this->location_id
            );

            // Ejecutar sin guardar el resultado
            $stmt->execute();
            // Confirmar cambios
            $db->conn->commit();

        } catch (\Exception $e) {
            if ($db->conn) $db->conn->rollback();
            throw new \Exception("Error saving department: " . $e->getMessage());
        } finally {
            if ($db->conn) $db->closeDB();
        }
    }

    // Elimina un departamento de la base de datos según su ID.
    public function destroy(): void
    {
        $db = new Database();

        try {
            $db->connectDB(CONFIG_PATH);

            if (!$this->department_id) {
                throw new \Exception("Department ID not provided.");
            }

            $sql = "DELETE FROM departments WHERE department_id = ?";
            $stmt = $db->conn->prepare($sql);
            $stmt->bind_param("i", $this->department_id);

            $stmt->execute();
            $db->conn->commit();

        } catch (\Throwable $e) {
            // Maneja el error 1451: no permite eliminar el registro por referencias en otras tablas
            if ($db->conn && $db->conn->errno === 1451) {
                $db->conn->rollback();
                throw new \Exception(
                    "Cannot delete this department because it is referenced by other records (for example, assigned employees). " .
                        "Please reassign or remove those related records before deleting this department."
                );
            }

            if ($db->conn) {
                $db->conn->rollback();
            }
            throw new \Exception("Error deleting department: " . $e->getMessage());
        } finally {
            if ($db->conn) {
                $db->closeDB();
            }
        }
    }
}

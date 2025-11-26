<?php

namespace models;

use config\Database;
use const config\CONFIG_PATH;

class Job extends Model
{
    protected static $table = 'jobs';

    public function __construct(
        public ?string $job_id = null,
        public ?string $job_title = null,
        public ?float $min_salary = null,
        public ?float $max_salary = null
    ) {}

    /**
     * Guarda el trabajo en la base de datos.
     * Si el registro ya existe (por clave primaria), actualiza sus datos.
     */
    public function save(): void
    {
        $db = new Database();

        try {
            $db->connectDB(CONFIG_PATH);

            // Insertar o actualizar el trabajo
            $sql = "INSERT INTO jobs 
                        (job_id, job_title, min_salary, max_salary) 
                    VALUES (?, ?, ?, ?)
                    ON DUPLICATE KEY UPDATE
                        job_title = VALUES(job_title),
                        min_salary = VALUES(min_salary),
                        max_salary = VALUES(max_salary)";

            $stmt = $db->conn->prepare($sql);
            $stmt->bind_param(
                "ssdd",
                $this->job_id,
                $this->job_title,
                $this->min_salary,
                $this->max_salary
            );

            // Ejecutar sin guardar el resultado
            $stmt->execute();
            // Confirmar cambios
            $db->conn->commit();

        } catch (\Exception $e) {
            if ($db->conn) $db->conn->rollback();
            throw new \Exception("Error saving job: " . $e->getMessage());
        } finally {
            if ($db->conn) $db->closeDB();
        }
    }

    // Elimina un trabajo de la base de datos según su ID.
    public function destroy(): void
    {
        $db = new Database();

        try {
            $db->connectDB(CONFIG_PATH);

            if (!$this->job_id) {
                throw new \Exception("Job ID not provided.");
            }

            $sql = "DELETE FROM jobs WHERE job_id = ?";
            $stmt = $db->conn->prepare($sql);
            $stmt->bind_param("s", $this->job_id);

            $stmt->execute();
            $db->conn->commit();

        } catch (\Throwable $e) {
            // Maneja el error 1451: no permite eliminar el registro por referencias en otras tablas
            if ($db->conn && $db->conn->errno === 1451) {
                $db->conn->rollback();
                throw new \Exception(
                    "Cannot delete this job because it is referenced by other records (for example, employees or job history). " .
                        "Please reassign or remove those related records before deleting this job."
                );
            }

            if ($db->conn) {
                $db->conn->rollback();
            }
            throw new \Exception("Error deleting job: " . $e->getMessage());
        } finally {
            if ($db->conn) {
                $db->closeDB();
            }
        }
    }
}

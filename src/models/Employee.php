<?php

namespace models;

use config\Database;
use const config\CONFIG_PATH;

class Employee extends Model
{
    protected static $table = 'employees';

    public function __construct(
        public ?int $employee_id = null,
        public ?string $first_name = null,
        public ?string $last_name = null,
        public ?string $email = null,
        public ?string $phone_number = null,
        public ?string $hire_date = null,
        public ?string $job_id = null,
        public ?float $salary = null,
        public ?float $commission_pct = null,
        public ?int $manager_id = null,
        public ?int $department_id = null
    ) {}

    /**
     * Guarda el empleado en la base de datos.
     * Si el registro ya existe (por clave primaria), actualiza sus datos.
     */
    public function save(): void
    {
        // Conectar a la base de datos
        $db = new Database();

        try {
            $db->connectDB(CONFIG_PATH);

            // Insertar o actualizar el empleado
            $sql = "INSERT INTO employees 
                    (employee_id, first_name, last_name, email, phone_number, 
					hire_date, job_id, salary, commission_pct, manager_id, department_id) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                    ON DUPLICATE KEY UPDATE
                        first_name     = VALUES(first_name),
                        last_name      = VALUES(last_name),
                        email          = VALUES(email),
                        phone_number   = VALUES(phone_number),
                        hire_date      = VALUES(hire_date),
                        job_id         = VALUES(job_id),
                        salary         = VALUES(salary),
                        commission_pct = VALUES(commission_pct),
                        manager_id     = VALUES(manager_id),
                        department_id  = VALUES(department_id)";

            $stmt = $db->conn->prepare($sql);
            $stmt->bind_param(
                "issssssddii",
                $this->employee_id,
                $this->first_name,
                $this->last_name,
                $this->email,
                $this->phone_number,
                $this->hire_date,
                $this->job_id,
                $this->salary,
                $this->commission_pct,
                $this->manager_id,
                $this->department_id
            );

            // Ejecutar sin guardar el resultado
            $stmt->execute();
            // Confirmar cambios
            $db->conn->commit();

        } catch (\Exception $e) {
            if ($db->conn)
                $db->conn->rollback();
            throw new \Exception("Error saving employee: " . $e->getMessage());
        } finally {
            if ($db->conn)
                $db->closeDB();
        }
    }

    // Elimina un empleado de la base de datos según su ID.
    public function destroy(): void
    {
        $db = new Database();

        try {
            $db->connectDB(CONFIG_PATH);

            if (!$this->employee_id) {
                throw new \Exception("Employee ID not provided.");
            }

            $sql = "DELETE FROM employees WHERE employee_id = ?";
            $stmt = $db->conn->prepare($sql);
            $stmt->bind_param("i", $this->employee_id);

            $stmt->execute();
            $db->conn->commit();

        } catch (\Throwable $e) {
            // Maneja el error 1451: no permite eliminar el registro por referencias en otras tablas
            if ($db->conn && $db->conn->errno === 1451) {
                $db->conn->rollback();
                throw new \Exception(
                    "Cannot delete this employee because it is referenced by other records (for example, as a manager or in an order). " .
                        "Please remove or reassign those related records before deleting this employee."
                );
            }

            if ($db->conn) {
                $db->conn->rollback();
            }
            throw new \Exception("Error deleting employee: " . $e->getMessage());
        } finally {
            if ($db->conn) {
                $db->closeDB();
            }
        }
    }
}

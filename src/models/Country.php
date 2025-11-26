<?php

namespace models;

use config\Database;
use const config\CONFIG_PATH;

class Country extends Model
{
    protected static $table = 'countries';

    public function __construct(
        public ?string $country_id = null,
        public ?string $country_name = null,
        public ?int $region_id = null
    ) {}

    /**
     * Guarda el país en la base de datos.
     * Si el registro ya existe (por clave primaria), actualiza sus datos.
     */
    public function save(): void
    {
        // Conectar a la base de datos
        $db = new Database();

        try {
            $db->connectDB(CONFIG_PATH);

            // Normalizar ID de país: 2 letras en mayúsculas
            if ($this->country_id) {
                $this->country_id = strtoupper(trim($this->country_id));
            }

            // Insertar o actualizar el país
            $sql = "INSERT INTO countries (country_id, country_name, region_id) 
                    VALUES (?, ?, ?)
                    ON DUPLICATE KEY UPDATE
                        country_name = VALUES(country_name),
                        region_id    = VALUES(region_id)";

            $stmt = $db->conn->prepare($sql);
            $stmt->bind_param(
                "ssi",
                $this->country_id,
                $this->country_name,
                $this->region_id
            );

            // Ejecutar sin guardar el resultado
            $stmt->execute();
            // Confirmar cambio
            $db->conn->commit();

        } catch (\Exception $e) {
            if ($db->conn) {
                $db->conn->rollback();
            }
            throw new \Exception("Error saving country: " . $e->getMessage());
        } finally {
            if ($db->conn) {
                $db->closeDB();
            }
        }
    }

    // Elimina un país de la base de datos según su ID.
    public function destroy(): void
    {
        $db = new Database();

        try {
            $db->connectDB(CONFIG_PATH);

            if (!$this->country_id) {
                throw new \Exception("Country ID not provided.");
            }

            $sql = "DELETE FROM countries WHERE country_id = ?";
            $stmt = $db->conn->prepare($sql);
            $stmt->bind_param("s", $this->country_id);

            $stmt->execute();
            $db->conn->commit();

        } catch (\Throwable $e) {
            // Maneja el error 1451: no permite eliminar el registro por referencias en otras tablas
            if ($db->conn && $db->conn->errno === 1451) {
                $db->conn->rollback();
                throw new \Exception(
                    "Cannot delete this country because it is referenced by other records (for example, locations or regions). " .
                        "Please remove or update those related records before deleting this country."
                );
            }

            if ($db->conn) {
                $db->conn->rollback();
            }
            throw new \Exception("Error deleting country: " . $e->getMessage());
        } finally {
            if ($db->conn) {
                $db->closeDB();
            }
        }
    }
}

<?php

namespace models;

use config\Database;
use const config\CONFIG_PATH;

class Location extends Model
{

    protected static $table = 'locations';

    public function __construct(
        public ?int $location_id = null,
        public ?string $street_address = null,
        public ?string $postal_code = null,
        public ?string $city = null,
        public ?string $state_province = null,
        public ?string $country_id = null
    ) {}

    /**
     * Guarda la ubicación en la base de datos.
     * Si el registro ya existe (por clave primaria), actualiza sus datos.
     */
    public function save(): void
    {
        // Conectar a la base de datos
        $db = new Database();

        try {
            $db->connectDB(CONFIG_PATH);

            // Insertar o actualizar la ubicación
            $sql = "INSERT INTO locations (location_id, street_address, postal_code, city, state_province, country_id) 
                    VALUES (?, ?, ?, ?, ?, ?)
                    ON DUPLICATE KEY UPDATE
                        street_address = VALUES(street_address),
                        postal_code    = VALUES(postal_code),
                        city           = VALUES(city),
                        state_province = VALUES(state_province),
                        country_id     = VALUES(country_id)";

            $stmt = $db->conn->prepare($sql);
            $stmt->bind_param(
                "isssss",
                $this->location_id,
                $this->street_address,
                $this->postal_code,
                $this->city,
                $this->state_province,
                $this->country_id
            );

            // Ejecutar sin guardar el resultado
            $stmt->execute();
            // Confirmar cambios
            $db->conn->commit();

        } catch (\Exception $e) {
            if ($db->conn) {
                $db->conn->rollback();
            }
            throw new \Exception("Error saving location: " . $e->getMessage());
        } finally {
            if ($db->conn) {
                $db->closeDB();
            }
        }
    }

    // Elimina una ubicación de la base de datos según su ID.
    public function destroy(): void
    {
        $db = new Database();

        try {
            $db->connectDB(CONFIG_PATH);

            if (!$this->location_id) {
                throw new \Exception("Location ID not provided.");
            }

            $sql = "DELETE FROM locations WHERE location_id = ?";
            $stmt = $db->conn->prepare($sql);
            $stmt->bind_param("i", $this->location_id);

            $stmt->execute();
            $db->conn->commit();

        } catch (\Throwable $e) {
            // Maneja el error 1451: no permite eliminar el registro por referencias en otras tablas
            if ($db->conn && $db->conn->errno === 1451) {
                $db->conn->rollback();
                throw new \Exception(
                    "Cannot delete this location because it is referenced by other records (for example, departments or warehouses). " .
                        "Please reassign or remove those related records before deleting this location."
                );
            }

            if ($db->conn) {
                $db->conn->rollback();
            }
            throw new \Exception("Error deleting location: " . $e->getMessage());
        } finally {
            if ($db->conn) {
                $db->closeDB();
            }
        }
    }
}

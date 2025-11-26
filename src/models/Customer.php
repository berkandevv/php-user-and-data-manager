<?php

namespace models;

use config\Database;
use const config\CONFIG_PATH;

class Customer extends Model
{
    protected static $table = 'customers';

    public function __construct(
        public ?int $customer_id = null,
        public ?string $cust_first_name = null,
        public ?string $cust_last_name = null,
        public ?string $cust_street_address = null,
        public ?string $cust_postal_code = null,
        public ?string $cust_city = null,
        public ?string $cust_state = null,
        public ?string $cust_country = null,
        public ?string $phone_numbers = null,
        public ?string $nls_language = null,
        public ?string $nls_territory = null,
        public ?float $credit_limit = null,
        public ?string $cust_email = null,
        public ?int $account_mgr_id = null,
        public ?string $cust_geo_location = null,
        public ?string $date_of_birth = null,
        public ?string $marital_status = null,
        public ?string $gender = null,
        public ?string $income_level = null
    ) {}

    /**
     * Guarda el cliente en la base de datos.
     * Si el registro ya existe (por clave primaria), actualiza sus datos.
     */
    public function save(): void
    {
        // Conectar a la base de datos
        $db = new Database();

        try {
            $db->connectDB(CONFIG_PATH);

            // Normalizar coordenadas vacías como NULL
            $geo_location = trim((string)$this->cust_geo_location) ?: null;

            $sql = "INSERT INTO customers 
                    (customer_id, cust_first_name, cust_last_name, cust_street_address, cust_postal_code, 
                    cust_city, cust_state, cust_country, phone_numbers, nls_language, nls_territory, 
                    credit_limit, cust_email, account_mgr_id, cust_geo_location, date_of_birth, 
                    marital_status, gender, income_level) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                    ON DUPLICATE KEY UPDATE
                        cust_first_name = VALUES(cust_first_name),
                        cust_last_name = VALUES(cust_last_name),
                        cust_street_address = VALUES(cust_street_address),
                        cust_postal_code = VALUES(cust_postal_code),
                        cust_city = VALUES(cust_city),
                        cust_state = VALUES(cust_state),
                        cust_country = VALUES(cust_country),
                        phone_numbers = VALUES(phone_numbers),
                        nls_language = VALUES(nls_language),
                        nls_territory = VALUES(nls_territory),
                        credit_limit = VALUES(credit_limit),
                        cust_email = VALUES(cust_email),
                        account_mgr_id = VALUES(account_mgr_id),
                        cust_geo_location = VALUES(cust_geo_location),
                        date_of_birth = VALUES(date_of_birth),
                        marital_status = VALUES(marital_status),
                        gender = VALUES(gender),
                        income_level = VALUES(income_level)";

            $stmt = $db->conn->prepare($sql);
            $stmt->bind_param(
                "isssssssssdssisssss",
                $this->customer_id,
                $this->cust_first_name,
                $this->cust_last_name,
                $this->cust_street_address,
                $this->cust_postal_code,
                $this->cust_city,
                $this->cust_state,
                $this->cust_country,
                $this->phone_numbers,
                $this->nls_language,
                $this->nls_territory,
                $this->credit_limit,
                $this->cust_email,
                $this->account_mgr_id,
                $geo_location,
                $this->date_of_birth,
                $this->marital_status,
                $this->gender,
                $this->income_level
            );

            // Ejecutar sin guardar el resultado
            $stmt->execute();
            // Confirmar cambios
            $db->conn->commit();

        } catch (\Exception $e) {
            if ($db->conn) $db->conn->rollback();
            throw new \Exception("Error saving customer: " . $e->getMessage());
        } finally {
            if ($db->conn) $db->closeDB();
        }
    }

    // Elimina un cliente de la base de datos según su ID.
    public function destroy(): void
    {
        $db = new Database();

        try {
            $db->connectDB(CONFIG_PATH);

            if (!$this->customer_id) {
                throw new \Exception("Customer ID not provided.");
            }

            $sql = "DELETE FROM customers WHERE customer_id = ?";
            $stmt = $db->conn->prepare($sql);
            $stmt->bind_param("i", $this->customer_id);

            $stmt->execute();
            $db->conn->commit();

        } catch (\Throwable $e) {
            // Maneja el error 1451: no permite eliminar el registro por referencias en otras tablas
            if ($db->conn && $db->conn->errno === 1451) {
                $db->conn->rollback();
                throw new \Exception(
                    "Cannot delete this customer because it is referenced by other records (for example, orders). " .
                        "Please remove or reassign those related records before deleting this customer."
                );
            }

            if ($db->conn) {
                $db->conn->rollback();
            }
            throw new \Exception("Error deleting customer: " . $e->getMessage());
        } finally {
            if ($db->conn) {
                $db->closeDB();
            }
        }
    }
}

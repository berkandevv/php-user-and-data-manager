<?php

namespace config;

// Variable global para no repetir siempre la ruta
const CONFIG_PATH = __DIR__ . '/config.db';
class Database
{
    public function __construct(public ?\mysqli $conn = null) {}

    // Método para cargar la configuración desde el fichero
    public static function loadConfig($fitxer = CONFIG_PATH): array
    {
        $config = [];  // Inicializamos un array vacío para almacenar las variables

        // Verificamos que el archivo exista
        if (file_exists($fitxer)) {
            // Leemos el archivo línea por línea
            $linies = file($fitxer, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

            // Recorremos cada línea del archivo
            foreach ($linies as $linia) {
                // Comprobamos si la línea es un comentario
                $linia = trim($linia);
                if (strpos(trim($linia), '#') !== 0) {
                    list($clau, $valor) = explode('=', $linia, 2);
                    $config[trim($clau)] = trim($valor); // Almacenamos la clave y el valor en el array asociativo
                }
            }
        } else {
            die("El fitxer de configuració no existeix.");
        }

        // Devolvemos el array asociativo con las variables del archivo
        return $config;
    }

    // Método para conectarse a la base de datos
    public function connectDB($configPath): void
    {
        // Cargamos la configuración desde el archivo
        $config = self::loadConfig($configPath);

        // Conectamos a la base de datos
        $this->conn = new \mysqli($config['DB_HOST'], $config['DB_USERNAME'], $config['DB_PASSWORD'], $config['DB_DATABASE'], $config['DB_PORT']);

        // Desactivamos el autocommit e iniciamos una transacción
        $this->conn->autocommit(false);
        $this->conn->begin_transaction();


        // Comprobamos si hay errores en la conexión
        if ($this->conn->connect_error) {
            die("Error en la connexió: " . $this->conn->connect_error);
        }
    }

    // Método para cerrar la conexión a la base de datos
    public function closeDB(): void
    {
        if ($this->conn) {
            $this->conn->close();
        }
    }
}

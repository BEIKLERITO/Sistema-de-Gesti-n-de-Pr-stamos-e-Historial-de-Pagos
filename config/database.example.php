<?php
/**
 * Archivo de ejemplo de configuración de base de datos
 * 
 * INSTRUCCIONES:
 * 1. Copia este archivo y renómbralo a database.php
 * 2. Ajusta los valores según tu configuración local
 * 3. NO subas database.php al repositorio (mantén tus credenciales privadas)
 */

class Database {
    // Configuración de la base de datos
    private $host = 'localhost';           // Host de MySQL (generalmente 'localhost')
    private $db_name = 'sistema_prestamos'; // Nombre de la base de datos
    private $username = 'root';            // Usuario de MySQL
    private $password = '';                // Contraseña de MySQL (vacía por defecto en XAMPP)
    private $charset = 'utf8mb4';          // Codificación de caracteres
    
    private $conn;

    /**
     * Obtiene la conexión a la base de datos
     * @return PDO|null
     */
    public function getConnection() {
        $this->conn = null;

        try {
            $dsn = "mysql:host={$this->host};dbname={$this->db_name};charset={$this->charset}";
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE  => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            $this->conn = new PDO($dsn, $this->username, $this->password, $options);
        } catch(PDOException $e) {
            error_log("Error de conexión: " . $e->getMessage());
            die("Error de conexión a la base de datos. Por favor, contacte al administrador.");
        }

        return $this->conn;
    }

    /**
     * Cierra la conexión
     */
    public function closeConnection() {
        $this->conn = null;
    }
}


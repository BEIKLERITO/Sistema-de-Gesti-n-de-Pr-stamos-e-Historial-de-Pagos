<?php
/**
 * Modelo para la gestión de clientes
 * Implementa operaciones CRUD con consultas preparadas
 */

require_once __DIR__ . '/../config/database.php';

class Cliente {
    private $conn;
    private $table = 'clientes';

    public $id;
    public $dni;
    public $nombre;
    public $apellido;
    public $genero;
    public $telefono;
    public $email;
    public $direccion;
    public $estado;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    /**
     * Obtiene todos los clientes
     * @return array
     */
    public function getAll() {
        $query = "SELECT 
                    c.*,
                    COALESCE(c.genero, 'masculino') as genero,
                    COUNT(p.id) as total_prestamos,
                    COALESCE(SUM(CASE WHEN p.estado = 'vigente' THEN 1 ELSE 0 END), 0) as prestamos_vigentes
                  FROM {$this->table} c
                  LEFT JOIN prestamos p ON c.id = p.cliente_id
                  GROUP BY c.id
                  ORDER BY c.fecha_registro DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Obtiene un cliente por ID
     * @param int $id
     * @return array|null
     */
    public function getById($id) {
        $query = "SELECT * FROM {$this->table} WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return $stmt->fetch();
        }
        return null;
    }

    /**
     * Obtiene un cliente por DNI
     * @param string $dni
     * @return array|null
     */
    public function getByDni($dni) {
        $query = "SELECT * FROM {$this->table} WHERE dni = :dni";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':dni', $dni);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return $stmt->fetch();
        }
        return null;
    }

    /**
     * Crea un nuevo cliente
     * @return bool
     */
    public function create() {
        try {
            $query = "INSERT INTO {$this->table} 
                      (dni, nombre, apellido, genero, telefono, email, direccion, estado)
                      VALUES (:dni, :nombre, :apellido, :genero, :telefono, :email, :direccion, :estado)";

            $stmt = $this->conn->prepare($query);

            // Limpiar y validar datos
            $this->dni = htmlspecialchars(strip_tags($this->dni));
            $this->nombre = htmlspecialchars(strip_tags($this->nombre));
            $this->apellido = htmlspecialchars(strip_tags($this->apellido));
            $this->genero = htmlspecialchars(strip_tags($this->genero ?? 'masculino'));
            $this->telefono = htmlspecialchars(strip_tags($this->telefono));
            $this->email = htmlspecialchars(strip_tags($this->email));
            $this->direccion = htmlspecialchars(strip_tags($this->direccion));
            $this->estado = htmlspecialchars(strip_tags($this->estado));

            // Bind de parámetros
            $stmt->bindParam(':dni', $this->dni);
            $stmt->bindParam(':nombre', $this->nombre);
            $stmt->bindParam(':apellido', $this->apellido);
            $stmt->bindParam(':genero', $this->genero);
            $stmt->bindParam(':telefono', $this->telefono);
            $stmt->bindParam(':email', $this->email);
            $stmt->bindParam(':direccion', $this->direccion);
            $stmt->bindParam(':estado', $this->estado);

            if ($stmt->execute()) {
                $this->id = $this->conn->lastInsertId();
                return true;
            }
            return false;
        } catch (PDOException $e) {
            error_log("Error al crear cliente: " . $e->getMessage());
            throw $e; // Re-lanzar para que la API pueda capturarlo
        }
    }

    /**
     * Actualiza un cliente existente
     * @return bool
     */
    public function update() {
        $query = "UPDATE {$this->table} 
                  SET dni = :dni,
                      nombre = :nombre,
                      apellido = :apellido,
                      genero = :genero,
                      telefono = :telefono,
                      email = :email,
                      direccion = :direccion,
                      estado = :estado
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        // Limpiar y validar datos
        $this->id = intval($this->id);
        $this->dni = htmlspecialchars(strip_tags($this->dni));
        $this->nombre = htmlspecialchars(strip_tags($this->nombre));
        $this->apellido = htmlspecialchars(strip_tags($this->apellido));
        $this->genero = htmlspecialchars(strip_tags($this->genero));
        $this->telefono = htmlspecialchars(strip_tags($this->telefono));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->direccion = htmlspecialchars(strip_tags($this->direccion));
        $this->estado = htmlspecialchars(strip_tags($this->estado));

        // Bind de parámetros
        $stmt->bindParam(':id', $this->id, PDO::PARAM_INT);
        $stmt->bindParam(':dni', $this->dni);
        $stmt->bindParam(':nombre', $this->nombre);
        $stmt->bindParam(':apellido', $this->apellido);
        $stmt->bindParam(':genero', $this->genero);
        $stmt->bindParam(':telefono', $this->telefono);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':direccion', $this->direccion);
        $stmt->bindParam(':estado', $this->estado);

        return $stmt->execute();
    }

    /**
     * Elimina un cliente
     * @param int $id
     * @return bool
     */
    public function delete($id) {
        // Verificar si tiene préstamos
        $checkQuery = "SELECT COUNT(*) as total FROM prestamos WHERE cliente_id = :id";
        $checkStmt = $this->conn->prepare($checkQuery);
        $checkStmt->bindParam(':id', $id, PDO::PARAM_INT);
        $checkStmt->execute();
        $result = $checkStmt->fetch();

        if ($result['total'] > 0) {
            return false; // No se puede eliminar si tiene préstamos
        }

        $query = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}


<?php
/**
 * Modelo para la gestión de préstamos
 * Implementa operaciones CRUD con consultas preparadas
 */

require_once __DIR__ . '/../config/database.php';

class Prestamo {
    private $conn;
    private $table = 'prestamos';

    public $id;
    public $cliente_id;
    public $monto;
    public $tasa_interes;
    public $plazo_meses;
    public $fecha_prestamo;
    public $fecha_vencimiento;
    public $estado;
    public $descripcion;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    /**
     * Obtiene todos los préstamos con información del cliente
     * @return array
     */
    public function getAll() {
        $query = "SELECT 
                    p.id,
                    p.cliente_id,
                    c.nombre as cliente_nombre,
                    c.apellido as cliente_apellido,
                    c.dni as cliente_dni,
                    p.monto,
                    p.tasa_interes,
                    p.plazo_meses,
                    p.fecha_prestamo,
                    p.fecha_vencimiento,
                    p.estado,
                    p.descripcion,
                    p.fecha_registro,
                    COALESCE(SUM(pa.monto_pago), 0) as monto_pagado,
                    (p.monto - COALESCE(SUM(pa.monto_pago), 0)) as saldo_pendiente
                  FROM {$this->table} p
                  INNER JOIN clientes c ON p.cliente_id = c.id
                  LEFT JOIN pagos pa ON p.id = pa.prestamo_id
                  GROUP BY p.id
                  ORDER BY p.fecha_registro DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Obtiene un préstamo por ID
     * @param int $id
     * @return array|null
     */
    public function getById($id) {
        $query = "SELECT 
                    p.*,
                    c.nombre as cliente_nombre,
                    c.apellido as cliente_apellido,
                    c.dni as cliente_dni,
                    COALESCE(SUM(pa.monto_pago), 0) as monto_pagado
                  FROM {$this->table} p
                  INNER JOIN clientes c ON p.cliente_id = c.id
                  LEFT JOIN pagos pa ON p.id = pa.prestamo_id
                  WHERE p.id = :id
                  GROUP BY p.id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return $stmt->fetch();
        }
        return null;
    }

    /**
     * Crea un nuevo préstamo
     * @return bool
     */
    public function create() {
        $query = "INSERT INTO {$this->table} 
                  (cliente_id, monto, tasa_interes, plazo_meses, fecha_prestamo, fecha_vencimiento, estado, descripcion)
                  VALUES (:cliente_id, :monto, :tasa_interes, :plazo_meses, :fecha_prestamo, :fecha_vencimiento, :estado, :descripcion)";

        $stmt = $this->conn->prepare($query);

        // Limpiar y validar datos
        $this->cliente_id = htmlspecialchars(strip_tags($this->cliente_id));
        $this->monto = floatval($this->monto);
        $this->tasa_interes = floatval($this->tasa_interes);
        $this->plazo_meses = intval($this->plazo_meses);
        $this->fecha_prestamo = htmlspecialchars(strip_tags($this->fecha_prestamo));
        $this->fecha_vencimiento = htmlspecialchars(strip_tags($this->fecha_vencimiento));
        $this->estado = htmlspecialchars(strip_tags($this->estado));
        $this->descripcion = htmlspecialchars(strip_tags($this->descripcion));

        // Bind de parámetros
        $stmt->bindParam(':cliente_id', $this->cliente_id, PDO::PARAM_INT);
        $stmt->bindParam(':monto', $this->monto);
        $stmt->bindParam(':tasa_interes', $this->tasa_interes);
        $stmt->bindParam(':plazo_meses', $this->plazo_meses, PDO::PARAM_INT);
        $stmt->bindParam(':fecha_prestamo', $this->fecha_prestamo);
        $stmt->bindParam(':fecha_vencimiento', $this->fecha_vencimiento);
        $stmt->bindParam(':estado', $this->estado);
        $stmt->bindParam(':descripcion', $this->descripcion);

        if ($stmt->execute()) {
            $this->id = $this->conn->lastInsertId();
            return true;
        }
        return false;
    }

    /**
     * Actualiza un préstamo existente
     * @return bool
     */
    public function update() {
        $query = "UPDATE {$this->table} 
                  SET cliente_id = :cliente_id,
                      monto = :monto,
                      tasa_interes = :tasa_interes,
                      plazo_meses = :plazo_meses,
                      fecha_prestamo = :fecha_prestamo,
                      fecha_vencimiento = :fecha_vencimiento,
                      estado = :estado,
                      descripcion = :descripcion
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        // Limpiar y validar datos
        $this->id = intval($this->id);
        $this->cliente_id = htmlspecialchars(strip_tags($this->cliente_id));
        $this->monto = floatval($this->monto);
        $this->tasa_interes = floatval($this->tasa_interes);
        $this->plazo_meses = intval($this->plazo_meses);
        $this->fecha_prestamo = htmlspecialchars(strip_tags($this->fecha_prestamo));
        $this->fecha_vencimiento = htmlspecialchars(strip_tags($this->fecha_vencimiento));
        $this->estado = htmlspecialchars(strip_tags($this->estado));
        $this->descripcion = htmlspecialchars(strip_tags($this->descripcion));

        // Bind de parámetros
        $stmt->bindParam(':id', $this->id, PDO::PARAM_INT);
        $stmt->bindParam(':cliente_id', $this->cliente_id, PDO::PARAM_INT);
        $stmt->bindParam(':monto', $this->monto);
        $stmt->bindParam(':tasa_interes', $this->tasa_interes);
        $stmt->bindParam(':plazo_meses', $this->plazo_meses, PDO::PARAM_INT);
        $stmt->bindParam(':fecha_prestamo', $this->fecha_prestamo);
        $stmt->bindParam(':fecha_vencimiento', $this->fecha_vencimiento);
        $stmt->bindParam(':estado', $this->estado);
        $stmt->bindParam(':descripcion', $this->descripcion);

        return $stmt->execute();
    }

    /**
     * Elimina un préstamo
     * @param int $id
     * @return bool
     */
    public function delete($id) {
        $query = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    /**
     * Obtiene todos los clientes para el select
     * @return array
     */
    public function getClientes() {
        $query = "SELECT id, dni, nombre, apellido, genero FROM clientes WHERE estado = 'activo' ORDER BY nombre, apellido";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}


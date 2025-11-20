<?php
/**
 * Modelo para la gestión de pagos
 * Implementa operaciones CRUD con consultas preparadas
 */

require_once __DIR__ . '/../config/database.php';

class Pago {
    private $conn;
    private $table = 'pagos';

    public $id;
    public $prestamo_id;
    public $monto_pago;
    public $fecha_pago;
    public $tipo_pago;
    public $numero_cuota;
    public $observaciones;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    /**
     * Obtiene todos los pagos con información del préstamo y cliente
     * @return array
     */
    public function getAll() {
        $query = "SELECT 
                    pa.*,
                    p.monto as monto_prestamo,
                    p.estado as estado_prestamo,
                    c.nombre as cliente_nombre,
                    c.apellido as cliente_apellido,
                    c.dni as cliente_dni
                  FROM {$this->table} pa
                  INNER JOIN prestamos p ON pa.prestamo_id = p.id
                  INNER JOIN clientes c ON p.cliente_id = c.id
                  ORDER BY pa.fecha_pago DESC, pa.fecha_registro DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Obtiene los pagos de un préstamo específico
     * @param int $prestamo_id
     * @return array
     */
    public function getByPrestamo($prestamo_id) {
        $query = "SELECT 
                    pa.*,
                    p.monto as monto_prestamo
                  FROM {$this->table} pa
                  INNER JOIN prestamos p ON pa.prestamo_id = p.id
                  WHERE pa.prestamo_id = :prestamo_id
                  ORDER BY pa.fecha_pago DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':prestamo_id', $prestamo_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Obtiene un pago por ID
     * @param int $id
     * @return array|null
     */
    public function getById($id) {
        $query = "SELECT 
                    pa.*,
                    p.monto as monto_prestamo,
                    p.cliente_id,
                    c.nombre as cliente_nombre,
                    c.apellido as cliente_apellido
                  FROM {$this->table} pa
                  INNER JOIN prestamos p ON pa.prestamo_id = p.id
                  INNER JOIN clientes c ON p.cliente_id = c.id
                  WHERE pa.id = :id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return $stmt->fetch();
        }
        return null;
    }

    /**
     * Crea un nuevo pago
     * @return bool
     */
    public function create() {
        $query = "INSERT INTO {$this->table} 
                  (prestamo_id, monto_pago, fecha_pago, tipo_pago, numero_cuota, observaciones)
                  VALUES (:prestamo_id, :monto_pago, :fecha_pago, :tipo_pago, :numero_cuota, :observaciones)";

        $stmt = $this->conn->prepare($query);

        // Limpiar y validar datos
        $this->prestamo_id = intval($this->prestamo_id);
        $this->monto_pago = floatval($this->monto_pago);
        $this->fecha_pago = htmlspecialchars(strip_tags($this->fecha_pago));
        $this->tipo_pago = htmlspecialchars(strip_tags($this->tipo_pago));
        $this->numero_cuota = !empty($this->numero_cuota) ? intval($this->numero_cuota) : null;
        $this->observaciones = htmlspecialchars(strip_tags($this->observaciones));

        // Bind de parámetros
        $stmt->bindParam(':prestamo_id', $this->prestamo_id, PDO::PARAM_INT);
        $stmt->bindParam(':monto_pago', $this->monto_pago);
        $stmt->bindParam(':fecha_pago', $this->fecha_pago);
        $stmt->bindParam(':tipo_pago', $this->tipo_pago);
        $stmt->bindParam(':numero_cuota', $this->numero_cuota, PDO::PARAM_INT);
        $stmt->bindParam(':observaciones', $this->observaciones);

        if ($stmt->execute()) {
            $this->id = $this->conn->lastInsertId();
            return true;
        }
        return false;
    }

    /**
     * Actualiza un pago existente
     * @return bool
     */
    public function update() {
        $query = "UPDATE {$this->table} 
                  SET prestamo_id = :prestamo_id,
                      monto_pago = :monto_pago,
                      fecha_pago = :fecha_pago,
                      tipo_pago = :tipo_pago,
                      numero_cuota = :numero_cuota,
                      observaciones = :observaciones
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        // Limpiar y validar datos
        $this->id = intval($this->id);
        $this->prestamo_id = intval($this->prestamo_id);
        $this->monto_pago = floatval($this->monto_pago);
        $this->fecha_pago = htmlspecialchars(strip_tags($this->fecha_pago));
        $this->tipo_pago = htmlspecialchars(strip_tags($this->tipo_pago));
        $this->numero_cuota = !empty($this->numero_cuota) ? intval($this->numero_cuota) : null;
        $this->observaciones = htmlspecialchars(strip_tags($this->observaciones));

        // Bind de parámetros
        $stmt->bindParam(':id', $this->id, PDO::PARAM_INT);
        $stmt->bindParam(':prestamo_id', $this->prestamo_id, PDO::PARAM_INT);
        $stmt->bindParam(':monto_pago', $this->monto_pago);
        $stmt->bindParam(':fecha_pago', $this->fecha_pago);
        $stmt->bindParam(':tipo_pago', $this->tipo_pago);
        $stmt->bindParam(':numero_cuota', $this->numero_cuota, PDO::PARAM_INT);
        $stmt->bindParam(':observaciones', $this->observaciones);

        return $stmt->execute();
    }

    /**
     * Elimina un pago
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
     * Obtiene todos los préstamos para el select
     * @return array
     */
    public function getPrestamos() {
        $query = "SELECT 
                    p.id,
                    p.monto,
                    p.estado,
                    c.nombre,
                    c.apellido,
                    c.dni,
                    COALESCE(SUM(pa.monto_pago), 0) as monto_pagado,
                    (p.monto - COALESCE(SUM(pa.monto_pago), 0)) as saldo_pendiente
                  FROM prestamos p
                  INNER JOIN clientes c ON p.cliente_id = c.id
                  LEFT JOIN pagos pa ON p.id = pa.prestamo_id
                  WHERE p.estado IN ('vigente', 'pendiente')
                  GROUP BY p.id
                  ORDER BY p.fecha_registro DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}


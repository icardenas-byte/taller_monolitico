<?php

require_once 'config/database.php';

class Reserva {
    private $conn;
    private $table = 'reservas';

    public $id;
    public $cliente_id;
    public $vehiculo_id;
    public $fecha_inicio;
    public $fecha_fin;
    public $estado;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // Obtener todas las reservas con datos de cliente y vehículo
    public function getAll() {
        $query = "SELECT r.*, c.nombre as cliente_nombre, 
                  CONCAT(v.marca, ' ', v.modelo) as vehiculo_nombre
                  FROM " . $this->table . " r
                  JOIN clientes c ON r.cliente_id = c.id
                  JOIN vehiculos v ON r.vehiculo_id = v.id
                  ORDER BY r.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtener reserva por ID
    public function getById($id) {
        $query = "SELECT r.*, c.nombre as cliente_nombre, 
                  CONCAT(v.marca, ' ', v.modelo) as vehiculo_nombre
                  FROM " . $this->table . " r
                  JOIN clientes c ON r.cliente_id = c.id
                  JOIN vehiculos v ON r.vehiculo_id = v.id
                  WHERE r.id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Crear reserva
    public function create($data) {
        $query = "INSERT INTO " . $this->table . " (cliente_id, vehiculo_id, fecha_inicio, fecha_fin, estado) 
                  VALUES (:cliente_id, :vehiculo_id, :fecha_inicio, :fecha_fin, :estado)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':cliente_id', $data['cliente_id']);
        $stmt->bindParam(':vehiculo_id', $data['vehiculo_id']);
        $stmt->bindParam(':fecha_inicio', $data['fecha_inicio']);
        $stmt->bindParam(':fecha_fin', $data['fecha_fin']);
        $stmt->bindParam(':estado', $data['estado']);

        if ($stmt->execute()) {
            // Cambiar estado del vehículo a alquilado
            $query2 = "UPDATE vehiculos SET estado = 'alquilado' WHERE id = :vehiculo_id";
            $stmt2 = $this->conn->prepare($query2);
            $stmt2->bindParam(':vehiculo_id', $data['vehiculo_id']);
            $stmt2->execute();
            return true;
        }
        return false;
    }

    // Actualizar estado de reserva
    public function updateEstado($id, $estado) {
        $query = "UPDATE " . $this->table . " SET estado = :estado WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':estado', $estado);
        $stmt->bindParam(':id', $id);

        if ($stmt->execute()) {
            // Si se completa o cancela, liberar el vehículo
            if ($estado == 'completada' || $estado == 'cancelada') {
                $reserva = $this->getById($id);
                $query2 = "UPDATE vehiculos SET estado = 'disponible' WHERE id = :vehiculo_id";
                $stmt2 = $this->conn->prepare($query2);
                $stmt2->bindParam(':vehiculo_id', $reserva['vehiculo_id']);
                $stmt2->execute();
            }
            return true;
        }
        return false;
    }

    // Eliminar reserva
    public function delete($id) {
        $reserva = $this->getById($id);
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        if ($stmt->execute()) {
            // Liberar vehículo
            $query2 = "UPDATE vehiculos SET estado = 'disponible' WHERE id = :vehiculo_id";
            $stmt2 = $this->conn->prepare($query2);
            $stmt2->bindParam(':vehiculo_id', $reserva['vehiculo_id']);
            $stmt2->execute();
            return true;
        }
        return false;
    }

    // Obtener reservas por cliente
    public function getByClienteId($cliente_id) {
        $query = "SELECT r.*, CONCAT(v.marca, ' ', v.modelo) as vehiculo_nombre
                  FROM " . $this->table . " r
                  JOIN vehiculos v ON r.vehiculo_id = v.id
                  WHERE r.cliente_id = :cliente_id
                  ORDER BY r.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':cliente_id', $cliente_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
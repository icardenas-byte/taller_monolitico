<?php

require_once 'config/database.php';

class Vehiculo {
    private $conn;
    private $table = 'vehiculos';

    public $id;
    public $marca;
    public $modelo;
    public $anio;
    public $categoria;
    public $estado;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // Obtener todos los vehículos
    public function getAll() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtener vehículo por ID
    public function getById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Obtener vehículos disponibles
    public function getDisponibles() {
        $query = "SELECT * FROM " . $this->table . " WHERE estado = 'disponible'";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Crear vehículo
    public function create($data) {
        $query = "INSERT INTO " . $this->table . " (marca, modelo, anio, categoria, estado) 
                  VALUES (:marca, :modelo, :anio, :categoria, :estado)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':marca', $data['marca']);
        $stmt->bindParam(':modelo', $data['modelo']);
        $stmt->bindParam(':anio', $data['anio']);
        $stmt->bindParam(':categoria', $data['categoria']);
        $stmt->bindParam(':estado', $data['estado']);
        return $stmt->execute();
    }

    // Actualizar vehículo
    public function update($id, $data) {
        $query = "UPDATE " . $this->table . " SET marca=:marca, modelo=:modelo, anio=:anio, 
                  categoria=:categoria, estado=:estado WHERE id=:id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':marca', $data['marca']);
        $stmt->bindParam(':modelo', $data['modelo']);
        $stmt->bindParam(':anio', $data['anio']);
        $stmt->bindParam(':categoria', $data['categoria']);
        $stmt->bindParam(':estado', $data['estado']);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    // Eliminar vehículo
    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
<?php

require_once 'config/database.php';

class Cliente {
    private $conn;
    private $table = 'clientes';

    public $id;
    public $nombre;
    public $telefono;
    public $correo;
    public $numero_licencia;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // Obtener todos los clientes
    public function getAll() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtener cliente por ID
    public function getById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Crear cliente
    public function create($data) {
        $query = "INSERT INTO " . $this->table . " (nombre, telefono, correo, numero_licencia) 
                  VALUES (:nombre, :telefono, :correo, :numero_licencia)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':nombre', $data['nombre']);
        $stmt->bindParam(':telefono', $data['telefono']);
        $stmt->bindParam(':correo', $data['correo']);
        $stmt->bindParam(':numero_licencia', $data['numero_licencia']);
        return $stmt->execute();
    }

    // Actualizar cliente
    public function update($id, $data) {
        $query = "UPDATE " . $this->table . " SET nombre=:nombre, telefono=:telefono, 
                  correo=:correo, numero_licencia=:numero_licencia WHERE id=:id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':nombre', $data['nombre']);
        $stmt->bindParam(':telefono', $data['telefono']);
        $stmt->bindParam(':correo', $data['correo']);
        $stmt->bindParam(':numero_licencia', $data['numero_licencia']);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    // Eliminar cliente
    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
<?php
require_once '../Config/db.php';

class Proyecto {
    private $conn;
    private $table = 'proyectos';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function listar() {
        $query = "SELECT p.*, c.razon_social FROM " . $this->table . " p 
                  JOIN clientes c ON p.cliente_id = c.id ORDER BY p.id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function crear($cliente_id, $nombre, $desc, $fecha) {
        $query = "INSERT INTO " . $this->table . " (cliente_id, nombre_proyecto, descripcion, fecha_inicio) VALUES (:cid, :nom, :desc, :fecha)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':cid', $cliente_id);
        $stmt->bindParam(':nom', $nombre);
        $stmt->bindParam(':desc', $desc);
        $stmt->bindParam(':fecha', $fecha);
        return $stmt->execute();
    }

    public function obtenerPorId($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function actualizar($id, $nombre, $desc, $fecha) {
        $query = "UPDATE " . $this->table . " SET nombre_proyecto = :nom, descripcion = :desc, fecha_inicio = :fecha WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':nom', $nombre);
        $stmt->bindParam(':desc', $desc);
        $stmt->bindParam(':fecha', $fecha);
        return $stmt->execute();
        
    }
    public function eliminar($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
?>
<?php
class MarcaModel {
    private $conn;

    public function __construct() {
        $this->conn = new mysqli("localhost", "root", "", "db_acme");
        if ($this->conn->connect_error) {
            die("Error de conexión: " . $this->conn->connect_error);
        }
    }

    public function getAll() {
        $sql = "SELECT * FROM tbl_marca";
        $result = $this->conn->query($sql);
        return $result;
    }

    public function create($nombre_marca) {
        $sql = "INSERT INTO tbl_marca (nombre_marca)
                VALUES (?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $nombre_marca);
        return $stmt->execute();
    }

    public function getById($id_marca) {
        $sql = "SELECT * FROM tbl_marca WHERE id_marca = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id_marca);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function update($id_marca, $nombre_marca) {
        $sql = "UPDATE tbl_marca 
                SET nombre_marca=? 
                WHERE id_marca=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $nombre_marca, $id_marca);
        return $stmt->execute();
    }

    public function delete($id_marca) {
        $sql = "DELETE FROM tbl_marca WHERE id_marca = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id_marca);
        return $stmt->execute();
    }
}
?>
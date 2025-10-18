<?php
class ConductorModel {
    private $conn;

    public function __construct() {
        $this->conn = new mysqli("localhost", "root", "", "db_acme");
        if ($this->conn->connect_error) {
            die("Error de conexión: " . $this->conn->connect_error);
        }
    }

     public function getAll() {
        $sql = "SELECT * FROM tbl_conductor";
        $result = $this->conn->query($sql);
        return $result;
    }

    public function create($numero_cedula, $primer_nombre, $segundo_nombre, $apellidos, $direccion, $telefono, $ciudad) {
        $sql = "INSERT INTO tbl_conductor (numero_cedula, primer_nombre, segundo_nombre, apellidos, direccion, telefono, ciudad)
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("issssss", $numero_cedula, $primer_nombre, $segundo_nombre, $apellidos, $direccion, $telefono, $ciudad);
        return $stmt->execute();
    }

    public function getById($id_conductor) {
        $sql = "SELECT * FROM tbl_conductor WHERE id_conductor = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id_conductor);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function update($id_conductor, $numero_cedula, $primer_nombre, $segundo_nombre, $apellidos, $direccion, $telefono, $ciudad) {
        $sql = "UPDATE tbl_conductor 
                SET numero_cedula=?, primer_nombre=?, segundo_nombre=?, apellidos=?, direccion=?, telefono=?, ciudad=? 
                WHERE id_conductor=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("issssssi", $numero_cedula, $primer_nombre, $segundo_nombre, $apellidos, $direccion, $telefono, $ciudad, $id_conductor);
        return $stmt->execute();
    }

    public function delete($id_conductor) {
        $sql = "DELETE FROM tbl_conductor WHERE id_conductor = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id_conductor);
        return $stmt->execute();
    }
}
?>
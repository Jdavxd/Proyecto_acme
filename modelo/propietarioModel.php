<?php
class PropietarioModel {
    private $conn;

    public function __construct() {
        $this->conn = new mysqli("localhost", "root", "", "db_acme");
        if ($this->conn->connect_error) {
            die("Error de conexión: " . $this->conn->connect_error);
        }
    }

    public function getAll() {
        $sql = "SELECT * FROM tbl_propietario";
        $result = $this->conn->query($sql);
        return $result;
    }

    public function create($numero_cedula, $primer_nombre, $segundo_nombre, $apellidos, $direccion, $telefono, $ciudad) {
        $sql = "INSERT INTO tbl_propietario (numero_cedula, primer_nombre, segundo_nombre, apellidos, direccion, telefono, ciudad)
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("issssss", $numero_cedula, $primer_nombre, $segundo_nombre, $apellidos, $direccion, $telefono, $ciudad);
        return $stmt->execute();
    }

    public function getById($id_propietario) {
        $sql = "SELECT * FROM tbl_propietario WHERE id_propietario = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id_propietario);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function update($id_propietario, $numero_cedula, $primer_nombre, $segundo_nombre, $apellidos, $direccion, $telefono, $ciudad) {
        $sql = "UPDATE tbl_propietario 
                SET numero_cedula=?, primer_nombre=?, segundo_nombre=?, apellidos=?, direccion=?, telefono=?, ciudad=? 
                WHERE id_propietario=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("issssssi", $numero_cedula, $primer_nombre, $segundo_nombre, $apellidos, $direccion, $telefono, $ciudad, $id_propietario);
        return $stmt->execute();
    }

    public function delete($id_propietario) {
        $sql = "DELETE FROM tbl_propietario WHERE id_propietario = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id_propietario);
        return $stmt->execute();
    }
}
?>
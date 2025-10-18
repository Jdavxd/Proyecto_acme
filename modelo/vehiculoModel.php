<?php
class VehiculoModel {
    private $conn;

    public function __construct() {
        $this->conn = new mysqli("localhost", "root", "", "db_acme");
        if ($this->conn->connect_error) {
            die("Error de conexión: " . $this->conn->connect_error);
        }
    }
     public function getAll() {
        $sql = "SELECT v.id_vehiculo, v.placa, v.color, v.nombre_tipo, m.id_marca, m.nombre_marca, p.id_propietario, p.primer_nombre as nombre_propietario, c.id_conductor, c.primer_nombre as nombre_conductor
        FROM tbl_vehiculo AS v 
        JOIN tbl_propietario AS p
        ON v.id_propietario = p.id_propietario
        JOIN tbl_marca AS m 
        ON v.id_marca = m.id_marca
        JOIN tbl_conductor AS c 
        ON v.id_conductor = c.id_conductor";
        $result = $this->conn->query($sql);
        return $result;
    }

    public function create($placa, $color, $nombre_tipo, $id_marca, $id_propietario, $id_conductor) {
        $sql = "INSERT INTO tbl_vehiculo (placa, color, nombre_tipo, id_marca, id_propietario, id_conductor)
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssiii", $placa, $color, $nombre_tipo, $id_marca, $id_propietario, $id_conductor);
        return $stmt->execute();
    }

    public function getById($id_vehiculo) {
        $sql = "SELECT * FROM tbl_vehiculo WHERE id_vehiculo = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id_vehiculo);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function update($id_vehiculo, $placa, $color, $nombre_tipo, $id_marca, $id_propietario, $id_conductor) {
        $sql = "UPDATE tbl_vehiculo 
                SET placa=?, color=?, nombre_tipo=?, id_marca=?, id_propietario=?, id_conductor=? 
                WHERE id_vehiculo=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssiiii", $placa, $color, $nombre_tipo, $id_marca, $id_propietario, $id_conductor, $id_vehiculo);
        return $stmt->execute();
    }

    public function delete($id_vehiculo) {
        $sql = "DELETE FROM tbl_vehiculo WHERE id_vehiculo = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id_vehiculo);
        return $stmt->execute();
    }
}
?>
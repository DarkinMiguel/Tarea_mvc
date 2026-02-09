<?php
require_once __DIR__ . "/../config/conexion.php";

class Producto
{
    private $conexion;

    public function __construct()
    {
        global $conexion;
        $this->conexion = $conexion;
    }

    public function all()
    {
        $sql = "SELECT * FROM productos ORDER BY id DESC";
        $res = $this->conexion->query($sql);
        return $res->fetch_all(MYSQLI_ASSOC);
    }

    public function find($id)
    {
        $stmt = $this->conexion->prepare(
            "SELECT * FROM productos WHERE id = ?"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function create($data)
    {
        $stmt = $this->conexion->prepare(
            "INSERT INTO productos (nombre, descripcion, precio, stock, imagen)
             VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->bind_param(
            "ssdis",
            $data["nombre"],
            $data["descripcion"],
            $data["precio"],
            $data["stock"],
            $data["imagen"]
        );
        return $stmt->execute();
    }

    public function update($id, $data)
    {
        $stmt = $this->conexion->prepare(
            "UPDATE productos
             SET nombre=?, descripcion=?, precio=?, stock=?, imagen=?
             WHERE id=?"
        );
        $stmt->bind_param(
            "ssdisi",
            $data["nombre"],
            $data["descripcion"],
            $data["precio"],
            $data["stock"],
            $data["imagen"],
            $id
        );
        return $stmt->execute();
    }

    public function delete($id)
    {
        $stmt = $this->conexion->prepare(
            "DELETE FROM productos WHERE id=?"
        );
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}

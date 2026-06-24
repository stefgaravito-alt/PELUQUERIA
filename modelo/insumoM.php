<?php
require_once("../controlador/conexion.php");

class insumosModel {
    private $db;

    public function __construct() {
        $this->db = new PDO("mysql:host=localhost;dbname=peluqueria", "root", "");
        $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    public function crearInsumo($datos) {
        try {
            $sql = "INSERT INTO insumo (nombreInsumo, descripcionInsumo, categoriaInsumo, stockActual, fechaVencimiento, horaActualizacion)
                    VALUES (:nombreInsumo, :descripcionInsumo, :categoriaInsumo, :stockActual, :fechaVencimiento, :horaActualizacion)";

            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':nombreInsumo', $datos['nombreInsumo']);
            $stmt->bindParam(':descripcionInsumo', $datos['descripcionInsumo']);
            $stmt->bindParam(':categoriaInsumo', $datos['categoriaInsumo']);
            $stmt->bindParam(':stockActual', $datos['stockActual'], PDO::PARAM_INT);
            $stmt->bindParam(':fechaVencimiento', $datos['fechaVencimiento']);
            $stmt->bindParam(':horaActualizacion', $datos['horaActualizacion']);

            return $stmt->execute();
        } catch (PDOException $e) {
            echo "Error al insertar el insumo: " . $e->getMessage();
            return false;
        }
    }

    public function consultarInsumo($id) {
        try {
            $sql = "SELECT idInsumo, nombreInsumo, descripcionInsumo, categoriaInsumo, stockActual, fechaVencimiento, horaActualizacion
                    FROM insumo
                    WHERE idInsumo = :idInsumo";

            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':idInsumo', $id, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Error al consultar el insumo: " . $e->getMessage();
            return false;
        }
    }

    public function actualizarInsumo($id, $datos) {
        try {
            $sql = "UPDATE insumo
                    SET nombreInsumo = :nombreInsumo,
                        descripcionInsumo = :descripcionInsumo,
                        categoriaInsumo = :categoriaInsumo,
                        stockActual = :stockActual,
                        fechaVencimiento = :fechaVencimiento,
                        horaActualizacion = :horaActualizacion
                    WHERE idInsumo = :idInsumo";

            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':nombreInsumo', $datos['nombreInsumo']);
            $stmt->bindParam(':descripcionInsumo', $datos['descripcionInsumo']);
            $stmt->bindParam(':categoriaInsumo', $datos['categoriaInsumo']);
            $stmt->bindParam(':stockActual', $datos['stockActual'], PDO::PARAM_INT);
            $stmt->bindParam(':fechaVencimiento', $datos['fechaVencimiento']);
            $stmt->bindParam(':horaActualizacion', $datos['horaActualizacion']);
            $stmt->bindParam(':idInsumo', $id, PDO::PARAM_INT);

            return $stmt->execute();
        } catch (PDOException $e) {
            echo "Error al actualizar el insumo: " . $e->getMessage();
            return false;
        }
    }

    public function eliminarInsumo($id) {
        try {
            $sql = "DELETE FROM insumo WHERE idInsumo = :idInsumo";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':idInsumo', $id, PDO::PARAM_INT);

            return $stmt->execute();
        } catch (PDOException $e) {
            echo "Error al eliminar el insumo: " . $e->getMessage();
            return false;
        }
    }
}
    
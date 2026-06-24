<?php
require_once("../controlador/conexion.php");

class citaModel {
    private $db;

    public function __construct() {
        $this->db = new PDO("mysql:host=localhost;dbname=peluqueria", "root", "");
        $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    public function crearCita($datos) {
        try {
            $sql = "INSERT INTO cita (
                    servicio,
                    fecha,
                    horaInicio,
                    horaFinal,
                    estado,
                    observacion,
                    totalServicio,
                    idUsuarioFK,
                    idServicioFK
                )
                VALUES (
                    :servicio,
                    :fecha,
                    :horaInicio,
                    :horaFinal,
                    :estado,
                    :observacion,
                    :totalServicio,
                    :idUsuarioFK,
                    :idServicioFK
                )";

        $stmt = $this->db->prepare($sql);

        $stmt->bindParam(':servicio', $datos['servicio']);
        $stmt->bindParam(':fecha', $datos['fecha']);
        $stmt->bindParam(':horaInicio', $datos['horaInicio']);
        $stmt->bindParam(':horaFinal', $datos['horaFinal']);
        $stmt->bindParam(':estado', $datos['estado']);
        $stmt->bindParam(':observacion', $datos['observacion']);
        $stmt->bindParam(':totalServicio', $datos['totalServicio']);
        $stmt->bindParam(':idUsuarioFK', $datos['idUsuarioFK']);
        $stmt->bindParam(':idServicioFK', $datos['idServicioFK']);

        return $stmt->execute();

            return $stmt->execute();
        } catch (PDOException $e) {
            echo "Error al insertar el insumo: " . $e->getMessage();
            return false;
        }
    }

    public function consultarCita($id) {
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

    public function actualizarCita($id, $datos) {
        try {
            $sql = "UPDATE cita
                    SET servicio = :servicio,
                        fecha = :fecha,
                        horaInicio = :horaInicio,
                        horaFinal = :horaFinal,
                        estado = :estado,
                        observacion = :observacion,
                        totalServicio = :totalServicio,
                        idUsuarioFK = :idUsuarioFK,
                        idServicioFK = :idServicioFK
                    WHERE idCita = :idCita";

            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':servicio', $datos['servicio']);
            $stmt->bindParam(':fecha', $datos['fecha']);
            $stmt->bindParam(':horaInicio', $datos['horaInicio']);
            $stmt->bindParam(':horaFinal', $datos['horaFinal']);
            $stmt->bindParam(':estado', $datos['estado']);
            $stmt->bindParam(':observacion', $datos['observacion']);
            $stmt->bindParam(':totalServicio', $datos['totalServicio']);
            $stmt->bindParam(':idUsuarioFK', $datos['idUsuarioFK']);
            $stmt->bindParam(':idServicioFK', $datos['idServicioFK']);
            $stmt->bindParam(':idCita', $id, PDO::PARAM_INT);

            return $stmt->execute();
        } catch (PDOException $e) {
            echo "Error al actualizar la cita: " . $e->getMessage();
            return false;
        }
    }

    public function eliminarCita($id) {
        try {
            $sql = "DELETE FROM cita WHERE idCita = :idCita";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':idCita', $id, PDO::PARAM_INT);

            return $stmt->execute();
        } catch (PDOException $e) {
            echo "Error al eliminar la cita: " . $e->getMessage();
            return false;
        }
    }
}
    
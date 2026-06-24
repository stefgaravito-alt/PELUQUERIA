<?php
require_once("../controlador/conexion.php");

class ServicioModel {
    private $db;

    public function __construct() {
        // Mantenemos tu conexión PDO configurada limpia
        $this->db = new PDO("mysql:host=localhost;dbname=peluqueria", "root", "");
        $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    // ==========================================
    // 1. CREAR SERVICIO (REGISTRAR)
    // ==========================================
    public function registrarServicio($datos) { // Cambiado a registrarServicio para que calce con tu controlador
        try {
            $sql = "INSERT INTO servicios (
                        nombreServicio,
                        descripcionServicio,
                        precioBase,
                        categoria,
                        estado,
                        idUsuarioFK
                    ) VALUES (
                        :nombreServicio,
                        :descripcionServicio,
                        :precioBase,
                        :categoria,
                        :estado,
                        :idUsuarioFK
                    )";

            $stmt = $this->db->prepare($sql);

            $stmt->bindParam(':nombreServicio', $datos['nombreServicio']);
            $stmt->bindParam(':descripcionServicio', $datos['descripcionServicio']);
            $stmt->bindParam(':precioBase', $datos['precioBase']);
            $stmt->bindParam(':categoria', $datos['categoria']);
            $stmt->bindParam(':estado', $datos['estado']);
            $stmt->bindParam(':idUsuarioFK', $datos['idUsuarioFK'], PDO::PARAM_INT); // ¡CORREGIDO: Faltaba este bindParam!
            
            return $stmt->execute();

        } catch (PDOException $e) {
            echo "Error al insertar el servicio: " . $e->getMessage();
            return false;
        }
    }

    // ==========================================
    // 2. CONSULTAR SERVICIO POR ID
    // ==========================================
    public function consultarServicio($id) {
        try {
            $sql = "SELECT
                        idServicios,
                        nombreServicio,
                        descripcionServicio,
                        precioBase,
                        categoria,
                        estado,
                        idUsuarioFK
                    FROM servicios
                    WHERE idServicios = :idServicios";

            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':idServicios', $id, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetch(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            echo "Error al consultar el servicio: " . $e->getMessage();
            return false;
        }
    }

    // ==========================================
    // 3. ACTUALIZAR SERVICIO (GUARDAR CAMBIOS)
    // ==========================================
    public function actualizarServicio($id, $datos) {
    try {
        $sql = "UPDATE servicios
                SET nombreServicio = :nombreServicio,
                    descripcionServicio = :descripcionServicio,
                    precioBase = :precioBase,
                    categoria = :categoria,
                    estado = :estado,
                    idUsuarioFK = :idUsuarioFK
                WHERE idServicios = :idServicios";

        $stmt = $this->db->prepare($sql);

        $stmt->bindParam(':nombreServicio', $datos['nombreServicio']);
        $stmt->bindParam(':descripcionServicio', $datos['descripcionServicio']);
        $stmt->bindParam(':precioBase', $datos['precioBase']);
        $stmt->bindParam(':categoria', $datos['categoria']);
        $stmt->bindParam(':estado', $datos['estado']);
        $stmt->bindParam(':idUsuarioFK', $datos['idUsuarioFK'], PDO::PARAM_INT);
        $stmt->bindParam(':idServicios', $id, PDO::PARAM_INT);

        return $stmt->execute();

    } catch (PDOException $e) {
        // Alerta temporal: Esto romperá la pantalla en blanco pero te dirá el error exacto de SQL
        echo "Error detallado en la base de datos: " . $e->getMessage();
        exit; 
    }
}

    // ==========================================
    // 4. ELIMINAR SERVICIO (INACTIVAR ESTADO)
    // ==========================================
    public function eliminarServicio($id) {
        try {
            // Ajustado para seguir la misma lógica de "Inactivar" en lugar de borrar el registro por completo
            $sql = "UPDATE servicios 
                    SET estado = 'Inactivo' 
                    WHERE idServicios = :idServicios";

            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':idServicios', $id, PDO::PARAM_INT);

            return $stmt->execute();

        } catch (PDOException $e) {
            echo "Error al inactivar el servicio: " . $e->getMessage();
            return false;
        }
    }
}
?>
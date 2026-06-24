<?php

require_once("../controlador/conexion.php");

class UsuarioModel
{
    private $conexion;

    public function __construct()
    {
        global $conexion;
        $this->conexion = $conexion;
    }

    // CONSULTAR UN USUARIO
    public function consultarUsuario($id)
    {
        try {

            $sql = "SELECT
                        idUsuario,
                        tipoDocumento,
                        numDocumento,
                        nombreCompleto,
                        telefono,
                        email,
                        direccion,
                        genero,
                        contraseña,
                        estadoUsu,
                        idRolFK
                    FROM usuario
                    WHERE idUsuario = ?";

            $consulta = $this->conexion->prepare($sql);
            $consulta->execute([$id]);

            return $consulta->fetch(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {

            echo "Error al consultar usuario: " . $e->getMessage();
            return false;

        }
    }

    // ACTUALIZAR USUARIO
    public function actualizarUsuario($id, $datos)
    {
        try {

            $sql = "UPDATE usuario SET
                        tipoDocumento = ?,
                        numDocumento = ?,
                        nombreCompleto = ?,
                        telefono = ?,
                        email = ?,
                        direccion = ?,
                        genero = ?,
                        contraseña = ?,
                        estadoUsu = ?,
                        idRolFK = ?
                    WHERE idUsuario = ?";

            $consulta = $this->conexion->prepare($sql);

            return $consulta->execute([
                $datos["tipoDocumento"],
                $datos["numDocumento"],
                $datos["nombreCompleto"],
                $datos["telefono"],
                $datos["email"],
                $datos["direccion"],
                $datos["genero"],
                $datos["contraseña"],
                $datos["estadoUsu"],
                $datos["idRolFK"],
                $id
            ]);

        } catch (PDOException $e) {

            echo "Error al actualizar usuario: " . $e->getMessage();
            return false;

        }
    }

    // ELIMINAR USUARIO
    public function eliminarUsuario($id)
    {
        try {
            // Hacemos un UPDATE para cambiar el estado a Inactivo
            $sql = "UPDATE usuario SET estadoUsu = 'Inactivo' WHERE idUsuario = ?";
            
            $consulta = $this->conexion->prepare($sql);
            return $consulta->execute([$id]);
        } catch (PDOException $e) {
            echo "Error al inactivar usuario: " . $e->getMessage();
            return false;
        }
    }
     public function registrarUsuario($datos)
    {
        try {
            $sql = "INSERT INTO usuario (tipoDocumento, numDocumento, nombreCompleto, telefono, email, direccion, genero, contraseña, estadoUsu, idRolFK) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            
            $consulta = $this->conexion->prepare($sql);
            
            return $consulta->execute([
                $datos["tipoDocumento"],
                $datos["numDocumento"],
                $datos["nombreCompleto"],
                $datos["telefono"],
                $datos["email"],
                $datos["direccion"],
                $datos["genero"],
                $datos["contraseña"],
                $datos["estadoUsu"],
                $datos["idRolFK"]
            ]);
        } catch (PDOException $e) {
            echo "Error al registrar usuario en el Modelo: " . $e->getMessage();
            return false;
        }
    }


}
?>
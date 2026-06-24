<?php

require_once("../modelo/usuario.php");
require_once("conexion.php");
session_start();

$usuarioModel = new UsuarioModel();


// ==========================================
// NUEVO: MODULO REGISTRAR NUEVO USUARIO
// ==========================================
if (isset($_POST["registrar_usuario"])) {

    $datos = [
        "tipoDocumento"  => trim($_POST["tipoDocumento"] ?? ""),
        "numDocumento"   => trim($_POST["numDocumento"] ?? ""),
        "nombreCompleto" => trim($_POST["nombreCompleto"] ?? ""),
        "telefono"       => trim($_POST["telefono"] ?? ""),
        "email"          => trim($_POST["email"] ?? ""),
        "direccion"      => trim($_POST["direccion"] ?? ""),
        "genero"         => trim($_POST["genero"] ?? ""),
        "contraseña"     => trim($_POST["contraseña"] ?? ""),
        "estadoUsu"      => trim($_POST["estadoUsu"] ?? ""),
        "idRolFK"        => (int)($_POST["idRolFK"] ?? 0)
    ];

    // Llamamos a la función del modelo
    if ($usuarioModel->registrarUsuario($datos)) {
        echo "<script>
        alert('Usuario registrado exitosamente');
        window.location='../visual/ListadoU.php';
        </script>";
    } else {
    }
    exit;
}


// MODULO ACTUALIZAR (REDIRECCIONAR A EDITAR)
if (isset($_POST["modificar_usuario"])) {

    $id = (int)($_POST["idUsuario"] ?? 0);

    $usuario = $usuarioModel->consultarUsuario($id);

    if ($usuario) {

        $_SESSION["usuario_consultado"] = $usuario;

        header("Location: ../visual/actualizarUsu.php?id=" . $id);

    } else {

        echo "<center>No se encontró ningún usuario con ese identificador.</center>";

    }

    exit;
}


// GUARDAR CAMBIOS
if (isset($_POST["guardar_usuario"])) {

    $id = (int)($_POST["idUsuario"] ?? 0);

    $datos = [

        "tipoDocumento"  => trim($_POST["tipoDocumento"] ?? ""),
        "numDocumento"   => trim($_POST["numDocumento"] ?? ""),
        "nombreCompleto" => trim($_POST["nombreCompleto"] ?? ""),
        "telefono"       => trim($_POST["telefono"] ?? ""),
        "email"          => trim($_POST["email"] ?? ""),
        "direccion"      => trim($_POST["direccion"] ?? ""),
        "genero"         => trim($_POST["genero"] ?? ""),
        "contraseña"     => trim($_POST["contraseña"] ?? ""),
        "estadoUsu" => "Activo",
        "idRolFK"        => (int)($_POST["idRolFK"] ?? 0)

    ];

    if ($usuarioModel->actualizarUsuario($id, $datos)) {

        echo "<script>
        alert('Se actualizó el usuario exitosamente');
        window.location='../visual/ListadoU.php';
        </script>";

    } else {

        echo "<script>
        alert('Error al actualizar el usuario');
        history.back();
        </script>";

    }

    exit;
}

// Modulo Eliminar Usuario en usuariocontroller.php
if (isset($_POST["eliminar_usuario"])) {
    $id = (int)($_POST["idUsuario"] ?? 0);

    // Llama a la función que ahora cambia el estado a 'Inactivo'
    if ($usuarioModel->eliminarUsuario($id)) {
        echo "<script>
        alert('Usuario inactivado correctamente');
        window.location='../visual/ListadoU.php';
        </script>";
    } else {
        echo "<script>
        alert('Error al intentar inactivar el usuario');
        history.back();
        </script>";
    }
    exit;
}

// registro de usuarios desde el formulario de registro.php
if (isset($_POST["registrar_usuarioF"])) {

    $datos = [
        "tipoDocumento"  => trim($_POST["tipoDocumento"] ?? ""),
        "numDocumento"   => trim($_POST["numDocumento"] ?? ""),
        "nombreCompleto" => trim($_POST["nombreCompleto"] ?? ""),
        "telefono"       => trim($_POST["telefono"] ?? ""),
        "email"          => trim($_POST["email"] ?? ""),
        "direccion"      => trim($_POST["direccion"] ?? ""),
        "genero"         => trim($_POST["genero"] ?? ""),
        "contraseña"     => trim($_POST["contraseña"] ?? ""),
        "estadoUsu" => "Activo",
        "idRolFK"        => (int)($_POST["idRolFK"] ?? 0)
    ];

    // Llamamos a la función del modelo
    if ($usuarioModel->registrarUsuario($datos)) {
        echo "<script>
        alert('Usuario registrado exitosamente');
        window.location='../visual/login.php';
        </script>";
    } else {
    }
    exit;
}

?>
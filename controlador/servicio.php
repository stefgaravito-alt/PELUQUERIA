<?php

require_once("../modelo/servicios.php");
require_once("conexion.php");
session_start();

$servicioModel = new ServicioModel();


// ==========================================
// MODULO REGISTRAR NUEVO SERVICIO
// ==========================================
if (isset($_POST["registrar_servicio"])) {

    $datos = [
        "nombreServicio"      => trim($_POST["nombreServicio"] ?? ""),
        "descripcionServicio" => trim($_POST["descripcionServicio"] ?? ""),
        "precioBase"          => trim($_POST["precioBase"] ?? ""),
        "categoria"           => trim($_POST["categoria"] ?? ""),
        "estado"              => trim($_POST["estado"] ?? ""),
        "idUsuarioFK"         => (int)($_POST["idUsuarioFK"] ?? 0)
    ];

    // Llamamos a la función del modelo
    if ($servicioModel->registrarServicio($datos)) {
        echo "<script>
        alert('Servicio registrado exitosamente');
        window.location='../visual/ListadoSer.php';
        </script>";
    } else {
        echo "<script>
        alert('Error al registrar el servicio');
        history.back();
        </script>";
    }
    exit;
}


// MODULO ACTUALIZAR (REDIRECCIONAR A EDITAR)
if (isset($_POST["modificar_servicio"])) {

    $id = (int)($_POST["idServicios"] ?? 0);

    $servicio = $servicioModel->consultarServicio($id);

    if ($servicio) {

        $_SESSION["servicio_consultado"] = $servicio;

        header("Location: ../visual/actualizarSer.php?id=" . $id);

    } else {

        echo "<center>No se encontró ningún servicio con ese identificador.</center>";

    }

    exit;
}


// GUARDAR CAMBIOS
if (isset($_POST["guardar_servicio"])) {

    // CORREGIDO: Extraemos el ID del servicio con el nombre exacto que viene del formulario
    $id = (int)($_POST["idServicios"] ?? 0); 

    $datos = [
        "nombreServicio"      => trim($_POST["nombreServicio"] ?? ""),
        "descripcionServicio" => trim($_POST["descripcionServicio"] ?? ""),
        "precioBase"          => trim($_POST["precioBase"] ?? ""),
        "categoria"           => trim($_POST["categoria"] ?? ""),
        "estado"              => trim($_POST["estado"] ?? ""),
        // Aseguramos que se capture como entero el ID del colaborador seleccionado
        "idUsuarioFK"         => (int)($_POST["idUsuarioFK"] ?? 0) 
    ];

    // Enviamos al modelo pasándole el ID del servicio correcto
    if ($servicioModel->actualizarServicio($id, $datos)) {

        echo "<script>
        alert('Se actualizó el servicio exitosamente');
        window.location='../visual/ListadoSer.php';
        </script>";

    } else {

        echo "<script>
        alert('Error al actualizar el servicio');
        history.back();
        </script>";

    }

    exit;
}



// MODULO ELIMINAR (INACTIVAR) SERVICIO
if (isset($_POST["eliminar_servicio"])) {
    
    $id = (int)($_POST["idServicios"] ?? 0);

    // Cambia el estado del servicio a 'Inactivo'
    if ($servicioModel->eliminarServicio($id)) {
        echo "<script>
        alert('Servicio inactivado correctamente');
        window.location='../visual/ListadoSer.php';
        </script>";
    } else {
        echo "<script>
        alert('Error al intentar inactivar el servicio');
        history.back();
        </script>";
    }
    exit;
}

?>
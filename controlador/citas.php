<?php
require_once("../modelo/citasM.php");
require_once("conexion.php");
session_start();

$citaModel = new citaModel();

// MODULO CREAR (CREATE)
if (isset($_POST["nueva_cita"])) {
    $datos = [
    "servicio" => trim($_POST["nombreServicio"] ?? ""),
    "fecha" => $_POST["FechaV"] ?? "",
    "horaInicio" => $_POST["HoraA"] ?? "",
    "horaFinal" => $_POST["HoraF"] ?? "",
    "estado" => $_POST["estado"] ?? "",
    "observacion" => trim($_POST["Observacion"] ?? ""),
    "totalServicio" => $_POST["Total"] ?? 0,
    "idUsuarioFK" => $_POST["idCliente"] ?? 0,
    "idServicioFK" => $_POST["idServicio"] ?? 0
    ];
    if ($citaModel->crearCita($datos)) {
    echo "<script>
    alert('Se creo exitosamente la cita');window.location='../visual/listadoC.php';
    </script>";
    } else {
        echo "<script>alert('No se pudo registrar el insumo'); history.back();</script>";
    }
    exit;
}

// MODULO ELIMINAR (DELETE)
if (isset($_POST["eliminar_cita"])) {
    $id = (int)($_POST["idCita"] ?? 0);

    if ($citaModel->eliminarCita($id)) {
         echo "<script>
    alert('Se elimino exitosamente');window.location='../visual/listadoC.php';
    </script>";
    } else {
        echo "<script>alert('No se pudo eliminar el insumo'); history.back();</script>";
    }
    exit;
}

// MODULO ACTUALIZAR (UPDATE)
if (isset($_POST["modificar_cita"])) {
    $id = (int)($_POST["idCita"] ?? 0);
    $insumo = $insumosModel->consultarInsumo($id);

    if ($insumo) {
        $_SESSION["insumo_consultado"] = $insumo;
        header("Location: ../visual/editarI.php?id=" . $id);
    } else {
        echo "<center>No se encontró ningún insumo con ese identificador.</center>";
    }
    exit;
}

// GUARDAR CAMBIOS
if (isset($_POST["guardar_cita"])) {
    $id = (int)($_POST["idCita"] ?? 0);
    $idServicio = (int)($_POST["idServicioFK"] ?? 0);
    
    // Consultar el nombre del servicio
    $sqlServicio = "SELECT nombreServicio FROM servicios WHERE idServicios = :id";
    $stmtServicio = $conexion->prepare($sqlServicio);
    $stmtServicio->execute([':id' => $idServicio]);
    $servicio = $stmtServicio->fetch(PDO::FETCH_ASSOC);
    $nombreServicio = $servicio['nombreServicio'] ?? '';

    $datos = [
        "servicio" => $nombreServicio,
        "fecha" => $_POST["FechaV"] ?? "",
        "horaInicio" => $_POST["HoraA"] ?? "",
        "horaFinal" => $_POST["HoraF"] ?? "",
        "estado" => $_POST["estado"] ?? "",
        "observacion" => trim($_POST["Observacion"] ?? ""),
        "totalServicio" => $_POST["Total"] ?? 0,
        "idUsuarioFK" => $_POST["idUsuarioFK"] ?? 0,
        "idServicioFK" => $idServicio
    ];

    if ($citaModel->actualizarCita($id, $datos)) {
    echo "<script>
    alert('Se actualizo la cita exitosamente');window.location='../visual/listadoC.php';
    </script>";
    } else {
        echo "<script>alert('Error al actualizar la cita'); history.back();</script>";
    }
    exit;
}
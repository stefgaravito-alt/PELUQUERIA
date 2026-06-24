<?php
require_once("../modelo/insumoM.php");
session_start();

$insumosModel = new insumosModel();

// MODULO CREAR (CREATE)
if (isset($_POST["nuevo_insumo"])) {
    $datos = [
        "nombreInsumo" => trim($_POST["NombreI"] ?? ""),
        "descripcionInsumo" => trim($_POST["Descripcion"] ?? ""),
        "categoriaInsumo" => trim($_POST["categoria"] ?? ""),
        "stockActual" => (int)($_POST["stock"] ?? 0),
        "fechaVencimiento" => $_POST["Fecha"] ?? null,
        "horaActualizacion" => $_POST["HoraA"] ?? null
    ];

    if ($insumosModel->crearInsumo($datos)) {
    echo "<script>
    alert('Se creo exitosamente el usuario');window.location='../visual/listadoI.php';
    </script>";
    } else {
        
    }
    exit;
}

// MODULO ELIMINAR (DELETE)
if (isset($_POST["eliminar_insumo"])) {
    $id = (int)($_POST["idInsumo"] ?? 0);

    if ($insumosModel->eliminarInsumo($id)) {
    echo "<script>
    alert('Se elimino exitosamente');window.location='../visual/listadoI.php';
    </script>";
    } else {
        echo "<script>alert('No se pudo eliminar el insumo'); history.back();</script>";
    }
    exit;
}

// MODULO ACTUALIZAR (UPDATE)
if (isset($_POST["modificar_insumo"])) {
    $id = (int)($_POST["idInsumo"] ?? 0);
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
if (isset($_POST["guardar_insumo"])) {
    $id = (int)($_POST["idInsumo"] ?? 0);

    $datos = [
        "nombreInsumo" => trim($_POST["NombreI"] ?? ""),
        "descripcionInsumo" => trim($_POST["Descripcion"] ?? ""),
        "categoriaInsumo" => trim($_POST["categoria"] ?? ""),
        "stockActual" => (int)($_POST["stock"] ?? 0),
        "fechaVencimiento" => $_POST["Fecha"] ?? null,
        "horaActualizacion" => $_POST["Hora"] ?? null
    ];

    if ($insumosModel->actualizarInsumo($id, $datos)) {
    echo "<script>
    alert('Se Actualizo el insumo ');window.location='../visual/listadoI.php';
    </script>";
    } else {
        echo "<script>alert('Error al actualizar el insumo'); history.back();</script>";
    }
    exit;
}
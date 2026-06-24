<?php 

session_start();
include("conexion.php");

$documento = $_POST['Documento'];
$contraseña= $_POST['contraseña'];

$consulta = $conexion->prepare("
    SELECT numDocumento, contraseña, idRolFK
    FROM usuario 
    WHERE numDocumento = ?");

$consulta->execute([$documento]);

$usuario = $consulta->fetch(PDO::FETCH_ASSOC);


if ($usuario && $usuario['contraseña'] == $contraseña) {
    // Guardar sesión
        $_SESSION['documento'] = $documento;
        $_SESSION['idRolFK']   = $usuario['idRolFK'];

        // Redirigir según el tipo
        if ($usuario['idRolFK'] == 1 ) { /*Si es administrador*/ 

            header("Location: ../visual/Administrador.php");
        }
        else if ($usuario['idRolFK'] == 2) { /*Si es empleado*/ 

            header("Location: ../visual/Empleado.php");
            exit();
        } 

        else if ($usuario['idRolFK'] == 3){ /*Si es cliente*/ 
            header("Location: ../visual/Cliente.php");
        }
} else {
    echo "<script>alert('Datos incorrectos'); window.location='login.html';</script>";
}
?>
<?php
try {
    $conexion = new PDO("mysql:host=localhost;dbname=peluqueria", "root");
}
catch (Exception $error) {
    echo "<img src='IMAGEN/error-500.png' width = '100%'>";
}
?>
<?php

include '../visual/PlantillaPdf.php';
require 'conexion.php';

if (!isset($conexion) && !isset($conn)) {
    die('Error: No se pudo establecer la conexión.');
}

$conexion = isset($conexion) ? $conexion : $conn;

try {

    $sql = "SELECT idUsuario,  
                   tipoDocumento,
                   numDocumento,
                   nombreCompleto, 
                   telefono, 
                   email, 
                   direccion, 
                   genero, 
                   contraseña, 
                   estadoUsu 
                   FROM usuario";

    $resultado = $conexion->query($sql);

} catch (Exception $e) {

    die("Error: ".$e->getMessage());

}

$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();

$pdf->SetFont('Arial','B',12);

$pdf->Cell(0,10,'REPORTE DE USUARIOS',0,1,'C');

$pdf->Ln(5);

$pdf->SetFillColor(232,232,232);

$pdf->SetFont('Arial','B',8);

$pdf->Cell(10,8,'ID',1,0,'C',1);
$pdf->Cell(20,8,'Documento',1,0,'C',1);
$pdf->Cell(20,8,'Numero',1,0,'C',1);
$pdf->Cell(35,8,'Nombre',1,0,'C',1);
$pdf->Cell(20,8,'Telefono',1,0,'C',1);
$pdf->Cell(35,8,'Email',1,0,'C',1);
$pdf->Cell(18,8,'Genero',1,0,'C',1);
$pdf->Cell(18,8,'Direccion',1,0,'C',1);
$pdf->Cell(18,8,'Estado',1,1,'C',1);

$pdf->SetFont('Arial','',7);

while ($row = $resultado->fetch(PDO::FETCH_ASSOC))
{
    $pdf->Cell(10,6,$row['idUsuario'],1,0,'C');
    $pdf->Cell(20,6,utf8_decode($row['tipoDocumento']),1,0,'C');
    $pdf->Cell(20,6,utf8_decode($row['numDocumento']),1,0,'C');
    $pdf->Cell(35,6,utf8_decode($row['nombreCompleto']),1,0,'C');
    $pdf->Cell(20,6,utf8_decode($row['telefono']),1,0,'C');
    $pdf->Cell(35,6,utf8_decode($row['email']),1,0,'C');
    $pdf->Cell(18,6,utf8_decode($row['genero']),1,0,'C');
    $pdf->Cell(18,6,utf8_decode($row['direccion']),1,0,'C');
    $pdf->Cell(18,6,utf8_decode($row['estadoUsu']),1,1,'C');
}

$pdf->Ln(5);

$pdf->SetFont('Arial','I',8);

$pdf->Cell(
    0,
    10,
    'Generado el: '.date('d/m/Y H:i:s'),
    0,
    0,
    'C'
);

$pdf->Output('D', 'Reporte Usuarios.pdf');
?>
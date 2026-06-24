<?php

include '../visual/PlantillaPdf.php';
require 'conexion.php';

if (!isset($conexion) && !isset($conn)) {
    die('Error: No se pudo establecer la conexión.');
}

$conexion = isset($conexion) ? $conexion : $conn;

try {

    $sql = "SELECT
                idServicios,
                nombreServicio,
                descripcionServicio,
                precioBase,
                categoria,
                estado,
                idUsuarioFK
            FROM Servicios";

    $resultado = $conexion->query($sql);

} catch (Exception $e) {

    die("Error: ".$e->getMessage());

}

$pdf = new PDF('L');
$pdf->AliasNbPages();
$pdf->AddPage();

$pdf->SetFont('Arial','B',12);

$pdf->Cell(0,10,'REPORTE DE SERVICIOS',0,1,'C');

$pdf->Ln(5);

$pdf->SetLeftMargin(22);

$pdf->SetFillColor(232,232,232);

$pdf->SetFont('Arial','B',8);

$pdf->Cell(50,8,'Nombre servicio',1,0,'C',1);
$pdf->Cell(130,8,'Descripcion',1,0,'C',1);
$pdf->Cell(20,8,'Precio',1,0,'C',1);
$pdf->Cell(35,8,'Categoria',1,0,'C',1);
$pdf->Cell(25,8,'Estado',1,1,'C',1);

$pdf->SetFont('Arial','',7);

while ($row = $resultado->fetch(PDO::FETCH_ASSOC))
{
    $pdf->Cell(50,6,utf8_decode($row['nombreServicio']),1,0,'C');
    $pdf->Cell(130,6,utf8_decode($row['descripcionServicio']),1,0,'C');
    $pdf->Cell(20,6,utf8_decode($row['precioBase']),1,0,'C');
    $pdf->Cell(35,6,utf8_decode($row['categoria']),1,0,'C');
    $pdf->Cell(25,6,utf8_decode($row['estado']),1,1,'C');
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

$pdf->Output( 'D', 'Reporte Servicios.pdf');
?>
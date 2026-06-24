<?php

include '../visual/PlantillaPdf.php';
require 'conexion.php';

if (!isset($conexion) && !isset($conn)) {
    die('Error: No se pudo establecer la conexión.');
}

$conexion = isset($conexion) ? $conexion : $conn;

try {

    $sql = "SELECT idCita, 
                   servicio, 
                   fecha, 
                   horaInicio, 
                   horaFinal, 
                   estado, 
                   observacion, 
                   totalServicio
        FROM cita";

    $resultado = $conexion->query($sql);

} catch (Exception $e) {

    die("Error: ".$e->getMessage());

}

$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();

$pdf->SetFont('Arial','B',12);

$pdf->Cell(0,10,'REPORTE DE CITAS',0,1,'C');

$pdf->Ln(5);

$pdf->SetFillColor(232,232,232);

$pdf->SetFont('Arial','B',8);

$pdf->Cell(20,8,'Servicio',1,0,'C',1);
$pdf->Cell(20,8,'Fecha',1,0,'C',1);
$pdf->Cell(35,8,'Hora inicializacion',1,0,'C',1);
$pdf->Cell(30,8,'Hora finalizacion',1,0,'C',1);
$pdf->Cell(35,8,'Estado',1,0,'C',1);
$pdf->Cell(28,8,'Observacion',1,0,'C',1);
$pdf->Cell(25,8,'Total',1,1,'C',1);

$pdf->SetFont('Arial','',7);

while ($row = $resultado->fetch(PDO::FETCH_ASSOC))
{
    $pdf->Cell(20,6,utf8_decode($row['servicio']),1,0,'C');
    $pdf->Cell(20,6,utf8_decode($row['fecha']),1,0,'C');
    $pdf->Cell(35,6,utf8_decode($row['horaInicio']),1,0,'C');
    $pdf->Cell(30,6,utf8_decode($row['horaFinal']),1,0,'C');
    $pdf->Cell(35,6,utf8_decode($row['estado']),1,0,'C');
    $pdf->Cell(28,6,utf8_decode($row['observacion']),1,0,'C');
    $pdf->Cell(25,6,utf8_decode($row['totalServicio']),1,1,'C');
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

$pdf->Output('D', 'Reporte Citas.pdf');
?>
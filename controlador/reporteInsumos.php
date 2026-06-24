<?php

include '../visual/PlantillaPdf.php';
require 'conexion.php';

if (!isset($conexion) && !isset($conn)) {
    die('Error: No se pudo establecer la conexión.');
}

$conexion = isset($conexion) ? $conexion : $conn;

try {

    $sql = "SELECT idInsumo, 
                    nombreInsumo,
                    descripcionInsumo, 
                    categoriaInsumo, 
                    fechaVencimiento, 
                    stockActual,
                    stockMinPosible,
                    horaActualizacion
        FROM insumo";

    $resultado = $conexion->query($sql);

} catch (Exception $e) {

    die("Error: ".$e->getMessage());

}

$pdf = new PDF('L');
$pdf->AliasNbPages();
$pdf->AddPage();

$pdf->SetFont('Arial','B',12);

$pdf->Cell(0,10,'REPORTE DE INSUMOS',0,1,'C');

$pdf->Ln(5);

$pdf->SetLeftMargin(13);

$pdf->SetFillColor(232,232,232);

$pdf->SetFont('Arial','B',8);

$pdf->Cell(65,8,'Nombre',1,0,'C',1);
$pdf->Cell(90,8,'Descripcion',1,0,'C',1);
$pdf->Cell(35,8,'Categoria',1,0,'C',1);
$pdf->Cell(30,8,'Fecha vencimiento',1,0,'C',1);
$pdf->Cell(10,8,'Stock',1,0,'C',1);
$pdf->Cell(15,8,'Stock M',1,0,'C',1);
$pdf->Cell(30,8,'Hora Actualizacion',1,1,'C',1);

$pdf->SetFont('Arial','',8);

while ($row = $resultado->fetch(PDO::FETCH_ASSOC))
{
    $pdf->Cell(65,6,utf8_decode($row['nombreInsumo']),1,0,'C');
    $pdf->Cell(90,6,utf8_decode($row['descripcionInsumo']),1,0,'C');
    $pdf->Cell(35,6,utf8_decode($row['categoriaInsumo']),1,0,'C');
    $pdf->Cell(30,6,utf8_decode($row['fechaVencimiento']),1,0,'C');
    $pdf->Cell(10,6,utf8_decode($row['stockActual']),1,0,'C');
    $pdf->Cell(15,6,utf8_decode($row['stockMinPosible']),1,0,'C');
    $pdf->Cell(30,6,utf8_decode($row['horaActualizacion']),1,1,'C');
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

$pdf->Output('D', 'Reporte Insumos.pdf');
?>
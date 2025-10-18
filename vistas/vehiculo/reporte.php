<?php
require __DIR__ . '/../../lib/fpdf/fpdf.php';

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',14);

$pdf->Cell(0,10, utf8_decode('Reporte de Vehículos'),0,1,'C');
$pdf->Ln(5);

$pdf->SetFont('Arial','B',12);
$pdf->Cell(10,10,'ID',1);
$pdf->Cell(30,10,'Placa',1);
$pdf->Cell(35,10,utf8_decode('Marca'),1);
$pdf->Cell(40,10,utf8_decode('Propietario'),1);
$pdf->Cell(40,10,utf8_decode('Conductor'),1);
$pdf->Ln();

$pdf->SetFont('Arial','',12);
while($row = $result->fetch_assoc()){
    $pdf->Cell(10,10,$row['id_vehiculo'],1);
    $pdf->Cell(30,10,$row['placa'],1);
    $pdf->Cell(35,10,utf8_decode($row['nombre_marca']),1);
    $pdf->Cell(40,10,utf8_decode($row['nombre_propietario']),1);
    $pdf->Cell(40,10,utf8_decode($row['nombre_conductor']),1);
    $pdf->Ln();
}

$pdf->Output('D','reporte_vehiculos.pdf');

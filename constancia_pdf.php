<?php
require('fpdf.php');
include "db.php";

$id = $_GET['id'];

$r = $conexion->query(
    "SELECT * FROM matriculas WHERE id=$id"
)->fetch_assoc();

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','',12);

$pdf->Cell(0,10,'CONSTANCIA DE MATRICULA APAFA',0,1,'C');
$pdf->Ln(10);

$pdf->MultiCell(0,8,
"Se deja constancia que el/la alumno(a):

Nombre: {$r['nombre_alumno']}
Grado: {$r['grado']}
Año: {$r['anio']}

Apoderado: {$r['nombre_apoderado']}
DNI: {$r['dni']}

cumple con la matricula APAFA correspondiente."
);

$pdf->Ln(20);
$pdf->Cell(0,8,'__________________________',0,1,'C');
$pdf->Cell(0,8,'Firma APAFA',0,1,'C');

$pdf->Output();

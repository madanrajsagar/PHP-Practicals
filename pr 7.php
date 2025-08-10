<?php
// Include the FPDF library
require('fpdf.php');

// Create a new PDF document
$pdf = new FPDF();
$pdf->AddPage();

// Set font for the title
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 10, 'My First PDF with Graphics', 0, 1, 'C');

// Draw a line
$pdf->SetDrawColor(255, 0, 0); // Red color
$pdf->Line(10, 30, 200, 30);

// Draw a rectangle
$pdf->SetDrawColor(0, 0, 255); // Blue color
$pdf->Rect(50, 40, 100, 50); // (x, y, width, height)

// Draw a filled rectangle
$pdf->SetFillColor(0, 255, 0); // Green color
$pdf->Rect(50, 100, 100, 50, 'F'); // 'F' for fill

// Output the PDF
$pdf->Output();
?>

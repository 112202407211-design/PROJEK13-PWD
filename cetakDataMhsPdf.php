<?php
require 'fpdf/fpdf.php';
require 'koneksi.php'; 

class PDF extends FPDF {
    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 10);
        $this->Cell(0, 10, 'Halaman ' . $this->PageNo(), 0, 0, 'C');
    }
}

$sql = "SELECT * FROM mhs";
$result = mysqli_query($koneksi, $sql);

$pdf = new PDF();
$pdf->AddPage();

$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(190, 10, 'LAPORAN DAFTAR MAHASISWA', 0, 1, 'C');
$pdf->Ln(10);

$pdf->SetFillColor(230, 230, 230); 
$pdf->SetFont('Arial', 'B', 10);

$pdf->Cell(10, 10, 'No.', 1, 0, 'C', 1);
$pdf->Cell(35, 10, 'NIM', 1, 0, 'C', 1);
$pdf->Cell(55, 10, 'Nama', 1, 0, 'C', 1);
$pdf->Cell(50, 10, 'Tempat Lahir', 1, 0, 'C', 1);
$pdf->Cell(40, 10, 'Tanggal Lahir', 1, 1, 'C', 1);

$pdf->SetFont('Arial', '', 10);
$no = 1;

while ($row = mysqli_fetch_assoc($result)) {
    $pdf->Cell(10, 10, $no++, 1, 0, 'C');
    
    $pdf->Cell(35, 10, $row['NIM'], 1, 0, 'C'); 
    $pdf->Cell(55, 10, $row['Nama'], 1, 0, 'L'); 
    $pdf->Cell(50, 10, $row['tempatLahir'], 1, 0, 'L');
    $pdf->Cell(40, 10, $row['tanggalLahir'], 1, 1, 'C');
}

$pdf->Output();
?>

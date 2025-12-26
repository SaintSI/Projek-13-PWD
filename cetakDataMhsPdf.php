<?php
require 'fpdf186/fpdf.php'; 
require 'koneksi.php'; 

class PDF extends FPDF {
    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 10);
        $this->Cell(0, 10, 'Halaman ' . $this->PageNo(), 0, 0, 'C');
    }
}

$sql = "SELECT * FROM table_mhs";

$result = mysqli_query($conn, $sql);

$pdf = new PDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(190, 10, 'Laporan Daftar Mahasiswa', 0, 1, 'C');
$pdf->Ln(10);

$pdf->SetFillColor(230, 230, 230);
$pdf->SetFont('Arial', 'B', 12);

$pdf->Cell(10, 10, 'No.', 1, 0, 'C', 1);
$pdf->Cell(35, 10, 'NIM', 1, 0, 'C', 1);
$pdf->Cell(50, 10, 'Nama', 1, 0, 'C', 1);
$pdf->Cell(40, 10, 'Tempat Lhr', 1, 0, 'C', 1);
$pdf->Cell(35, 10, 'Tgl Lahir', 1, 1, 'C', 1);

$pdf->SetFont('Arial', '', 11);
$no = 1;

while ($row = mysqli_fetch_assoc($result)) {
    $pdf->Cell(10, 10, $no, 1, 0, 'C');
    $pdf->Cell(35, 10, $row['nim'], 1, 0);
    $pdf->Cell(50, 10, $row['nama'], 1, 0);
    $pdf->Cell(40, 10, $row['tempatLahir'], 1, 0);
    $pdf->Cell(35, 10, $row['tanggaLahir'], 1, 1, 'C');
    $no++;
}

$pdf->Output();
?>
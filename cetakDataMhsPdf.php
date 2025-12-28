<?php 
require __DIR__ . '/fpdf186/fpdf.php'; 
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

// Judul
$pdf->SetFont('Arial', 'B', 14); 
$pdf->Cell(190, 10, 'Laporan Daftar Mahasiswa', 0, 1, 'C'); 
$pdf->Ln(10); 

// Header Tabel
$pdf->SetFillColor(230, 230, 230); 
$pdf->SetFont('Arial', 'B', 12); 
$pdf->Cell(10, 10, 'No.', 1, 0, 'C', 1); 
$pdf->Cell(35, 10, 'NIM', 1, 0, 'C', 1); 
$pdf->Cell(55, 10, 'Nama', 1, 0, 'C', 1); 
$pdf->Cell(50, 10, 'Tempat Lahir', 1, 0, 'C', 1); 
$pdf->Cell(40, 10, 'Tgl Lahir', 1, 1, 'C', 1); // Memperlebar kolom tanggal agar pas

// Data
$pdf->SetFont('Arial', '', 11); 
$no = 1; 
while ($row = mysqli_fetch_assoc($result)) { 
    // Format tanggal ke format Indonesia
    $tgl = date('d-m-Y', strtotime($row['tanggalLahir']));
    
    $pdf->Cell(10, 10, $no++, 1, 0, 'C'); 
    $pdf->Cell(35, 10, $row['nim'], 1, 0, 'C'); 
    $pdf->Cell(55, 10, $row['nama'], 1, 0, 'L'); // Nama biasanya rata kiri
    $pdf->Cell(50, 10, $row['tempatLahir'], 1, 0, 'L'); 
    $pdf->Cell(40, 10, $tgl, 1, 1, 'C'); // Memperbaiki 'd' menjadi 'C'
} 

$pdf->Output(); 
?>
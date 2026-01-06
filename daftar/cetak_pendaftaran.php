<?php
session_start();

if (!isset($_SESSION['pendaftaran'])) {
    die("Data pendaftaran tidak ditemukan.");
}

$data = $_SESSION['pendaftaran'];

require('fpdf/fpdf.php');

$pdf = new FPDF('P','mm','A4');
$pdf->AddPage();

/* =======================
   KOP SURAT
======================= */
$pdf->Image('logo_bimbel.jpeg',15,10,25);

$pdf->SetFont('Times','B',16);
$pdf->Cell(0,8,'BIMBINGAN BELAJAR RANKING #1',0,1,'C');

$pdf->SetFont('Times','',12);
$pdf->Cell(0,6,'Raih Masa Depan dengan Belajar',0,1,'C');
$pdf->Cell(0,6,'Jl. Pendidikan No.1, Tangerang | WhatsApp: 0812-8807-2224',0,1,'C');

$pdf->Ln(2);
$pdf->Line(15,40,195,40);
$pdf->Ln(10);

/* =======================
   JUDUL
======================= */
$pdf->SetFont('Times','B',14);
$pdf->Cell(0,10,'FORMULIR PENDAFTARAN BIMBEL',0,1,'C');
$pdf->Ln(6);

/* =======================
   DATA PENDAFTAR (CENTER)
======================= */
$pdf->SetFont('Times','',12);
$startX = 45;
$labelWidth = 45;

function dataCenter($label, $value){
    global $pdf, $startX, $labelWidth;
    $pdf->SetX($startX);
    $pdf->Cell($labelWidth,8,$label,0,0);
    $pdf->Cell(5,8,':',0,0);
    $pdf->MultiCell(0,8,$value,0);
}

dataCenter('Nama Lengkap', $data['nama']);
dataCenter('Kelas', $data['kelas']);
dataCenter('Sekolah', $data['sekolah']);
dataCenter('No WhatsApp', $data['wa']);
dataCenter('Program', $data['program']);
dataCenter('Harga', 'Rp '.number_format($data['harga'],0,',','.'));
dataCenter('Alamat', $data['alamat']);

$pdf->Ln(14);

/* =======================
   TANDA TANGAN (DIRAPATKAN)
======================= */
$pdf->SetFont('Times','',12);
$pdf->Cell(0,2,'Tangerang, '.date('d F Y'),0,1,'R');

$pdf->Ln(6);

$pdf->Image('ttd_admin.png',155,null,40);

$pdf->Ln(2);
$pdf->Cell(0,2,'Admin Bimbel Ranking #1',0,0,'R');

/* =======================
   FOOTER UCAPAN
======================= */
$pdf->Line(15,40,195,40);
$pdf->Ln(12);
$pdf->SetFont('Times','I',12);
$pdf->MultiCell(0,7,
"Terima kasih telah mendaftar di Bimbingan Belajar Ranking #1.
Kami akan segera menghubungi Anda untuk proses selanjutnya.

-- Semoga sukses dan semangat belajar! --" ,
0,'C');

/* =======================
   OUTPUT PDF
======================= */
$pdf->Output('I','Formulir_Pendaftaran_Bimbel_Ranking_1.pdf');

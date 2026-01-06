<?php
ob_start();

/* ===== PATH KONEKSI ===== */
include '../../koneksi.php';

/* ===== LOAD FPDF ===== */
require_once '../fpdf/fpdf.php';

/* ===== AMBIL FILTER ===== */
$bulan   = isset($_GET['bulan']) ? $_GET['bulan'] : '';
$tahun   = isset($_GET['tahun']) ? $_GET['tahun'] : '';
$program = isset($_GET['program']) ? $_GET['program'] : 'ALL';

/* ===== NAMA PROGRAM ===== */
$namaProgram = 'Semua Program';
if ($program == 'P001') $namaProgram = 'SD Reguler';
if ($program == 'P002') $namaProgram = 'SD Exclusive';
if ($program == 'P003') $namaProgram = 'SMP Reguler';
if ($program == 'P004') $namaProgram = 'SMA Reguler';

/* ===== FILTER PROGRAM ===== */
$filterProgram = "";
if ($program != "ALL") {
    $filterProgram = " AND pr.id_program = '$program'";
}

/* ===== QUERY ===== */
$sql = "
SELECT 
    pb.tanggal_pembayaran,
    s.nama_siswa,
    pr.nama_program,
    pb.status_pembayaran,
    pr.tarif_bulanan
FROM tbl_pembayaran pb
JOIN tbl_siswa s ON pb.id_siswa = s.id_siswa
JOIN tbl_program pr ON pb.id_program = pr.id_program
WHERE pb.bulan = '$bulan'
  AND pb.tahun = '$tahun'
  $filterProgram
ORDER BY pb.tanggal_pembayaran ASC
";

$query = mysqli_query($koneksi, $sql);
if (!$query) {
    die(mysqli_error($koneksi));
}

/* ===== TOTAL ===== */
$totalLunas = 0;

/* ===== FPDF ===== */
$pdf = new FPDF('L','mm','A4');
$pdf->AddPage();

/* =======================
   KOP SURAT
======================= */
$logoPath = 'logo_bimbel.jpeg';
if (file_exists($logoPath)) {
    $pdf->Image($logoPath,25,0,35);
}

$pdf->SetFont('Times','B',18);
$pdf->Cell(0,8,'BIMBINGAN BELAJAR RANKING #1',0,1,'C');

$pdf->SetFont('Times','',12);
$pdf->Cell(0,6,'Raih Masa Depan dengan Belajar',0,1,'C');
$pdf->Cell(0,6,'Jl. Pendidikan No.1, Tangerang | WhatsApp: 0812-8807-2224',0,1,'C');

$pdf->Ln(2);
$pdf->Line(15,36,280,36);
$pdf->Ln(8);

/* ===== JUDUL ===== */
$pdf->SetFont('Times','B',15);
$pdf->Cell(0,8,'LAPORAN PEMBAYARAN SISWA',0,1,'C');

$pdf->SetFont('Times','',11);
$pdf->Cell(0,6,'Bulan : '.$bulan.' | Tahun : '.$tahun.' | Program : '.$namaProgram,0,1,'C');
$pdf->Ln(6);

/* ===== POSISI TABEL ===== */
$startX = 30;

/* ===== HEADER TABEL (BERWARNA) ===== */
$pdf->SetX($startX);
$pdf->SetFont('Times','B',11);
$pdf->SetFillColor(0,123,255); // biru elegan
$pdf->SetTextColor(255,255,255);

$pdf->Cell(10,9,'No',1,0,'C',true);
$pdf->Cell(35,9,'Tanggal',1,0,'C',true);
$pdf->Cell(60,9,'Nama Siswa',1,0,'C',true);
$pdf->Cell(50,9,'Program',1,0,'C',true);
$pdf->Cell(40,9,'Status',1,0,'C',true);
$pdf->Cell(35,9,'Nominal',1,1,'C',true);

/* ===== ISI TABEL ===== */
$pdf->SetFont('Times','',10);
$pdf->SetTextColor(0,0,0);

$no = 1;
$fillRow = false;

while ($row = mysqli_fetch_assoc($query)) {

    $pdf->SetX($startX);

    if ($fillRow) {
        $pdf->SetFillColor(245,248,250);
    } else {
        $pdf->SetFillColor(255,255,255);
    }

    $pdf->Cell(10,8,$no++,1,0,'C',true);
    $pdf->Cell(35,8,$row['tanggal_pembayaran'],1,0,'C',true);
    $pdf->Cell(60,8,$row['nama_siswa'],1,0,'L',true);
    $pdf->Cell(50,8,$row['nama_program'],1,0,'L',true);

    /* ===== STATUS BADGE ===== */
    $statusX = $pdf->GetX();
    $statusY = $pdf->GetY();

    $pdf->Cell(40,8,'',1,0,'C');

    $badgeW = 24;
    $badgeH = 6;
    $badgeX = $statusX + (40 - $badgeW) / 2;
    $badgeY = $statusY + 1;

    if ($row['status_pembayaran'] == 'LUNAS') {
        $pdf->SetFillColor(210,245,210);
        $pdf->SetTextColor(0,120,0);
        $totalLunas += $row['tarif_bulanan'];
    } else {
        $pdf->SetFillColor(255,220,220);
        $pdf->SetTextColor(160,0,0);
    }

    $pdf->Rect($badgeX, $badgeY, $badgeW, $badgeH, 'F');
    $pdf->SetXY($badgeX, $badgeY + 1);
    $pdf->SetFont('Times','B',9);
    $pdf->Cell($badgeW,4,$row['status_pembayaran'],0,0,'C');

    $pdf->SetFont('Times','',10);
    $pdf->SetTextColor(0,0,0);
    $pdf->SetXY($statusX + 40, $statusY);

    $pdf->SetFillColor(255,255,255);
    $pdf->Cell(35,8,'Rp '.number_format($row['tarif_bulanan'],0,',','.'),1,1,'R',true);

    $fillRow = !$fillRow;
}

/* ===== TOTAL (BORDER + WARNA) ===== */
$pdf->Ln(3);
$pdf->SetX($startX);
$pdf->SetFont('Times','B',11);
$pdf->SetFillColor(0,123,255); // biru elegan
$pdf->SetTextColor(255,255,255);

$pdf->Cell(195,10,'TOTAL PEMBAYARAN LUNAS',1,0,'C',true);
$pdf->Cell(35,10,'Rp '.number_format($totalLunas,0,',','.'),1,1,'R',true);

ob_end_clean();
$pdf->Output('I','Laporan_Pembayaran_'.$bulan.'_'.$tahun.'.pdf');

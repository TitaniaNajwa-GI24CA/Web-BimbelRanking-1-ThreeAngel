<?php
ob_start();

/* ===== KONEKSI ===== */
include '../../koneksi.php';

/* ===== FPDF ===== */
require_once '../fpdf/fpdf.php';

/* ===== AMBIL FILTER ===== */
$program     = isset($_GET['program']) ? $_GET['program'] : '';
$semester    = isset($_GET['semester']) ? $_GET['semester'] : '';
$tahunAjaran = isset($_GET['tahun_ajaran']) ? $_GET['tahun_ajaran'] : '';

/* ===== FILTER PROGRAM ===== */
$filterProgram = "";
if ($program != "ALL" && $program != "") {
    $filterProgram = " AND s.program_kelas = '$program'";
}

/* ===== QUERY NILAI (ASLI PUNYAMU - TIDAK DIUBAH) ===== */
$sql = "
SELECT 
    s.id_siswa,
    s.nama_siswa,
    s.kelas,
    mp.nama_mapel,
    n.nilai
FROM tbl_nilai n
JOIN tbl_siswa s ON n.id_siswa = s.id_siswa
JOIN tbl_mapel mp ON n.id_mapel = mp.id_mapel
WHERE n.semester = '$semester'
  AND n.tahun_ajaran = '$tahunAjaran'
  $filterProgram
ORDER BY s.id_siswa, mp.id_mapel
";

$query = mysqli_query($koneksi, $sql);
if (!$query) {
    die('Query Error: '.mysqli_error($koneksi));
}

/* ===== OLAH DATA ===== */
$data = array();
$mapelList = array();

while ($row = mysqli_fetch_assoc($query)) {
    $id = $row['id_siswa'];

    if (!isset($data[$id])) {
        $data[$id] = array(
            'nama'   => $row['nama_siswa'],
            'kelas'  => $row['kelas'],
            'nilai'  => array(),
            'total'  => 0,
            'jumlah' => 0
        );
    }

    $data[$id]['nilai'][$row['nama_mapel']] = $row['nilai'];
    $data[$id]['total'] += $row['nilai'];
    $data[$id]['jumlah']++;

    if (!in_array($row['nama_mapel'], $mapelList)) {
        $mapelList[] = $row['nama_mapel'];
    }
}

/* ===== HITUNG RATA-RATA ===== */
foreach ($data as $k => $d) {
    $data[$k]['rata'] = round($d['total'] / $d['jumlah'], 2);
}

/* ===== SORT RANKING (ASLI PUNYAMU - TIDAK DIUBAH) ===== */
uasort($data, function($a, $b) {
    if ($a['rata'] == $b['rata']) return 0;
    return ($a['rata'] < $b['rata']) ? 1 : -1;
});

/* ===== FPDF ===== */
$pdf = new FPDF('L','mm','A4');
$pdf->AddPage();

/* =======================
   KOP SURAT
======================= */
$logoPath = 'logo_bimbel.jpeg';
if (file_exists($logoPath)) {
    $pdf->Image($logoPath,25,0,40);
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
$pdf->Cell(0,8,'LAPORAN HASIL EVALUASI SISWA',0,1,'C');

$pdf->SetFont('Times','',11);
$pdf->Cell(
    0,6,
    'Program: '.$program.' | Semester: '.$semester.' | Tahun Ajaran: '.$tahunAjaran,
    0,1,'C'
);
$pdf->Ln(4);

/* ===== HITUNG LEBAR TABEL ===== */
$pageWidth   = $pdf->GetPageWidth() - 20;
$fixedWidth  = 10 + 55 + 25 + 30 + 25 + 20;
$mapelCount  = count($mapelList);
$mapelWidth  = max(20, floor(($pageWidth - $fixedWidth) / $mapelCount));
$tableWidth  = $fixedWidth + ($mapelCount * $mapelWidth);
$startX      = ($pageWidth - $tableWidth) / 2 + 10;
if ($tableWidth > $pageWidth) $startX = 10;

/* ===== HEADER TABEL ===== */
$pdf->SetX($startX);
$pdf->SetFillColor(0,102,204);
$pdf->SetTextColor(255,255,255);
$pdf->SetFont('Times','B',10);

$pdf->Cell(10,10,'No',1,0,'C',true);
$pdf->Cell(55,10,'Nama Siswa',1,0,'C',true);
$pdf->Cell(25,10,'Kelas',1,0,'C',true);

foreach ($mapelList as $mp) {
    $pdf->Cell($mapelWidth,10,$mp,1,0,'C',true);
}

$pdf->Cell(30,10,'Total',1,0,'C',true);
$pdf->Cell(25,10,'Rata-rata',1,0,'C',true);
$pdf->Cell(20,10,'Rank',1,1,'C',true);

$pdf->SetFont('Times','',10);
$pdf->SetTextColor(0,0,0);

$no = 1;
$rank = 1;
$fill = false;

foreach ($data as $d) {
    $pdf->SetX($startX);
    $pdf->SetFillColor($fill ? 245 : 255);

    $pdf->Cell(10,8,$no++,1,0,'C',$fill);
    $pdf->Cell(55,8,$d['nama'],1,0,'L',$fill);
    $pdf->Cell(25,8,$d['kelas'],1,0,'C',$fill);

    foreach ($mapelList as $mp) {
        $nilai = isset($d['nilai'][$mp]) ? $d['nilai'][$mp] : '-';
        $pdf->Cell($mapelWidth,8,$nilai,1,0,'C',$fill);
    }

    $pdf->Cell(30,8,$d['total'],1,0,'C',$fill);
    $pdf->Cell(25,8,$d['rata'],1,0,'C',$fill);
    $pdf->Cell(20,8,$rank++,1,1,'C',$fill);

    $fill = !$fill;
}

/* ===== OUTPUT ===== */
ob_end_clean();
$pdf->Output('I','Laporan_Evaluasi_'.$semester.'_'.$tahunAjaran.'.pdf');

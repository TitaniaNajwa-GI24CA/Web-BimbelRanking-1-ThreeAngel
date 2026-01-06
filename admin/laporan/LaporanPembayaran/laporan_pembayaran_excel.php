<?php
include '../../koneksi.php';

/* ===== HEADER EXCEL ===== */
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Laporan_Pembayaran_Excel.xls");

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

/* ===== TOTAL ===== */
$totalLunas = 0;
?>

<table border="1" cellpadding="6" cellspacing="0">
    <thead style="background:#d9edf7; font-weight:bold;">
        <tr>
            <td colspan="6" align="center">
                LAPORAN PEMBAYARAN SISWA<br>
                Bulan: <?= $bulan ?> | Tahun: <?= $tahun ?> | Program: <?= $namaProgram ?>
            </td>
        </tr>
        <tr style="background:#bce8f1;">
            <th>No</th>
            <th>Tanggal</th>
            <th>Nama Siswa</th>
            <th>Program</th>
            <th>Status</th>
            <th>Nominal</th>
        </tr>
    </thead>
    <tbody>
        <?php $no=1; while($row = mysqli_fetch_assoc($query)): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $row['tanggal_pembayaran'] ?></td>
            <td><?= $row['nama_siswa'] ?></td>
            <td><?= $row['nama_program'] ?></td>
            <td><?= $row['status_pembayaran'] ?></td>
            <td align="right">
                Rp <?= number_format($row['tarif_bulanan'],0,',','.') ?>
            </td>
        </tr>

        <?php
            if ($row['status_pembayaran'] == 'LUNAS') {
                $totalLunas += $row['tarif_bulanan'];
            }
        endwhile;
        ?>
    </tbody>
    <tfoot>
        <tr style="font-weight:bold; background:#f5f5f5;">
            <td colspan="5" align="right">TOTAL PEMBAYARAN LUNAS</td>
            <td align="right">
                Rp <?= number_format($totalLunas,0,',','.') ?>
            </td>
        </tr>
    </tfoot>
</table>

<?php
include '../../koneksi.php';

/* ===== AMBIL FILTER ===== */
$program     = isset($_GET['program']) ? $_GET['program'] : '';
$semester    = isset($_GET['semester']) ? $_GET['semester'] : '';
$tahunAjaran = isset($_GET['tahun_ajaran']) ? $_GET['tahun_ajaran'] : '';

/* ===== FILTER PROGRAM ===== */
$filterProgram = "";
if ($program != "ALL" && $program != "") {
    $filterProgram = " AND s.program_kelas = '$program'";
}

/* ===== QUERY NILAI (SAMA PERSIS DENGAN PDF) ===== */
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
    die(mysqli_error($koneksi));
}

/* ===== OLAH DATA (SAMA DENGAN PDF) ===== */
$data = [];
$mapelList = [];

while ($row = mysqli_fetch_assoc($query)) {
    $id = $row['id_siswa'];

    if (!isset($data[$id])) {
        $data[$id] = [
            'nama'   => $row['nama_siswa'],
            'kelas'  => $row['kelas'],
            'nilai'  => [],
            'total'  => 0,
            'jumlah' => 0
        ];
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

/* ===== SORT RANKING (TIDAK DIUBAH) ===== */
uasort($data, function($a, $b) {
    if ($a['rata'] == $b['rata']) return 0;
    return ($a['rata'] < $b['rata']) ? 1 : -1;
});

/* ===== HEADER EXCEL ===== */
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Hasil_Evaluasi_{$semester}_{$tahunAjaran}.xls");
header("Pragma: no-cache");
header("Expires: 0");
?>

<table border="1">
    <thead style="background:#dbeafe; font-weight:bold;">
        <tr>
            <th>No</th>
            <th>Nama Siswa</th>
            <th>Kelas</th>

            <?php foreach ($mapelList as $mp): ?>
                <th><?= $mp ?></th>
            <?php endforeach; ?>

            <th>Total</th>
            <th>Rata-rata</th>
            <th>Rank</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $no = 1;
        $rank = 1;
        foreach ($data as $d):
        ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $d['nama'] ?></td>
            <td><?= $d['kelas'] ?></td>

            <?php foreach ($mapelList as $mp): ?>
                <td><?= isset($d['nilai'][$mp]) ? $d['nilai'][$mp] : '-' ?></td>
            <?php endforeach; ?>

            <td><?= $d['total'] ?></td>
            <td><?= $d['rata'] ?></td>
            <td><?= $rank++ ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php
include 'koneksi.php';

$qSiswa = mysqli_query($koneksi, "
    SELECT COUNT(*) AS total 
    FROM tbl_siswa 
    WHERE status='aktif'
");
$siswa = mysqli_fetch_assoc($qSiswa);

$qTutor = mysqli_query($koneksi, "
    SELECT COUNT(*) AS total 
    FROM tbl_tutor
");
$tutor = mysqli_fetch_assoc($qTutor);

$qPendaftar = mysqli_query($koneksi, "
    SELECT COUNT(*) AS total 
    FROM tbl_pendaftaran 
");
$pendaftar = mysqli_fetch_assoc($qPendaftar);

$bulanIni = strtoupper(date('F')); // JANUARY, FEBRUARY, dll

// konversi ke bahasa Indonesia
$bulanMap = [
    'JANUARY'=>'JANUARI',
    'FEBRUARY'=>'FEBRUARI',
    'MARCH'=>'MARET',
    'APRIL'=>'APRIL',
    'MAY'=>'MEI',
    'JUNE'=>'JUNI',
    'JULY'=>'JULI',
    'AUGUST'=>'AGUSTUS',
    'SEPTEMBER'=>'SEPTEMBER',
    'OCTOBER'=>'OKTOBER',
    'NOVEMBER'=>'NOVEMBER',
    'DECEMBER'=>'DESEMBER'
];

$bulanDb = $bulanMap[$bulanIni];
$tahunIni = date('Y');

$qPendapatan = mysqli_query($koneksi, "
    SELECT IFNULL(SUM(p.tarif_bulanan),0) AS total
    FROM tbl_pembayaran pb
    JOIN tbl_program p ON pb.id_program = p.id_program
    WHERE pb.status_pembayaran = 'LUNAS'
    AND pb.bulan = '$bulanDb'
    AND pb.tahun = '$tahunIni'
");

$pendapatan = mysqli_fetch_assoc($qPendapatan);

$qProgram = mysqli_query($koneksi, "
    SELECT program_kelas, COUNT(*) AS total
    FROM tbl_siswa
    WHERE status='aktif'
    GROUP BY program_kelas
");

$labelProgram = [];
$dataProgram  = [];

while ($row = mysqli_fetch_assoc($qProgram)) {
    $labelProgram[] = $row['program_kelas'];
    $dataProgram[]  = $row['total'];
}


$qChart = mysqli_query($koneksi, "
    SELECT DATE_FORMAT(pb.tanggal_pembayaran,'%b %Y') AS bulan,
           SUM(p.tarif_bulanan) AS total
    FROM tbl_pembayaran pb
    JOIN tbl_program p ON pb.id_program=p.id_program
    WHERE pb.status_pembayaran='lunas'
    GROUP BY bulan
    ORDER BY pb.tanggal_pembayaran DESC
    LIMIT 3
");

$labelPendapatan = [];
$dataPendapatan  = [];

while ($row = mysqli_fetch_assoc($qChart)) {
    $labelPendapatan[] = $row['bulan'];
    $dataPendapatan[]  = $row['total'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Bimbel</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    body {
        background: linear-gradient(135deg, #020617, #0d1b3a);
        color: #fff;
        font-family: 'Segoe UI', sans-serif;
    }

    h3 {
        margin-bottom: 1rem;
        text-shadow: 0 0 8px #fff;
    }

    /* Card Styles */
    .card-glow {
        background: linear-gradient(135deg,#1e3c72,#2a5298);
        box-shadow: 0 0 25px rgba(0,123,255,0.6);
        border: none;
        border-radius: 18px;
        color: #fff;
        transition: transform .2s, box-shadow .2s;
    }
    .card-glow:hover {
        transform: translateY(-5px);
        box-shadow: 0 0 35px rgba(0,123,255,0.8);
    }

    .card-glow h2, .card-glow h4, .card-glow h6 {
        color: #fff;
        text-shadow: 0 0 6px #fff;
    }

    .icon-big {
        font-size: 42px;
        opacity: 0.85;
    }

    /* Chart Styles */
    canvas {
        background: rgba(255,255,255,0.05);
        border-radius: 12px;
        padding: 10px;
    }

    /* Responsive spacing */
    .row.g-4 > [class*='col-'] {
        display: flex;
    }
    .card-body {
        flex: 1;
    }

    /* ICON GLOW */
    .bi{
        color:var(--blue);
        filter:drop-shadow(0 0 8px var(--glow));
    }
    .btn i{
        transition:.25s;
    }
    .btn:hover i{
        filter:drop-shadow(0 0 14px var(--glow));
    }
</style>
</head>
<body class="p-4">

<div class="container-fluid">
    <h1> </h1>
    <h3>📊 Dashboard Bimbel</h3>

    <div class="row g-4 mb-4">
        <!-- Siswa Aktif -->
        <div class="col-lg-3 col-md-6">
            <div class="card card-glow p-3 w-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6>Siswa Aktif</h6>
                        <h2><?= $siswa['total']; ?></h2>
                    </div>
                    <i class="bi bi-people icon-big"></i>
                </div>
            </div>
        </div>

        <!-- Tutor -->
        <div class="col-lg-3 col-md-6">
            <div class="card card-glow p-3 w-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6>Tutor</h6>
                        <h2><?= $tutor['total']; ?></h2>
                    </div>
                    <i class="bi bi-person-badge icon-big"></i>
                </div>
            </div>
        </div>

        <!-- Pendapatan Bulan Ini -->
        <div class="col-lg-3 col-md-6">
            <div class="card card-glow p-3 w-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6>Pendapatan Bulan Ini</h6>
                        <h4>Rp <?= number_format($pendapatan['total']); ?></h4>
                    </div>
                    <i class="bi bi-cash-stack icon-big"></i>
                </div>
            </div>
        </div>

        <!-- Pendaftar Baru -->
        <div class="col-lg-3 col-md-6">
            <div class="card card-glow p-3 w-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6>Pendaftar Baru</h6>
                        <h2><?= $pendaftar['total']; ?></h2>
                    </div>
                    <i class="bi bi-person-plus icon-big"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Grafik -->
    <div class="row g-4">
        <div class="col-lg-6 col-md-12">
            <div class="card card-glow p-3 w-100">
                <h6>Grafik Pendapatan</h6>
                <canvas id="chartPendapatan"></canvas>
            </div>
        </div>

        <div class="col-lg-6 col-md-12">
            <div class="card card-glow p-3 w-100">
                <h6>Jumlah Siswa per Program</h6>
                <canvas id="chartProgram"></canvas>
            </div>
        </div>
    </div>
</div>

<script>
const pendapatanChart = new Chart(document.getElementById('chartPendapatan'), {
    type: 'line',
    data: {
        labels: <?= json_encode(array_reverse($labelPendapatan)); ?>,
        datasets: [{
            label: 'Pendapatan',
            data: <?= json_encode(array_reverse($dataPendapatan)); ?>,
            borderColor: '#ffffff',
            backgroundColor: 'rgba(255,255,255,0.2)',
            borderWidth: 3,
            tension: 0.4,
            fill: true,
            pointRadius: 6,
            pointBackgroundColor: '#ffffff',
            pointHoverRadius: 8
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, ticks: { color: '#fff' } },
            x: { ticks: { color: '#fff' } }
        }
    }
});

const programChart = new Chart(document.getElementById('chartProgram'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($labelProgram); ?>,
        datasets: [{
            label: 'Siswa',
            data: <?= json_encode($dataProgram); ?>,
            backgroundColor: 'rgba(255,255,255,0.8)',
            borderRadius: 12
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, ticks: { color: '#fff' } },
            x: { ticks: { color: '#fff' } }
        }
    }
});
</script>

</body>
</html>

<?php
include "koneksi.php";

// Ambil filter GET
$nama_siswa = isset($_GET['nama_siswa']) ? $_GET['nama_siswa'] : '';
$program    = isset($_GET['program']) ? $_GET['program'] : '';

// Query siswa + nilai
$sql = "
SELECT 
    s.id_siswa,
    s.nama_siswa,
    s.kelas,
    s.program_kelas,
    m.nama_mapel,
    n.nilai
FROM tbl_nilai n
INNER JOIN tbl_siswa s ON n.id_siswa = s.id_siswa
INNER JOIN tbl_mapel m ON n.id_mapel = m.id_mapel
WHERE 1=1
";

if($nama_siswa != '') { 
    $sql .= " AND s.nama_siswa LIKE '%".mysqli_real_escape_string($koneksi,$nama_siswa)."%'";
}

if($program != '') { 
    $sql .= " AND s.program_kelas = '".mysqli_real_escape_string($koneksi,$program)."'";
}

$sql .= " ORDER BY s.nama_siswa, m.nama_mapel ASC";

$query = mysqli_query($koneksi, $sql);
?>

<link rel="stylesheet" href="style.css">

<div class="content-wrapper">

  <section class="content-header">
    <h1>📊 Data Nilai <?= $program ? "($program)" : "Siswa"; ?></h1>
  </section>

  <section class="content">
    <form method="GET" class="search-box">
        <input type="hidden" name="program" value="<?= htmlspecialchars($program); ?>">
        <input 
            type="text" 
            name="nama_siswa" 
            placeholder="Cari Nama Siswa..."
            value="<?= htmlspecialchars($nama_siswa); ?>"
        >
        <button type="submit">Cari</button>
    </form>

    <!-- TABLE -->
    <div class="card-minimal">
      <div class="table-responsive">
        <table class="table table-hover table-bordered">
          <thead>
            <tr>
              <th>No</th>
              <th>Nama Siswa</th>
              <th>Kelas</th>
              <th>Program</th>
              <th>Mata Pelajaran</th>
              <th>Nilai</th>
            </tr>
          </thead>
          <tbody>
            <?php 
            if(mysqli_num_rows($query) > 0){
                $no = 1;
                while($row = mysqli_fetch_assoc($query)){ ?>
                <tr>
                  <td class="center"><?= $no++; ?></td>
                  <td><?= $row['nama_siswa']; ?></td>
                  <td class="center"><?= $row['kelas']; ?></td>
                  <td class="center"><?= $row['program_kelas']; ?></td>
                  <td><?= $row['nama_mapel']; ?></td>
                  <td class="center"><?= $row['nilai']; ?></td>
                </tr>
            <?php } } else { ?>
                <tr>
                  <td colspan="6" class="center text-muted">
                    Data nilai tidak ditemukan
                  </td>
                </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </div>

  </section>
</div>

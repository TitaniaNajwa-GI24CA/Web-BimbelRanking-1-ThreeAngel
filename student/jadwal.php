<?php
include "koneksi.php";

$program = isset($_GET['program']) ? $_GET['program'] : '';
$kelas   = isset($_GET['kelas']) ? $_GET['kelas'] : '';

$sql = "
SELECT 
  j.id_jadwal,
  j.program,
  j.hari,
  j.jam_mulai,
  j.jam_selesai,
  j.kelas,
  j.mapel,
  t.nama_tutor
FROM tbl_jadwal j
LEFT JOIN tbl_tutor t ON j.id_tutor = t.id_tutor
WHERE 1=1
";

if ($program != '') { 
    $sql .= " AND j.program = '".mysqli_real_escape_string($koneksi,$program)."'"; 
}
if ($kelas != '') { 
    $sql .= " AND j.kelas LIKE '%".mysqli_real_escape_string($koneksi,$kelas)."%'"; 
}

$sql .= " ORDER BY j.hari, j.jam_mulai ASC";

$query = mysqli_query($koneksi, $sql);
?>

<link rel="stylesheet" href="style.css">

<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid d-flex justify-content-between align-items-center">
      <h1>📅 Data Jadwal Bimbel</h1>
    </div>
  </section>

  <section class="content">
   <div class="container-fluid">
      <!-- TABLE CARD -->
      <div class="card-minimal">
        <div class="table-responsive">
          <table class="table table-hover table-bordered">
            <thead>
              <tr>
                <th>No</th>
                <th>Program</th>
                <th>Hari</th>
                <th>Jam</th>
                <th>Kelas</th>
                <th>Mapel</th>
                <th>Tutor</th>
              </tr>
            </thead>
            <tbody>
              <?php 
              if(mysqli_num_rows($query) > 0){
                  $no = 1;
                  while($row = mysqli_fetch_assoc($query)){ ?>
                  <tr>
                    <td class="center"><?= $no++; ?></td>
                    <td><?= $row['program']; ?></td>
                    <td class="center"><?= $row['hari']; ?></td>
                    <td class="center"><?= $row['jam_mulai']; ?> - <?= $row['jam_selesai']; ?></td>
                    <td class="center"><?= $row['kelas']; ?></td>
                    <td><?= $row['mapel']; ?></td>
                    <td><?= $row['nama_tutor']; ?></td>
                  </tr>
              <?php } } else { ?>
                  <tr>
                    <td colspan="7" class="center text-muted">Data jadwal tidak ditemukan</td>
                  </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </section>
</div>

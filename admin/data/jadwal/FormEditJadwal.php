<?php
include "../../koneksi.php";

$id = $_GET['id_jadwal'];
$q = mysqli_query($koneksi, "
    SELECT * FROM tbl_jadwal WHERE id_jadwal='$id'
");
$data = mysqli_fetch_assoc($q);
$tutor = mysqli_query($koneksi, "
    SELECT * FROM tbl_tutor ORDER BY nama_tutor
");
?>

<div class="modal-header modal-header-center border-0">
  <h5 class="modal-title">
    <i class="bi bi-pencil-square"></i> Edit Jadwal
  </h5>
  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<form action="data/jadwal/update_jadwal.php" method="POST">
<input type="hidden" name="id_jadwal" value="<?= $data['id_jadwal']; ?>">

<div class="modal-body">

  <div class="mb-3">
    <label class="form-label">Program</label>
    <select name="program" class="form-control" required>
      <?php
      $program = ['SD Reguler','SD Exclusive','SMP Reguler','SMA Reguler'];
      foreach($program as $p){
        $sel = ($data['program']==$p)?'selected':'';
        echo "<option $sel>$p</option>";
      }
      ?>
    </select>
  </div>

  <div class="mb-3">
    <label class="form-label">Hari</label>
    <select name="hari" class="form-control" required>
      <?php
      $hari = ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
      foreach($hari as $h){
        $sel = ($data['hari']==$h)?'selected':'';
        echo "<option $sel>$h</option>";
      }
      ?>
    </select>
  </div>

  <div class="row">
    <div class="col-md-6 mb-3">
      <label class="form-label">Jam Mulai</label>
      <input type="time" name="jam_mulai" class="form-control"
             value="<?= $data['jam_mulai']; ?>" required>
    </div>
    <div class="col-md-6 mb-3">
      <label class="form-label">Jam Selesai</label>
      <input type="time" name="jam_selesai" class="form-control"
             value="<?= $data['jam_selesai']; ?>" required>
    </div>
  </div>

  <div class="mb-3">
    <label class="form-label">Kelas</label>
    <input type="text" name="kelas" class="form-control"
           value="<?= $data['kelas']; ?>" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Mata Pelajaran</label>
    <input type="text" name="mapel" class="form-control"
           value="<?= $data['mapel']; ?>" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Tutor</label>
    <select name="id_tutor" class="form-control" required>
      <?php while($t = mysqli_fetch_assoc($tutor)){ ?>
        <option value="<?= $t['id_tutor']; ?>"
          <?= ($data['id_tutor']==$t['id_tutor']?'selected':''); ?>>
          <?= $t['nama_tutor']; ?>
        </option>
      <?php } ?>
    </select>
  </div>

</div>

<div class="modal-footer border-0">
  <button class="btn btn-soft w-100">
    <i class="bi bi-save"></i> Update
  </button>
</div>
</form>

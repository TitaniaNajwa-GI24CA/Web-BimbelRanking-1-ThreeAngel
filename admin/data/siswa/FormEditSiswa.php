<?php
include "../../koneksi.php";

$id = $_GET['id_siswa'];

$query = mysqli_query($koneksi, "SELECT * FROM tbl_siswa WHERE id_siswa='$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "<div class='p-4 text-center'>Data tidak ditemukan</div>";
    exit;
}
?>

<div class="modal-header modal-header-center border-0">
  <h5 class="modal-title">
    <i class="bi bi-pencil-square me-2"></i>
    Edit Siswa
  </h5>
  <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
</div>

<form action="data/siswa/update_siswa.php" method="POST">
  <div class="modal-body modal-glow">
    <input type="hidden" name="id_siswa" value="<?= $data['id_siswa']; ?>">

    <div class="mb-3">
      <label class="form-label">Nama Siswa</label>
      <input type="text"
             name="nama_siswa"
             class="form-control form-white"
             value="<?= htmlspecialchars($data['nama_siswa']); ?>"
             required>
    </div>

    <div class="mb-3">
      <label class="form-label">Program</label>
      <select name="program_kelas" class="form-control form-white" required>
        <?php
        $program = ['SD Reguler','SD Exclusive','SMP Reguler','SMA Reguler'];
        foreach ($program as $p) {
            $selected = ($data['program_kelas'] == $p) ? 'selected' : '';
            echo "<option value='$p' $selected>$p</option>";
        }
        ?>
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">Kelas</label>
      <input type="number"
             name="kelas"
             class="form-control form-white"
             value="<?= $data['kelas']; ?>"
             required>
    </div>

    <div class="mb-3">
      <label class="form-label">Nama Sekolah</label>
      <input type="text"
             name="sekolah"
             class="form-control form-white"
             value="<?= htmlspecialchars($data['sekolah']); ?>"
             required>
    </div>

    <div class="mb-3">
      <label class="form-label">Status</label>
      <select name="status" class="form-control form-white">
        <option value="Aktif" <?= ($data['status']=='Aktif')?'selected':''; ?>>Aktif</option>
        <option value="Non Aktif" <?= ($data['status']=='Non Aktif')?'selected':''; ?>>Non Aktif</option>
      </select>
    </div>

  </div>

  <div class="modal-footer modal-footer-center border-0">
    <button type="submit" class="btn btn-soft w-100">
      <i class="bi bi-save-fill me-1"></i> Update
    </button>
  </div>
</form>

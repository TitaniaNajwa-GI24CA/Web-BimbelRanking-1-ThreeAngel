<?php
include "../../koneksi.php";

$id = $_GET['id_tutor'];
$query = mysqli_query($koneksi, "SELECT * FROM tbl_tutor WHERE id_tutor='$id'");
$data = mysqli_fetch_assoc($query);
?>

<div class="modal-header modal-header-center border-0">
  <h5 class="modal-title">
    <i class="bi bi-pencil-square"></i> Edit Tutor
  </h5>
  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<form action="data/tutor/update_tutor.php" method="POST">
  <div class="modal-body">

    <!-- ID Tutor (hidden) -->
    <input type="hidden" name="id_tutor" value="<?= $data['id_tutor']; ?>">

    <div class="mb-3">
      <label class="form-label">Nama Tutor</label>
      <input type="text" name="nama_tutor"
             class="form-control"
             value="<?= $data['nama_tutor']; ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">No. Telepon</label>
      <input type="text" name="telp"
             class="form-control"
             value="<?= $data['telp']; ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Alamat</label>
      <textarea name="alamat" class="form-control" rows="3" required><?= $data['alamat']; ?></textarea>
    </div>

  </div>

  <div class="modal-footer border-0">
    <button type="submit" class="btn btn-soft w-100">
      <i class="bi bi-save"></i> Update Tutor
    </button>
  </div>
</form>

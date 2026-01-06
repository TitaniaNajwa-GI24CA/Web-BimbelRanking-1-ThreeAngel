<?php
include "../../koneksi.php";

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if($id <= 0){
    echo "<p class='text-center text-danger'>ID pendaftar tidak valid.</p>";
    exit;
}

$sql = "SELECT * FROM tbl_pendaftaran WHERE id_pendaftaran = $id";
$query = mysqli_query($koneksi, $sql);

if(mysqli_num_rows($query) == 0){
    echo "<p class='text-center text-danger'>Data tidak ditemukan.</p>";
    exit;
}

$row = mysqli_fetch_assoc($query);
?>

<div class="modal-header modal-header-center">
  <h5 class="modal-title"><i class="bi bi-pencil-square"></i> Edit Pendaftar</h5>
  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<form action="data/pendaftar/update_pendaftar.php" method="POST">
<div class="modal-body modal-glow">
  <input type="hidden" name="menu" value="pendaftar">
  <input type="hidden" name="id_pendaftaran" value="<?= $row['id_pendaftaran']; ?>">

  <div class="mb-3">
    <label class="form-label">Nama Lengkap</label>
    <input type="text" name="nama_lengkap" class="form-control" required
           value="<?= htmlspecialchars($row['nama_lengkap']); ?>">
  </div>

  <div class="mb-3">
    <label class="form-label">Program</label>
    <select name="program" class="form-control" required>
      <?php
      $list = ['SD Reguler','SD Exclusive','SMP Reguler','SMA Reguler'];
      foreach($list as $p){
          $sel = ($row['program']==$p)?'selected':'';
          echo "<option value='$p' $sel>$p</option>";
      }
      ?>
    </select>
  </div>

  <div class="mb-3">
    <label class="form-label">Kelas</label>
    <input type="text" name="kelas" class="form-control" required
           value="<?= htmlspecialchars($row['kelas']); ?>">
  </div>

  <div class="mb-3">
    <label class="form-label">Sekolah</label>
    <input type="text" name="sekolah" class="form-control" required
           value="<?= htmlspecialchars($row['sekolah']); ?>">
  </div>

  <div class="mb-3">
    <label class="form-label">No WA</label>
    <input type="text" name="no_wa" class="form-control" required
           value="<?= htmlspecialchars($row['no_wa']); ?>">
  </div>

  <div class="mb-3">
    <label class="form-label">Alamat</label>
    <input type="text" name="alamat" class="form-control" value="<?= htmlspecialchars($row['alamat']); ?>">
  </div>

  <div class="mb-3">
    <label class="form-label">Biaya</label>
    <input type="number" name="harga" class="form-control" required
           value="<?= htmlspecialchars($row['harga']); ?>">
  </div>

  <div class="mb-3">
    <label class="form-label">Tanggal Daftar</label>
    <input type="date" name="tanggal_daftar" class="form-control" required
           value="<?= date('Y-m-d', strtotime($row['tanggal_daftar'])); ?>">
  </div>

  <div class="modal-footer">
    <button type="submit" class="btn btn-soft w-100">
      <i class="bi bi-save-fill me-1"></i> Update
    </button>
  </div>
</div>
</form>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.getElementById('formEditPendaftar').addEventListener('submit', function(e){
    e.preventDefault();

    const formData = new FormData(this);

    fetch('data/pendaftar/update_pendaftar.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if(data.status === 'success'){
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: data.message,
                timer: 1500,
                showConfirmButton: false
            }).then(() => {
                const modal = bootstrap.Modal.getInstance(document.getElementById('modalEdit'));
                modal.hide();
                location.reload();
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: data.message
            });
        }
    })
    .catch(err => {
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: 'Terjadi kesalahan pada server.'
        });
        console.log(err);
    });
});
</script>

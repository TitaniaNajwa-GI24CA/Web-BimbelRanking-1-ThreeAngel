<?php
include "../../koneksi.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_tutor   = mysqli_real_escape_string($koneksi, $_POST['id_tutor']);
    $nama_tutor = mysqli_real_escape_string($koneksi, $_POST['nama_tutor']);
    $telp       = mysqli_real_escape_string($koneksi, $_POST['telp']);
    $alamat     = mysqli_real_escape_string($koneksi, $_POST['alamat']);

    $cek = mysqli_query($koneksi, "SELECT id_tutor FROM tbl_tutor WHERE id_tutor='$id_tutor'");
    if (mysqli_num_rows($cek) > 0) {
        $error = "ID Tutor sudah terdaftar!";
    } else {

        $sql = "INSERT INTO tbl_tutor (id_tutor, nama_tutor, telp, alamat)
                VALUES ('$id_tutor','$nama_tutor','$telp','$alamat')";
        $query = mysqli_query($koneksi, $sql);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Simpan Tutor</title>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<?php if (isset($error)) { ?>
<script>
Swal.fire({
    icon: 'warning',
    title: 'Gagal!',
    text: '<?= $error; ?>',
    confirmButtonColor: '#ef4444'
}).then(() => {
    history.back();
});
</script>

<?php } elseif ($query) { ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Berhasil!',
    text: 'Data tutor berhasil disimpan',
    confirmButtonColor: '#0d6efd'
}).then(() => {
    window.location.href = "../../dashboard.php?menu=tutor";
});
</script>

<?php } else { ?>
<script>
Swal.fire({
    icon: 'error',
    title: 'Error!',
    text: 'Terjadi kesalahan saat menyimpan data',
    confirmButtonColor: '#ef4444'
}).then(() => {
    history.back();
});
</script>
<?php } ?>

</body>
</html>

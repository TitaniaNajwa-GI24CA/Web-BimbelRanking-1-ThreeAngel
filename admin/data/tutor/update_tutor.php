<?php
include "../../koneksi.php";

$id     = $_POST['id_tutor'];
$nama   = $_POST['nama_tutor'];
$telp   = $_POST['telp'];
$alamat = $_POST['alamat'];

$update = mysqli_query($koneksi, "
    UPDATE tbl_tutor SET
        nama_tutor = '$nama',
        telp       = '$telp',
        alamat     = '$alamat'
    WHERE id_tutor = '$id'
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Update Tutor</title>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<?php if($update){ ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Berhasil!',
    text: 'Data tutor berhasil diperbarui',
    confirmButtonColor: '#0d6efd'
}).then(() => {
    window.location.href = '../../dashboard.php?menu=tutor';
});
</script>
<?php } else { ?>
<script>
Swal.fire({
    icon: 'error',
    title: 'Gagal!',
    text: 'Data tutor gagal diperbarui',
    confirmButtonColor: '#dc3545'
}).then(() => {
    window.history.back();
});
</script>
<?php } ?>

</body>
</html>

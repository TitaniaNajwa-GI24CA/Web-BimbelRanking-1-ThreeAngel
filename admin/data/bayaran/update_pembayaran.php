<?php
include "../../koneksi.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $id_pembayaran     = mysqli_real_escape_string($koneksi, $_POST['id_pembayaran']);
    $id_siswa          = mysqli_real_escape_string($koneksi, $_POST['id_siswa']);
    $id_program        = mysqli_real_escape_string($koneksi, $_POST['id_program']);
    $bulan             = mysqli_real_escape_string($koneksi, $_POST['bulan']);
    $status_pembayaran = mysqli_real_escape_string($koneksi, $_POST['status_pembayaran']);

    $sql = "
        UPDATE tbl_pembayaran SET
            id_siswa = '$id_siswa',
            id_program = '$id_program',
            bulan = '$bulan',
            status_pembayaran = '$status_pembayaran'
        WHERE id_pembayaran = '$id_pembayaran'
    ";

    $update = mysqli_query($koneksi, $sql);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Update Pembayaran</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<script>
<?php if(isset($update) && $update){ ?>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil 🎉',
        text: 'Data pembayaran berhasil diperbarui',
        confirmButtonColor: '#5a8cff'
    }).then(() => {
        window.location.href = '../../dashboard.php?menu=bayaran';
    });
<?php } else { ?>
    Swal.fire({
        icon: 'error',
        title: 'Gagal 😥',
        text: 'Data pembayaran gagal diperbarui',
        confirmButtonColor: '#ef4444'
    }).then(() => {
        window.history.back();
    });
<?php } ?>
</script>

</body>
</html>

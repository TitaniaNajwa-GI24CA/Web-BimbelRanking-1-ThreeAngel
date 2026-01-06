<?php
include "../../koneksi.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id_siswa      = mysqli_real_escape_string($koneksi, $_POST['id_siswa']);
    $nama_siswa    = mysqli_real_escape_string($koneksi, $_POST['nama_siswa']);
    $program_kelas = mysqli_real_escape_string($koneksi, $_POST['program_kelas']);
    $kelas         = mysqli_real_escape_string($koneksi, $_POST['kelas']);
    $sekolah       = mysqli_real_escape_string($koneksi, $_POST['sekolah']);
    $status        = mysqli_real_escape_string($koneksi, $_POST['status']);

    $sql = "UPDATE tbl_siswa SET
                nama_siswa     = '$nama_siswa',
                program_kelas  = '$program_kelas',
                kelas          = '$kelas',
                sekolah        = '$sekolah',
                status         = '$status'
            WHERE id_siswa = '$id_siswa'";

    $query = mysqli_query($koneksi, $sql);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Update Siswa</title>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<?php if ($query) { ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Berhasil!',
    text: 'Data siswa berhasil diperbarui',
    confirmButtonColor: '#5a8cff'
}).then(() => {
    window.location.href = "../../dashboard.php?menu=siswa";
});
</script>

<?php } else { ?>
<script>
Swal.fire({
    icon: 'error',
    title: 'Gagal!',
    text: 'Data siswa gagal diperbarui',
    confirmButtonColor: '#e74c3c'
}).then(() => {
    history.back();
});
</script>
<?php } ?>

</body>
</html>

<?php
include "../../koneksi.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $id      = isset($_POST['id_pendaftaran']) ? intval($_POST['id_pendaftaran']) : 0;
    $nama    = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $program = mysqli_real_escape_string($koneksi, $_POST['program']);
    $kelas   = mysqli_real_escape_string($koneksi, $_POST['kelas']);
    $sekolah = mysqli_real_escape_string($koneksi, $_POST['sekolah']);
    $no_wa   = mysqli_real_escape_string($koneksi, $_POST['no_wa']);
    $alamat  = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $harga   = intval($_POST['harga']);
    $tgl     = mysqli_real_escape_string($koneksi, $_POST['tanggal_daftar']);

    if ($id <= 0) {
        $status = "error";
    } else {
        $sql = "UPDATE tbl_pendaftaran SET
                    nama_lengkap   = '$nama',
                    program        = '$program',
                    kelas          = '$kelas',
                    sekolah        = '$sekolah',
                    no_wa          = '$no_wa',
                    alamat         = '$alamat',
                    harga          = '$harga',
                    tanggal_daftar = '$tgl'
                WHERE id_pendaftaran = '$id'";

        $query = mysqli_query($koneksi, $sql);
        $status = $query ? "success" : "error";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Update Pendaftaran</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<script>
<?php if ($status == "success") { ?>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil 🎉',
        text: 'Data pendaftar berhasil diperbarui',
        confirmButtonColor: '#5a8cff'
    }).then(() => {
        window.location.href = '../../dashboard.php?menu=pendaftar';
    });
<?php } else { ?>
    Swal.fire({
        icon: 'error',
        title: 'Gagal 😥',
        text: 'Data pendaftar gagal diperbarui',
        confirmButtonColor: '#ef4444'
    }).then(() => {
        window.history.back();
    });
<?php } ?>
</script>

</body>
</html>

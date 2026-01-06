<?php
ob_start();
include "../../koneksi.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama    = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $kelas   = mysqli_real_escape_string($koneksi, $_POST['kelas']);
    $program = mysqli_real_escape_string($koneksi, $_POST['program']);
    $sekolah   = mysqli_real_escape_string($koneksi, $_POST['sekolah']);
    $wa      = mysqli_real_escape_string($koneksi, $_POST['no_wa']);
    $harga   = str_replace(['Rp','.', ' '], '', $_POST['harga']);
    $alamat  = mysqli_real_escape_string($koneksi, $_POST['alamat']);

    $sql = "INSERT INTO tbl_pendaftaran 
            (nama_lengkap, kelas, program, sekolah, no_wa, harga, alamat, tanggal_daftar)
            VALUES 
            ('$nama','$kelas', '$program', '$sekolah','$wa','$harga','$alamat',NOW())";

    $query = mysqli_query($koneksi, $sql);

    if ($query) {
        $status = "success";
        $msg = "Data pendaftar berhasil disimpan";
    } else {
        $status = "error";
        $msg = "Gagal menyimpan data: " . mysqli_error($koneksi);
    }

} else {
    $status = "error";
    $msg = "Akses tidak valid";
}

ob_end_flush();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Simpan Pendaftar</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<script>
Swal.fire({
    icon: '<?= $status ?>',
    title: '<?= $status === "success" ? "Berhasil" : "Gagal" ?>',
    text: '<?= $msg ?>',
    confirmButtonColor: '#0d6efd'
}).then(() => {
    window.location.href = "../../dashboard.php?menu=pendaftar";
});
</script>

</body>
</html>

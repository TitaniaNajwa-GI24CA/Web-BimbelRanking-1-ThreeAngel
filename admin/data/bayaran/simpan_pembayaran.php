<?php
include "../../koneksi.php";

$id_siswa          = isset($_POST['id_siswa']) ? $_POST['id_siswa'] : '';
$id_program        = isset($_POST['id_program']) ? $_POST['id_program'] : '';
$bulan             = isset($_POST['bulan']) ? $_POST['bulan'] : '';
$status_pembayaran = isset($_POST['status_pembayaran']) ? $_POST['status_pembayaran'] : '';

if($id_siswa=='' || $id_program=='' || $bulan=='' || $status_pembayaran==''){
    $status = "warning";
    $title  = "Data belum lengkap";
    $text   = "Mohon lengkapi semua field";
}else{

    $simpan = mysqli_query($koneksi,"
        INSERT INTO tbl_pembayaran
        (id_siswa,id_program,bulan,status_pembayaran,tanggal_pembayaran)
        VALUES
        ('$id_siswa','$id_program','$bulan','$status_pembayaran',CURDATE())
    ");

    if($simpan){
        $status = "success";
        $title  = "Berhasil!";
        $text   = "Data pembayaran berhasil disimpan";
    }else{
        $status = "error";
        $title  = "Gagal!";
        $text   = "Terjadi kesalahan saat menyimpan data";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Simpan Pembayaran</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<script>
Swal.fire({
    icon: '<?= $status ?>',
    title: '<?= $title ?>',
    text: '<?= $text ?>',
    confirmButtonColor: '#5a8cff'
}).then(function(){
    <?php if($status == 'success'){ ?>
        window.location = '../../dashboard.php?menu=bayaran';
    <?php } else { ?>
        history.back();
    <?php } ?>
});
</script>

</body>
</html>

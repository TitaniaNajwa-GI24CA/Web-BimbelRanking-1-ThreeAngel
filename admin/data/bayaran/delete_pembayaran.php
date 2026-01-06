<?php
include "../../koneksi.php";

$id = isset($_GET['id']) ? $_GET['id'] : '';

if($id == ''){
    $status = "warning";
    $title  = "ID Tidak Ditemukan";
    $text   = "Data pembayaran tidak valid";
}else{

    $hapus = mysqli_query($koneksi, "
        DELETE FROM tbl_pembayaran 
        WHERE id_pembayaran = '$id'
    ");

    if($hapus){
        $status = "success";
        $title  = "Berhasil!";
        $text   = "Data pembayaran berhasil dihapus";
    }else{
        $status = "error";
        $title  = "Gagal!";
        $text   = "Data pembayaran gagal dihapus";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Hapus Pembayaran</title>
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
    window.location = '../../dashboard.php?menu=bayaran';
});
</script>

</body>
</html>

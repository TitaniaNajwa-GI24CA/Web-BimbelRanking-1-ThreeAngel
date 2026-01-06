<?php
include "../../koneksi.php";

if(isset($_GET['id']) && !empty($_GET['id'])){
    $id_jadwal = $_GET['id'];
    
    $delete = mysqli_query($koneksi, "DELETE FROM tbl_jadwal WHERE id_jadwal='$id_jadwal'");

    if($delete && mysqli_affected_rows($koneksi) > 0){
        $success = true;
    } else {
        $success = false;
        $error_msg = mysqli_error($koneksi);
    }

} else {
    $success = false;
    $error_msg = "ID kosong";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Hapus Jadwal</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<script>
<?php if($success){ ?>
Swal.fire({
    icon: 'success',
    title: 'Berhasil!',
    text: 'Data jadwal telah dihapus.',
    confirmButtonText: 'OK'
}).then(() => {
    window.location.href = '../../dashboard.php?menu=jadwal';
});
<?php } else { ?>
Swal.fire({
    icon: 'error',
    title: 'Gagal!',
    text: 'Data jadwal gagal dihapus. <?php echo addslashes($error_msg); ?>',
    confirmButtonText: 'OK'
}).then(() => {
    window.location.href = '../../dashboard.php?menu=jadwal';
});
<?php } ?>
</script>
</body>
</html>

<?php
include "../../koneksi.php";

if(isset($_GET['id']) && !empty($_GET['id'])){
    $id_tutor = $_GET['id'];
    
    $delete = mysqli_query($koneksi, "DELETE FROM tbl_tutor WHERE id_tutor='$id_tutor'");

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
    <title>Hapus Tutor</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<script>
<?php if($success){ ?>
Swal.fire({
    icon: 'success',
    title: 'Berhasil!',
    text: 'Data tutor telah dihapus.',
    confirmButtonText: 'OK'
}).then(() => {
    window.location.href = '../../dashboard.php?menu=tutor';
});
<?php } else { ?>
Swal.fire({
    icon: 'error',
    title: 'Gagal!',
    text: 'Data tutor gagal dihapus. <?php echo addslashes($error_msg); ?>',
    confirmButtonText: 'OK'
}).then(() => {
    window.location.href = '../../dashboard.php?menu=tutor';
});
<?php } ?>
</script>
</body>
</html>

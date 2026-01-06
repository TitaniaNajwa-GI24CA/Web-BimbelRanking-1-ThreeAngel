<?php
ob_start();
include "../../koneksi.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $status = "error";
    $msg = "ID tidak valid";
} else {

    $id = intval($_GET['id']);

    $hapus = mysqli_query(
        $koneksi,
        "DELETE FROM tbl_pendaftaran WHERE id_pendaftaran = $id"
    );

    if ($hapus) {
        $status = "success";
        $msg = "Data pendaftar berhasil dihapus";
    } else {
        $status = "error";
        $msg = "Gagal menghapus data";
    }
}
ob_end_flush();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Delete Pendaftar</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<script>
Swal.fire({
    icon: '<?= $status ?>',
    title: '<?= $status == "success" ? "Berhasil" : "Gagal" ?>',
    text: '<?= $msg ?>',
    confirmButtonColor: '#0d6efd'
}).then(() => {
    window.location.href = "../../dashboard.php?menu=pendaftar";
});
</script>

</body>
</html>

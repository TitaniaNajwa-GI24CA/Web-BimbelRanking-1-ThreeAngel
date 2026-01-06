<?php
include "../../koneksi.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $id_jadwal   = $_POST['id_jadwal'];
    $program     = $_POST['program'];
    $hari        = $_POST['hari'];
    $jam_mulai   = $_POST['jam_mulai'];
    $jam_selesai = $_POST['jam_selesai'];
    $kelas       = $_POST['kelas'];
    $mapel       = $_POST['mapel'];
    $id_tutor    = $_POST['id_tutor'];

    $sql = "UPDATE tbl_jadwal SET
                program     = '$program',
                hari        = '$hari',
                jam_mulai   = '$jam_mulai',
                jam_selesai = '$jam_selesai',
                kelas       = '$kelas',
                mapel       = '$mapel',
                id_tutor    = '$id_tutor'
            WHERE id_jadwal = '$id_jadwal'";

    $update = mysqli_query($koneksi, $sql);

    if ($update) {
        $icon  = "success";
        $title = "Berhasil!";
        $text  = "Data jadwal berhasil diperbarui.";
    } else {
        $icon  = "error";
        $title = "Gagal!";
        $text  = "Data jadwal gagal diperbarui.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Update Jadwal</title>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<script>
Swal.fire({
    icon: '<?= $icon ?>',
    title: '<?= $title ?>',
    text: '<?= $text ?>',
    confirmButtonColor: '#0d6efd'
}).then(() => {
    window.location.href = "../../dashboard.php?menu=jadwal";
});
</script>

</body>
</html>

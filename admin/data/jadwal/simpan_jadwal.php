<?php
include "../../koneksi.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $program     = $_POST['program'];
    $hari        = $_POST['hari'];
    $jam_mulai   = $_POST['jam_mulai'];
    $jam_selesai = $_POST['jam_selesai'];
    $kelas       = $_POST['kelas'];
    $mapel       = $_POST['mapel'];
    $id_tutor    = $_POST['id_tutor'];

    $sql = "INSERT INTO tbl_jadwal 
            (program, hari, jam_mulai, jam_selesai, kelas, mapel, id_tutor)
            VALUES
            ('$program','$hari','$jam_mulai','$jam_selesai','$kelas','$mapel','$id_tutor')";

    $simpan = mysqli_query($koneksi, $sql);

    if ($simpan) {
        $status = "success";
        $judul  = "Berhasil!";
        $pesan  = "Jadwal berhasil ditambahkan.";
    } else {
        $status = "error";
        $judul  = "Gagal!";
        $pesan  = "Data jadwal gagal disimpan.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Simpan Jadwal</title>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<script>
Swal.fire({
    icon: '<?= $status ?>',
    title: '<?= $judul ?>',
    text: '<?= $pesan ?>',
    confirmButtonColor: '#0d6efd'
}).then(() => {
    window.location.href = "../../dashboard.php?menu=jadwal";
});
</script>

</body>
</html>

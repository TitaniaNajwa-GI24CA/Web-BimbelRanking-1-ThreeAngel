<?php
session_start();
include "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Sanitasi
    $nama    = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $kelas   = mysqli_real_escape_string($koneksi, $_POST['kls']);
    $sekolah = mysqli_real_escape_string($koneksi, $_POST['sekolah']);
    $wa      = mysqli_real_escape_string($koneksi, $_POST['wa']);
    $program = mysqli_real_escape_string($koneksi, $_POST['kelas']);
    $harga   = mysqli_real_escape_string($koneksi, $_POST['harga']);
    $alamat  = mysqli_real_escape_string($koneksi, $_POST['alamat']);

    // Simpan ke database
    $sql = "INSERT INTO tbl_pendaftaran 
            (nama_lengkap, kelas, sekolah, no_wa, program, harga, alamat, tanggal_daftar)
            VALUES
            ('$nama','$kelas','$sekolah','$wa','$program','$harga','$alamat',NOW())";

    $simpan = mysqli_query($koneksi, $sql);

    if ($simpan) {

        // Simpan data ke SESSION untuk PDF
        $_SESSION['pendaftaran'] = [
            'nama'    => $nama,
            'kelas'   => $kelas,
            'sekolah' => $sekolah,
            'wa'      => $wa,
            'program' => $program,
            'harga'   => $harga,
            'alamat'  => $alamat
        ];

        // Redirect ke PDF
        header("Location: cetak_pendaftaran.php");
        exit;

    } else {
        $_SESSION['error'] = "Gagal menyimpan data!";
        header("Location: form_pendaftaran.php");
        exit;
    }
}

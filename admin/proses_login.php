<?php
session_start();
include "koneksi.php";

$email    = $_POST['email'];
$password = $_POST['password'];

$sql = mysqli_query($koneksi,
    "SELECT * FROM tbl_login WHERE email='$email' AND password='$password'"
);

if(mysqli_num_rows($sql) > 0){
    $data = mysqli_fetch_assoc($sql);

    $_SESSION['status_login'] = true;
    $_SESSION['nama']   = $data['nama'];
    $_SESSION['posisi'] = $data['posisi'];

    echo json_encode([
        'status' => 'success',
        'nama'   => $data['nama'],
        'posisi' => $data['posisi']
    ]);
} else {
    echo json_encode([
        'status' => 'error'
    ]);
}

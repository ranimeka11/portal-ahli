<?php
session_start();

if(
    !isset($_SESSION['login']) ||
    $_SESSION['role'] != 'admin'
){
    die("Akses ditolak");
}

include 'config/koneksi.php';

mysqli_query($koneksi, "DELETE FROM tenaga_ahli");
mysqli_query($koneksi, "DELETE FROM pendidikan");
mysqli_query($koneksi, "DELETE FROM sertifikasi");
mysqli_query($koneksi, "DELETE FROM pengalaman_kerja");
mysqli_query($koneksi, "DELETE FROM referensi");
mysqli_query($koneksi, "DELETE FROM activity_log");

header("Location: index.php?reset=success");
exit;
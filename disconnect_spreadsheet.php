<?php
session_start();

if(
    !isset($_SESSION['login']) ||
    $_SESSION['role'] != 'admin'
){
    die("Akses ditolak");
}

include 'config/koneksi.php';

mysqli_query($koneksi, "

    UPDATE settings
    SET
        spreadsheet_id = '',
        auto_sync = 0

");

header("Location: index.php");
exit;
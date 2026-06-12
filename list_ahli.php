<?php
session_start();

if(
    !isset($_SESSION['login']) ||
    $_SESSION['role'] != 'admin'
){
    die("Akses ditolak");
}

include 'config/koneksi.php';

// =========================
// SEARCH & FILTER
// =========================

$search = mysqli_real_escape_string(
    $koneksi,
    $_GET['search'] ?? ''
);

$status = mysqli_real_escape_string(
    $koneksi,
    $_GET['status'] ?? ''
);

$where = "WHERE 1=1";

if(!empty($search)){

    $where .= "
        AND (
            nama LIKE '%$search%'
            OR jabatan LIKE '%$search%'
            OR email LIKE '%$search%'
            OR id_pekerja LIKE '%$search%'
        )
    ";
}

if(!empty($status)){

    $where .= "
        AND status_pegawai='$status'
    ";
}

$query = "

    SELECT *
    FROM tenaga_ahli

    $where

    ORDER BY id DESC

";

$result = mysqli_query($koneksi, $query);

?>
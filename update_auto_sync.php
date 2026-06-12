<?php
session_start();

if(
    !isset($_SESSION['login']) ||
    $_SESSION['role'] != 'admin'
){
    die("Akses ditolak");
}

include 'config/koneksi.php';

if (isset($_POST['status'])) {
    $status = intval($_POST['status']);
    $id_ahli = mysqli_real_escape_string($koneksi, $_POST['id_ahli']);

    // Update ke table user/ahli lu
    $query = "UPDATE ahli SET auto_sync = '$status' WHERE id_ahli = '$id_ahli'";
    
    if (mysqli_query($koneksi, $query)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false]);
    }
}
?>
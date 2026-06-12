<?php
session_start();

if(
    !isset($_SESSION['login']) ||
    $_SESSION['role'] != 'admin'
){
    die("Akses ditolak");
}

// toggle_autosync.php
include 'config/koneksi.php';
header('Content-Type: application/json');

if (isset($_POST['status'])) {
    $status = intval($_POST['status']);
    $query = mysqli_query($koneksi, "UPDATE settings SET auto_sync = '$status'");

    if ($query) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal update database']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Request tidak valid']);
}
exit;
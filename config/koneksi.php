<?php
// Pengaturan Database
$host     = "localhost";
$user     = "root";      // Username default XAMPP
$pass     = "";          // Password default XAMPP (kosong)
$db_name  = "db_portal_ahli"; // Sesuaikan sama nama database lo tadi

// Proses koneksi
$koneksi = mysqli_connect($host, $user, $pass, $db_name);

// Cek Koneksi
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Kalau mau tes, hapus tanda // di bawah ini:
// echo "Koneksi Berhasil, aseli!";
?>
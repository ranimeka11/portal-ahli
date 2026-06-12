<?php
session_start();

// Proteksi: Pastikan yang akses file ini emang orang yang udah login
if (!isset($_SESSION['login'])) {
    header("Location: landing.php");
    exit;
}

$action = $_GET['action'] ?? '';

if ($action === 'ke_user') {
    // 1. Amankan dulu status asli dia kalau dia adalah admin
    if ($_SESSION['role'] === 'admin') {
        $_SESSION['role_asli'] = 'admin'; // Penanda kalau dia admin asli
    }
    
    // 2. Ubah role aktifnya jadi user
    $_SESSION['role'] = 'user';
    
    // 3. Lempar ke halaman utama user mode
    header("Location: index.php"); 
    exit;

} elseif ($action === 'kembali_ke_admin') {
    // 1. Cek apakah dia emang punya role asli admin
    if (isset($_SESSION['role_asli']) && $_SESSION['role_asli'] === 'admin') {
        // 2. Kembalikan role aktifnya jadi admin
        $_SESSION['role'] = 'admin';
        
        // 3. Hapus penanda samaran biar bersih
        unset($_SESSION['role_asli']);
        
        // 4. Lempar balik ke index.php (Karena halaman admin lu ada di sini juga)
        header("Location: index.php"); // <--- DIUBAH KE SINI
        exit;
    }
}

// Kalau ada akses gak jelas, lempar ke landing
header("Location: landing.php");
exit;
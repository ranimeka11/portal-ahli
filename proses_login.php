<?php
session_start();
include 'config/koneksi.php'; // Hubungkan ke file koneksi database lu

// Set header biar responnya murni berformat JSON
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil data input dan bersihkan dari SQL Injection dasar
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $password = $_POST['password'];
    $mode = $_POST['mode']; // Menangkap value 'user' atau 'admin' dari UI

    // 1. Query langsung menembak ke tabel `admin_users` berdasarkan email
    $query = "SELECT * FROM admin_users WHERE email = '$email'";
    $result = mysqli_query($koneksi, $query);

    // 2. Verifikasi jika email tidak ditemukan di database
    if (mysqli_num_rows($result) === 0) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Email tidak terdaftar.'
        ]);
        exit;
    }

    // Ambil data user hasil query
    $row = mysqli_fetch_assoc($result);

    // 3. Validasi kesesuaian antara Role di database dengan Mode Akses yang dipilih di halaman login
    if ($row['role'] !== $mode) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Hak akses ditolak. Akun Anda tidak terdaftar sebagai ' . ucfirst($mode) . '.'
        ]);
        exit;
    }

    // 4. Verifikasi Password Bcrypt memakai fungsi password_verify()
    if (!password_verify($password, $row['password'])) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Kombinasi Email atau Password salah. Silakan periksa kembali.'
        ]);
        exit;
    }

    // 5. JIKA SEMUA VALIDASI LOLOS, SET SESSION USER
    $_SESSION['login']   = true;
    $_SESSION['id_user'] = $row['id'];
    $_SESSION['nama']    = $row['nama'];
    $_SESSION['email']   = $row['email'];
    $_SESSION['role']    = $row['role'];

    // Kirim sinyal sukses agar JavaScript mengalihkan halaman ke dashboard
    echo json_encode([
        'status' => 'success',
        'redirect' => 'index.php'
    ]);
    exit;
}
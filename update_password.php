<?php
session_start();

if(
    !isset($_SESSION['login']) ||
    $_SESSION['role'] != 'admin'
){
    die("Akses ditolak");
}

include 'config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // demo akun admin
    $adminEmail = "admin@portalpro.com";

    $oldPassword = $_POST['old_password'];
    $newPassword = $_POST['new_password'];

    // password default demo
    $currentPassword = "123";

    // validasi password lama
    if ($oldPassword !== $currentPassword) {

        echo "
        <script>
            alert('Password lama salah!');
            window.location.href='index.php?page=pengaturan';
        </script>
        ";

        exit;
    }

    // SIMPAN PASSWORD BARU KE DATABASE
    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

    mysqli_query($koneksi, "
        UPDATE settings
        SET admin_password='$hashedPassword'
        LIMIT 1
    ");

    echo "
    <script>
        alert('Password berhasil diperbarui!');
        window.location.href='index.php?page=pengaturan';
    </script>
    ";
}
?>
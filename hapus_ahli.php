<?php

session_start();

if(
    !isset($_SESSION['login']) ||
    $_SESSION['role'] != 'admin'
){
    header("Location: landing.php");
    exit;
}

include 'config/koneksi.php';

if(isset($_GET['id'])){

    $id = mysqli_real_escape_string($koneksi, $_GET['id']);

    // AMBIL NAMA
    $data = mysqli_fetch_assoc(mysqli_query($koneksi, "
        SELECT nama
        FROM tenaga_ahli
        WHERE id='$id'
    "));

    $nama = $data['nama'];

    // =========================
    // AMBIL FOTO
    // =========================

    $q = mysqli_query($koneksi, "
        SELECT file_foto 
        FROM tenaga_ahli 
        WHERE id='$id'
    ");

    $data = mysqli_fetch_assoc($q);

    // hapus file foto kalau ada
    if(!empty($data['file_foto'])){

        $path = "uploads/foto/" . $data['file_foto'];

        if(file_exists($path)){
            unlink($path);
        }

    }

    // =========================
    // HAPUS FILE IJAZAH
    // =========================

    $qijz = mysqli_query($koneksi, "
        SELECT ijazah_file 
        FROM pendidikan 
        WHERE id_ahli='$id'
    ");

    while($dijz = mysqli_fetch_assoc($qijz)){

        if(!empty($dijz['ijazah_file'])){

            $path = "uploads/ijazah/" . $dijz['ijazah_file'];

            if(file_exists($path)){
                unlink($path);
            }

        }

    }

    // =========================
    // HAPUS FILE SERTIFIKAT
    // =========================

    $qsrt = mysqli_query($koneksi, "
        SELECT file_sertifikat 
        FROM sertifikasi 
        WHERE id_ahli='$id'
    ");

    while($dsrt = mysqli_fetch_assoc($qsrt)){

        if(!empty($dsrt['file_sertifikat'])){

            $path = "uploads/sertifikasi/" . $dsrt['file_sertifikat'];

            if(file_exists($path)){
                unlink($path);
            }

        }

    }

    // =========================
    // HAPUS FILE REFERENSI
    // =========================

    $qref = mysqli_query($koneksi, "
        SELECT file_referensi 
        FROM referensi 
        WHERE id_ahli='$id'
    ");

    while($dref = mysqli_fetch_assoc($qref)){

        if(!empty($dref['file_referensi'])){

            $path = "uploads/referensi/" . $dref['file_referensi'];

            if(file_exists($path)){
                unlink($path);
            }

        }

    }

    // =========================
    // HAPUS RELASI
    // =========================

    mysqli_query($koneksi, "
        DELETE FROM pendidikan 
        WHERE id_ahli='$id'
    ");

    mysqli_query($koneksi, "
        DELETE FROM sertifikasi 
        WHERE id_ahli='$id'
    ");

    mysqli_query($koneksi, "
        DELETE FROM pengalaman_kerja 
        WHERE id_ahli='$id'
    ");

    mysqli_query($koneksi, "
        DELETE FROM referensi 
        WHERE id_ahli='$id'
    ");

    // =========================
    // HAPUS DATA UTAMA
    // =========================

    mysqli_query($koneksi, "
        DELETE FROM tenaga_ahli 
        WHERE id='$id'
    ");

    // ACTIVITY LOG
    mysqli_query($koneksi, "
    INSERT INTO activity_log (aktivitas)
    VALUES (
        'Menghapus tenaga ahli: $nama'
    )
    ");

    file_get_contents("http://localhost/portal-ahli/sync_sheet.php");

    header("Location: index.php?hapus=sukses");
    exit;

}

?>
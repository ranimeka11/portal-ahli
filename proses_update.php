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
$max_size = 5 * 1024 * 1024; // 5MB

$allowed_image = ['jpg', 'jpeg', 'png', 'webp'];
$allowed_docs = ['pdf', 'jpg', 'jpeg', 'png'];

if(isset($_POST['update'])){

    $id = mysqli_real_escape_string($koneksi, $_POST['id']);

    // =========================
    // DATA UTAMA
    // =========================

    $id_pekerja = mysqli_real_escape_string($koneksi, $_POST['id_pekerja']);
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $keahlian = mysqli_real_escape_string($koneksi, $_POST['keahlian']);
    $status_pegawai = mysqli_real_escape_string($koneksi, $_POST['status_pegawai']);
    $ttl = mysqli_real_escape_string($koneksi, $_POST['ttl']);
    $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
        if(
        !empty($no_hp) &&
        !preg_match('/^[0-9+]+$/', $no_hp)
    ){
        die("Nomor HP hanya boleh angka");
    }

    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
        if(
        !empty($email) &&
        !filter_var($email, FILTER_VALIDATE_EMAIL)
    ){
        die("Format email tidak valid");
    }

    $npwp = mysqli_real_escape_string($koneksi, $_POST['npwp']);
    $nik = mysqli_real_escape_string($koneksi, $_POST['nik']);
    $alamat_lengkap = mysqli_real_escape_string($koneksi, $_POST['alamat_lengkap']);

    // =========================
    // UPLOAD FOTO
    // =========================

    $foto_name = $_POST['old_file_foto'] ?? '';

    if($_FILES['file_foto']['error'] === UPLOAD_ERR_INI_SIZE){
    die("Ukuran file melebihi batas server");
    }

    if (
        !empty($_FILES['file_foto']['name']) &&
        $_FILES['file_foto']['error'] === UPLOAD_ERR_OK
    ){

        if($_FILES['file_foto']['size'] > $max_size){
            die("Ukuran foto maksimal 5MB");
        }

        // hapus file lama
        if(
            !empty($foto_name) &&
            file_exists("uploads/foto/" . $foto_name)
        ){
            unlink("uploads/foto/" . $foto_name);
        }

        // generate nama file baru
        $ext = pathinfo(
            $_FILES['file_foto']['name'],
            PATHINFO_EXTENSION
        );

        if(!in_array(strtolower($ext), $allowed_image)){
            die("Format foto tidak didukung");
        }

        $foto_name =
            "FOTO-" .
            $id_pekerja . "-" .
            time() .
            "." . $ext;

        // upload file baru
        move_uploaded_file(

            $_FILES['file_foto']['tmp_name'],

            "uploads/foto/" . $foto_name

        );
    }

    $update_foto = ", file_foto='$foto_name'";
    
    // =========================
    // HAPUS DATA RELASI LAMA
    // =========================

    mysqli_query($koneksi, "DELETE FROM pendidikan WHERE id_ahli='$id'");
    mysqli_query($koneksi, "DELETE FROM sertifikasi WHERE id_ahli='$id'");
    mysqli_query($koneksi, "DELETE FROM pengalaman_kerja WHERE id_ahli='$id'");
    mysqli_query($koneksi, "DELETE FROM referensi WHERE id_ahli='$id'");
    
    // =========================
    // UPDATE DATA UTAMA
    // =========================

    $update = mysqli_query($koneksi, "

        UPDATE tenaga_ahli SET

        id_pekerja='$id_pekerja',
        nama='$nama',
        keahlian='$keahlian',
        status_pegawai='$status_pegawai',
        ttl='$ttl',
        no_hp='$no_hp',
        email='$email',
        npwp='$npwp',
        nik='$nik',
        alamat_lengkap='$alamat_lengkap'

        $update_foto

        WHERE id='$id'

    ");

// =========================
// INSERT PENDIDIKAN
// =========================

if(isset($_POST['jenjang'])){

    foreach($_POST['jenjang'] as $key => $value){

        $jenjang = mysqli_real_escape_string(
            $koneksi,
            $_POST['jenjang'][$key]
        );

        $institusi = mysqli_real_escape_string(
            $koneksi,
            $_POST['institusi'][$key]
        );

        $jurusan = mysqli_real_escape_string(
            $koneksi,
            $_POST['jurusan'][$key]
        );

        $tahun_lulus = mysqli_real_escape_string(
            $koneksi,
            $_POST['tahun_lulus'][$key]
        );

    // =========================
    // UPLOAD FILE IJAZAH
    // =========================

    $ijazah_file = $_POST['old_ijazah_file'][$key] ?? '';

    if($_FILES['file_foto']['error'] === UPLOAD_ERR_INI_SIZE){
    die("Ukuran file melebihi batas server");
    }

    if(
        !empty($_FILES['ijazah_file']['name'][$key]) &&
        $_FILES['ijazah_file']['error'][$key] === UPLOAD_ERR_OK
    ){

        if($_FILES['ijazah_file']['size'][$key] > $max_size){
            die("Ukuran file ijazah maksimal 5MB");
        }

        // hapus file lama
        if(
            !empty($ijazah_file) &&
            file_exists("uploads/ijazah/" . $ijazah_file)
        ){
            unlink("uploads/ijazah/" . $ijazah_file);
        }

        // generate nama file baru
        $ext = pathinfo(

            $_FILES['ijazah_file']['name'][$key],

            PATHINFO_EXTENSION

        );

        if(!in_array(strtolower($ext), $allowed_docs)){
            die("Format file tidak didukung");
        }

        $ijazah_file =

            "IJAZAH-" .
            $id_pekerja . "-" .
            $key . "-" .
            time() .
            "." . $ext;

        // upload file baru
        move_uploaded_file(

            $_FILES['ijazah_file']['tmp_name'][$key],

            "uploads/ijazah/" . $ijazah_file

        );
    }

            // =========================
            // INSERT DATABASE
            // =========================

           $insert_pendidikan = mysqli_query($koneksi, "

                INSERT INTO pendidikan (

                    id_ahli,
                    jenjang,
                    institusi,
                    jurusan,
                    tahun_lulus,
                    ijazah_file

                ) VALUES (

                    '$id',
                    '$jenjang',
                    '$institusi',
                    '$jurusan',
                    '$tahun_lulus',
                    '$ijazah_file'

                )

            ");

            if(!$insert_pendidikan){
                    die(mysqli_error($koneksi));
                }

        }

    }

    // =========================
    // INSERT SERTIFIKASI
    // =========================

    if(isset($_POST['nama_sertifikasi'])){

        foreach($_POST['nama_sertifikasi'] as $key => $value){

            $nama_sertifikasi = mysqli_real_escape_string($koneksi, $_POST['nama_sertifikasi'][$key]);
            $penerbit = mysqli_real_escape_string($koneksi, $_POST['penerbit'][$key]);
            $tanggal_terbit = mysqli_real_escape_string($koneksi, $_POST['tanggal_terbit'][$key]);
            $masa_berlaku = mysqli_real_escape_string($koneksi, $_POST['masa_berlaku'][$key]);


             // =========================
            // FILE SERTIFIKAT
            // =========================

            $sertifikat_file =
            $_POST['old_sertifikat_file'][$key] ?? '';
            if($_FILES['file_foto']['error'] === UPLOAD_ERR_INI_SIZE){
            die("Ukuran file melebihi batas server");
            }

            if(

                !empty($_FILES['file_sertifikat']['name'][$key]) &&
                $_FILES['file_sertifikat']['error'][$key] === UPLOAD_ERR_OK

            ){
                if($_FILES['file_sertifikat']['size'][$key] > $max_size){
                    die("Ukuran file sertifikat maksimal 5MB");
                }

                // hapus file lama
                if(

                    !empty($sertifikat_file) &&
                    file_exists("uploads/sertifikasi/" . $sertifikat_file)

                ){
                    unlink("uploads/sertifikasi/" . $sertifikat_file);
                }

                // extension
                $ext = pathinfo(

                    $_FILES['file_sertifikat']['name'][$key],

                    PATHINFO_EXTENSION

                );

                if(!in_array(strtolower($ext), $allowed_docs)){
                    die("Format file tidak didukung");
                }

                // nama file baru
                $sertifikat_file =

                    "SERTIFIKAT-" .
                    $id_pekerja . "-" .
                    $key . "-" .
                    time() .
                    "." . $ext;

                // upload file
                move_uploaded_file(

                    $_FILES['file_sertifikat']['tmp_name'][$key],

                    "uploads/sertifikasi/" . $sertifikat_file

                );
            }

            $insert_sertifikasi = mysqli_query($koneksi, "

                INSERT INTO sertifikasi (

                    id_ahli,
                    nama_sertifikasi,
                    penerbit,
                    tanggal_terbit,
                    masa_berlaku,
                    file_sertifikat

                ) VALUES (

                    '$id',
                    '$nama_sertifikasi',
                    '$penerbit',
                    '$tanggal_terbit',
                    '$masa_berlaku',
                    '$sertifikat_file'

                )

            ");

            if(!$insert_sertifikasi){
                    die("ERROR SERTIFIKASI: " . mysqli_error($koneksi));
                }

        }

    }

    // =========================
    // INSERT PENGALAMAN
    // =========================

    if(isset($_POST['nama_perusahaan'])){

        foreach($_POST['nama_perusahaan'] as $key => $value){

            $nama_perusahaan = mysqli_real_escape_string($koneksi, $_POST['nama_perusahaan'][$key]);
            $jabatan_perusahaan = mysqli_real_escape_string($koneksi, $_POST['jabatan_perusahaan'][$key]);
            $tanggal_mulai = mysqli_real_escape_string($koneksi, $_POST['tanggal_mulai'][$key]);
            $tanggal_selesai = mysqli_real_escape_string($koneksi, $_POST['tanggal_selesai'][$key]);
            $deskripsi_tugas = mysqli_real_escape_string($koneksi, $_POST['deskripsi_tugas'][$key]);

            $insert_pengalaman = mysqli_query($koneksi, "

                INSERT INTO pengalaman_kerja (

                    id_ahli,
                    nama_perusahaan,
                    jabatan_perusahaan,
                    tanggal_mulai,
                    tanggal_selesai,
                    deskripsi_tugas

                ) VALUES (

                    '$id',
                    '$nama_perusahaan',
                    '$jabatan_perusahaan',
                    '$tanggal_mulai',
                    '$tanggal_selesai',
                    '$deskripsi_tugas'

                )

            ");

            if(!$insert_pengalaman){
                    die("ERROR PENGALAMAN: " . mysqli_error($koneksi));
                }

        }

    }

    // =========================
    // INSERT REFERENSI
    // =========================

    if(isset($_POST['nama_pemberi_referensi'])){

        foreach($_POST['nama_pemberi_referensi'] as $key => $value){

            $nama_pemberi_referensi = mysqli_real_escape_string($koneksi, $_POST['nama_pemberi_referensi'][$key]);
            $jabatan_pemberi = mysqli_real_escape_string($koneksi, $_POST['jabatan_pemberi'][$key]);
            $kontak_pemberi = mysqli_real_escape_string($koneksi, $_POST['kontak_pemberi'][$key]);

            $referensi_file = $_POST['old_referensi_file'][$key] ?? '';
            if($_FILES['file_foto']['error'] === UPLOAD_ERR_INI_SIZE){
            die("Ukuran file melebihi batas server");
            }

            if(
                !empty($_FILES['file_referensi']['name'][$key]) &&
                $_FILES['file_referensi']['error'][$key] === UPLOAD_ERR_OK
            ){
                if($_FILES['file_referensi']['size'][$key] > $max_size){
                    die("Ukuran file referensi maksimal 5MB");
                }

                if(
                    !empty($referensi_file) &&
                    file_exists("uploads/referensi/" . $referensi_file)
                ){
                    unlink("uploads/referensi/" . $referensi_file);
                }

                $ext = pathinfo(
                    $_FILES['file_referensi']['name'][$key],
                    PATHINFO_EXTENSION
                );

                if(!in_array(strtolower($ext), $allowed_docs)){
                    die("Format file tidak didukung");
                }

                $referensi_file =
                    "REFERENSI-" .
                    $id_pekerja . "-" .
                    $key . "-" .
                    time() .
                    "." . $ext;

                move_uploaded_file(

                    $_FILES['file_referensi']['tmp_name'][$key],

                    "uploads/referensi/" . $referensi_file

                );
            }

            
            $insert_referensi = mysqli_query($koneksi, "
        
                INSERT INTO referensi (

                    id_ahli,
                    nama_pemberi_referensi,
                    jabatan_pemberi,
                    kontak_pemberi,
                    file_referensi

                ) VALUES (

                    '$id',
                    '$nama_pemberi_referensi',
                    '$jabatan_pemberi',
                    '$kontak_pemberi',
                    '$referensi_file'

                )

            ");

            if(!$insert_referensi){
                    die("ERROR REFERENSI: " . mysqli_error($koneksi));
                }

        }

    }

    mysqli_query($koneksi, "
    INSERT INTO activity_log (aktivitas)
    VALUES (
        'Mengupdate data tenaga ahli: $nama'
    )
");

    // =========================
    // REDIRECT
    // =========================
    file_get_contents("http://localhost/portal-ahli/sync_sheet.php");
    
    header("Location: index.php?update=sukses");
    exit;

}

?>
<!--proses_simpan.php-->
<?php

session_start();

if(
    !isset($_SESSION['login']) ||
    $_SESSION['role'] != 'admin'
){
    header("Location: landing.php");
    exit;
}

error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'config/koneksi.php';

if(!$koneksi){
    die("Koneksi database gagal");
}

$qSetting = mysqli_query($koneksi, "SELECT * FROM settings LIMIT 1");
$setting = mysqli_fetch_assoc($qSetting);

// =========================
// VALIDASI FILE
// =========================
$allowed_image = ['jpg', 'jpeg', 'png'];
$allowed_docs  = ['pdf', 'jpg', 'jpeg', 'png'];

// =========================
// BUAT FOLDER JIKA BELUM ADA
// =========================
$folders = [
    'uploads/foto',
    'uploads/ijazah',
    'uploads/sertifikasi',
    'uploads/referensi',
    'uploads/dokumen'
];

foreach($folders as $folder){
    if(!file_exists($folder)){
        mkdir($folder, 0777, true);
    }
}

// =========================
// SIMPAN DATA
// =========================
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    
    mysqli_begin_transaction($koneksi);
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    try {

        // =========================
        // AUTO GENERATE ID PEKERJA
        // =========================
        $today = date("Ymd");
        $qkode = mysqli_query($koneksi, "
            SELECT id_pekerja
            FROM tenaga_ahli
            WHERE id_pekerja LIKE 'PGW-$today-%'
            ORDER BY id DESC
            LIMIT 1
        ");

        if(mysqli_num_rows($qkode) > 0){
            $d = mysqli_fetch_assoc($qkode);
            $lastKode = $d['id_pekerja'];
            $lastNumber = (int) substr($lastKode, -3);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        $id_pekerja = "PGW-" . $today . "-" . str_pad($newNumber, 3, "0", STR_PAD_LEFT);

        // =========================
        // DATA UTAMA (MENGGUNAKAN KEAHLIAN)
        // =========================
        $nama = mysqli_real_escape_string($koneksi, $_POST['nama'] ?? '');
        
        // Antisipasi: jika di form name-nya 'keahlian' atau masih pakai 'jabatan'
        $keahlian = mysqli_real_escape_string($koneksi, $_POST['keahlian'] ?? $_POST['jabatan'] ?? '');
        
        $status_pegawai = mysqli_real_escape_string($koneksi, $_POST['status_pegawai'] ?? '');
        $ttl = mysqli_real_escape_string($koneksi, $_POST['ttl'] ?? '');
        
        $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp'] ?? '');
        if(!empty($no_hp) && !preg_match('/^[0-9+]+$/', $no_hp)){
            throw new Exception("Nomor HP hanya boleh berisi angka dan tanda +");
        }

        $email = mysqli_real_escape_string($koneksi, $_POST['email'] ?? '');
        if(!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)){
            throw new Exception("Format email tidak valid");
        }

        $npwp = mysqli_real_escape_string($koneksi, $_POST['npwp'] ?? '');
        $nik = mysqli_real_escape_string($koneksi, $_POST['nik'] ?? '');
        // 2) ambil input baru
        $bpjs = mysqli_real_escape_string($koneksi, $_POST['bpjs'] ?? '');
        $pendidikan_terakhir = mysqli_real_escape_string($koneksi, $_POST['pendidikan_terakhir'] ?? '');
        $course_singkat = mysqli_real_escape_string($koneksi, $_POST['course_singkat'] ?? '');
        $alamat_lengkap = mysqli_real_escape_string($koneksi, $_POST['alamat_lengkap'] ?? '');

        // =========================
        // VALIDASI REQUIRED (Sistem Toast)
        // =========================
        $required = [
            'Nama' => $nama,
            'Keahlian' => $keahlian,
            'Status Pegawai' => $status_pegawai
        ];

        foreach($required as $field => $value){
            if(empty(trim($value))){
                throw new Exception($field . " wajib diisi");
            }
        }

        // =========================
        // UPLOAD FOTO
        // =========================
        $foto_name = '';
        if(!empty($_FILES['file_foto']['name'])){
            $ext = pathinfo($_FILES['file_foto']['name'], PATHINFO_EXTENSION);
            $foto_name = "FOTO-" . $id_pekerja . "-" . time() . "." . $ext;

            if(!in_array(strtolower($ext), $allowed_image)){
                throw new Exception("Format foto tidak didukung (Gunakan JPG, JPEG, atau PNG)");
            }

            if($_FILES['file_foto']['size'] > 2 * 1024 * 1024){
                throw new Exception("Ukuran foto maksimal berukuran 2MB");
            }

            move_uploaded_file($_FILES['file_foto']['tmp_name'], 'uploads/foto/' . $foto_name);
        }

        // 3) upload dokumen pendukung
        $file_ktp = '';
        if(!empty($_FILES['file_ktp']['name'])){
            $ext = pathinfo($_FILES['file_ktp']['name'], PATHINFO_EXTENSION);
            $file_ktp = "KTP-" . $id_pekerja . "-" . time() . "." . $ext;

            if(!in_array(strtolower($ext), $allowed_docs)){
                throw new Exception("Format file KTP tidak didukung");
            }

            if($_FILES['file_ktp']['size'] > 5 * 1024 * 1024){
                throw new Exception("Ukuran file KTP maksimal 5MB");
            }

            move_uploaded_file($_FILES['file_ktp']['tmp_name'], 'uploads/dokumen/' . $file_ktp);
        }

        $file_npwp = '';
        if(!empty($_FILES['file_npwp']['name'])){
            $ext = pathinfo($_FILES['file_npwp']['name'], PATHINFO_EXTENSION);
            $file_npwp = "NPWP-" . $id_pekerja . "-" . time() . "." . $ext;

            if(!in_array(strtolower($ext), $allowed_docs)){
                throw new Exception("Format file NPWP tidak didukung");
            }

            if($_FILES['file_npwp']['size'] > 5 * 1024 * 1024){
                throw new Exception("Ukuran file NPWP maksimal 5MB");
            }

            move_uploaded_file($_FILES['file_npwp']['tmp_name'], 'uploads/dokumen/' . $file_npwp);
        }

        $file_spt = '';
        if(!empty($_FILES['file_spt']['name'])){
            $ext = pathinfo($_FILES['file_spt']['name'], PATHINFO_EXTENSION);
            $file_spt = "SPT-" . $id_pekerja . "-" . time() . "." . $ext;

            if(!in_array(strtolower($ext), $allowed_docs)){
                throw new Exception("Format file SPT tidak didukung");
            }

            if($_FILES['file_spt']['size'] > 5 * 1024 * 1024){
                throw new Exception("Ukuran file SPT maksimal 5MB");
            }

            move_uploaded_file($_FILES['file_spt']['tmp_name'], 'uploads/dokumen/' . $file_spt);
        }

        // =========================
        // INSERT DATA UTAMA
        // =========================
        $insert = mysqli_query($koneksi, "
            INSERT INTO tenaga_ahli (
                id_pekerja,
                nama,
                keahlian,
                status_pegawai,
                ttl,
                no_hp,
                email,
                npwp,
                nik,
                bpjs,
                pendidikan_terakhir,
                course_singkat,
                alamat_lengkap,
                file_foto,
                file_ktp,
                file_npwp,
                file_spt
            ) VALUES (
                '$id_pekerja',
                '$nama',
                '$keahlian',
                '$status_pegawai',
                '$ttl',
                '$no_hp',
                '$email',
                '$npwp',
                '$nik',
                '$bpjs',
                '$pendidikan_terakhir',
                '$course_singkat',
                '$alamat_lengkap',
                '$foto_name',
                '$file_ktp',
                '$file_npwp',
                '$file_spt'
            )
        ");

        if(!$insert){
            throw new Exception("Gagal menyimpan data utama: " . mysqli_error($koneksi));
        }

        $id_ahli = mysqli_insert_id($koneksi);

        // =========================
        // INSERT RECENT ACTIVITY
        // =========================
        mysqli_query($koneksi, "
            INSERT INTO activity_log (nama_ahli, aktivitas, waktu) 
            VALUES ('$nama', 'Menambahkan data tenaga ahli baru', NOW())
        ");

        // =========================
        // INSERT PENDIDIKAN
        // =========================
        if(isset($_POST['jenjang'])){
            foreach($_POST['jenjang'] as $key => $value){
                $jenjang = mysqli_real_escape_string($koneksi, $_POST['jenjang'][$key]);
                $institusi = mysqli_real_escape_string($koneksi, $_POST['institusi'][$key]);
                $jurusan = mysqli_real_escape_string($koneksi, $_POST['jurusan'][$key]);
                $tahun_lulus = mysqli_real_escape_string($koneksi, $_POST['tahun_lulus'][$key]);

                $ijazah_file = '';
                if(!empty($_FILES['ijazah_file']['name'][$key])){
                    $ext = pathinfo($_FILES['ijazah_file']['name'][$key], PATHINFO_EXTENSION);
                    $ijazah_file = "IJAZAH-" . $id_pekerja . "-" . $key . "-" . time() . "." . $ext;

                    if(!in_array(strtolower($ext), $allowed_docs)){
                        throw new Exception("Format file IJAZAH tidak didukung (." . $ext . ")");
                    }

                    if($_FILES['ijazah_file']['size'][$key] > 5 * 1024 * 1024){
                        throw new Exception("Ukuran file ijazah maksimal 5MB");
                    }

                    move_uploaded_file($_FILES['ijazah_file']['tmp_name'][$key], 'uploads/ijazah/' . $ijazah_file);
                }

                $insert_pendidikan = mysqli_query($koneksi, "
                    INSERT INTO pendidikan (id_ahli, jenjang, institusi, jurusan, tahun_lulus, ijazah_file) 
                    VALUES ('$id_ahli', '$jenjang', '$institusi', '$jurusan', '$tahun_lulus', '$ijazah_file')
                ");

                if(!$insert_pendidikan){
                    throw new Exception("ERROR PENDIDIKAN: " . mysqli_error($koneksi));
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
                $tanggal_terbit = mysqli_real_escape_string($koneksi, $_POST['tanggal_terbit'][$key] ?? '');
                
                // --- LOGIC SEUMUR HIDUP ---
                $input_masa_berlaku = $_POST['masa_berlaku'][$key];
                
                if ($input_masa_berlaku === 'Seumur Hidup') {
                    // Gunakan tanggal infinity untuk tipe data DATE di DB
                    $masa_berlaku = '9999-12-31'; 
                    
                } else {
                    $masa_berlaku = mysqli_real_escape_string($koneksi, $input_masa_berlaku);
                }

                $sertifikat_file = '';
                if(!empty($_FILES['file_sertifikat']['name'][$key])){
                    $ext = pathinfo($_FILES['file_sertifikat']['name'][$key], PATHINFO_EXTENSION);
                    $sertifikat_file = "SERTIFIKAT-" . $id_pekerja . "-" . $key . "-" . time() . "." . $ext;

                    if(!in_array(strtolower($ext), $allowed_docs)){
                        throw new Exception("Format file SERTIFIKAT tidak didukung (." . $ext . ")");
                    }

                    if($_FILES['file_sertifikat']['size'][$key] > 5 * 1024 * 1024){
                        throw new Exception("Ukuran file sertifikat maksimal 5MB");
                    }

                    move_uploaded_file($_FILES['file_sertifikat']['tmp_name'][$key], 'uploads/sertifikasi/' . $sertifikat_file);
                }

                $insert_sertifikasi = mysqli_query($koneksi, "
                    INSERT INTO sertifikasi (id_ahli, nama_sertifikasi, penerbit, tanggal_terbit, masa_berlaku, file_sertifikat) 
                    VALUES ('$id_ahli', '$nama_sertifikasi', '$penerbit', '$tanggal_terbit', '$masa_berlaku', '$sertifikat_file')
                ");

                if(!$insert_sertifikasi){
                    throw new Exception("ERROR SERTIFIKASI: " . mysqli_error($koneksi));
                }
            }
        }

        // =========================
        // INSERT PENGALAMAN
        // =========================
        $id_pengalaman_list = [];

        if(isset($_POST['nama_perusahaan'])){

            foreach($_POST['nama_perusahaan'] as $key => $value){

                $nama_perusahaan = mysqli_real_escape_string($koneksi, $_POST['nama_perusahaan'][$key] ?? '');
                $jabatan_perusahaan = mysqli_real_escape_string($koneksi, $_POST['jabatan_perusahaan'][$key] ?? '');
                $pemberi_tugas = mysqli_real_escape_string($koneksi, $_POST['pemberi_tugas'][$key] ?? '');
                $lokasi_pekerjaan = mysqli_real_escape_string($koneksi, $_POST['lokasi_pekerjaan'][$key] ?? '');
                $tanggal_mulai = mysqli_real_escape_string($koneksi, $_POST['tanggal_mulai'][$key] ?? '');
                $tanggal_selesai = mysqli_real_escape_string($koneksi, $_POST['tanggal_selesai'][$key] ?? '');
                $deskripsi_tugas = mysqli_real_escape_string($koneksi, $_POST['deskripsi_tugas'][$key] ?? '');

                $insert_pengalaman = mysqli_query($koneksi, "
                    INSERT INTO pengalaman_kerja (
                        id_ahli, 
                        nama_perusahaan, 
                        jabatan_perusahaan,
                        pemberi_tugas,
                        lokasi_pekerjaan, 
                        tanggal_mulai, 
                        tanggal_selesai, 
                        deskripsi_tugas
                    ) VALUES (
                        '$id_ahli', 
                        '$nama_perusahaan', 
                        '$jabatan_perusahaan',
                        '$pemberi_tugas', 
                        '$lokasi_pekerjaan', 
                        '$tanggal_mulai', 
                        '$tanggal_selesai', 
                        '$deskripsi_tugas'
                    )
                ");

                if(!$insert_pengalaman){
                    throw new Exception("ERROR PENGALAMAN: " . mysqli_error($koneksi));
                }

                $id_pengalaman_list[$key] = mysqli_insert_id($koneksi);
            }
        }

        // =========================
        // INSERT REFERENSI
        // =========================
        if(isset($_POST['nama_pemberi_referensi'])){

            foreach($_POST['nama_pemberi_referensi'] as $key => $value){

                $id_pengalaman = $id_pengalaman_list[$key] ?? 0;
                if(empty($id_pengalaman)){
                    throw new Exception("ID pengalaman untuk referensi ke-$key tidak ditemukan");
                }

                $nama_pemberi_referensi = mysqli_real_escape_string($koneksi, $_POST['nama_pemberi_referensi'][$key] ?? '');
                $jabatan_pemberi = mysqli_real_escape_string($koneksi, $_POST['jabatan_pemberi'][$key] ?? '');

                $referensi_file = '';

                if(!empty($_FILES['file_referensi']['name'][$key] ?? '')){
                    $ext = pathinfo($_FILES['file_referensi']['name'][$key], PATHINFO_EXTENSION);
                    $referensi_file = "REFERENSI-" . $id_pekerja . "-" . $key . "-" . time() . "." . $ext;

                    if(!in_array(strtolower($ext), $allowed_docs)){
                        throw new Exception("Format file REFERENSI tidak didukung (." . $ext . ")");
                    }

                    if($_FILES['file_referensi']['size'][$key] > 5 * 1024 * 1024){
                        throw new Exception("Ukuran file referensi maksimal 5MB");
                    }

                    move_uploaded_file(
                        $_FILES['file_referensi']['tmp_name'][$key],
                        'uploads/referensi/' . $referensi_file
                    );
                }

                $insert_referensi = mysqli_query($koneksi, "
                    INSERT INTO referensi (
                        id_ahli,
                        id_pengalaman,
                        nama_pemberi_referensi,
                        jabatan_pemberi,
                        file_referensi
                    ) VALUES (
                        '$id_ahli',
                        '$id_pengalaman',
                        '$nama_pemberi_referensi',
                        '$jabatan_pemberi',
                        '$referensi_file'
                    )
                ");

                if(!$insert_referensi){
                    throw new Exception("ERROR REFERENSI: " . mysqli_error($koneksi));
                }
            }
        }

        if($setting['auto_sync'] == 1){
            @file_get_contents("http://localhost/portal-ahli/sync_sheet.php");
        }

        mysqli_commit($koneksi);

        $_SESSION['toast'] = "Data berhasil ditambahkan";
        header("Location: index.php?status=sukses");
        exit;

    } catch (Exception $e){

        mysqli_rollback($koneksi);

        die(
            "<pre>" .
            $e->getMessage() .
            "\n\nFILE : " . $e->getFile() .
            "\nLINE : " . $e->getLine() .
            "</pre>"
        );
    }

}

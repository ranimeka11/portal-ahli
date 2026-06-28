<!-- proses_update.php -->
<?php
session_start();
include 'config/koneksi.php';

// Validasi akses
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location: landing.php");
    exit;
}

// Konfigurasi
$max_size = 5 * 1024 * 1024; // 5MB
$allowed_image = ['jpg', 'jpeg', 'png', 'webp'];
$allowed_docs = ['pdf', 'jpg', 'jpeg', 'png'];

if (isset($_POST['update'])) {
    
    // Mulai Transaction untuk menjaga integritas data
    mysqli_begin_transaction($koneksi);

    try {
        $id = mysqli_real_escape_string($koneksi, $_POST['id']);
        $id_pekerja = mysqli_real_escape_string($koneksi, $_POST['id_pekerja']);
        
        // --- 1. HANDLE UPLOAD FILE UTAMA (KTP, NPWP, SPT, FOTO) ---
        // Helper fungsi singkat untuk upload
        function upload_file($file_key, $old_file, $target_dir, $id_pekerja, $allowed_types) {
            if (isset($_FILES[$file_key]) && $_FILES[$file_key]['error'] === UPLOAD_ERR_OK) {
                if ($_FILES[$file_key]['size'] > 5 * 1024 * 1024) throw new Exception("Ukuran $file_key melebihi 5MB");
                $ext = strtolower(pathinfo($_FILES[$file_key]['name'], PATHINFO_EXTENSION));
                if (!in_array($ext, $allowed_types)) throw new Exception("Format $file_key tidak didukung");
                
                // Hapus lama
                if (!empty($old_file) && file_exists($target_dir . $old_file)) unlink($target_dir . $old_file);
                
                $new_name = strtoupper(str_replace('file_', '', $file_key)) . "-" . $id_pekerja . "-" . time() . "." . $ext;
                move_uploaded_file($_FILES[$file_key]['tmp_name'], $target_dir . $new_name);
                return $new_name;
            }
            return $old_file; // Kembalikan yang lama jika tidak ada upload baru
        }

        $file_ktp = upload_file('file_ktp', $_POST['old_file_ktp'], "uploads/dokumen/", $id_pekerja, $allowed_docs);
        $file_npwp = upload_file('file_npwp', $_POST['old_file_npwp'], "uploads/dokumen/", $id_pekerja, $allowed_docs);
        $file_spt = upload_file('file_spt', $_POST['old_file_spt'], "uploads/dokumen/", $id_pekerja, $allowed_docs);
        $file_foto = upload_file('file_foto', $_POST['old_file_foto'], "uploads/foto/", $id_pekerja, $allowed_image);

        // --- 2. UPDATE DATA UTAMA ---
        $stmt = "UPDATE tenaga_ahli SET 
                nama='" . mysqli_real_escape_string($koneksi, $_POST['nama']) . "',
                keahlian='" . mysqli_real_escape_string($koneksi, $_POST['keahlian']) . "',
                status_pegawai='" . mysqli_real_escape_string($koneksi, $_POST['status_pegawai']) . "',
                ttl='" . mysqli_real_escape_string($koneksi, $_POST['ttl']) . "',
                no_hp='" . mysqli_real_escape_string($koneksi, $_POST['no_hp']) . "',
                email='" . mysqli_real_escape_string($koneksi, $_POST['email']) . "',
                npwp='" . mysqli_real_escape_string($koneksi, $_POST['npwp']) . "',
                nik='" . mysqli_real_escape_string($koneksi, $_POST['nik']) . "',
                bpjs='" . mysqli_real_escape_string($koneksi, $_POST['bpjs']) . "',
                pendidikan_terakhir='" . mysqli_real_escape_string($koneksi, $_POST['pendidikan_terakhir']) . "',
                course_singkat='" . mysqli_real_escape_string($koneksi, $_POST['course_singkat']) . "',
                alamat_lengkap='" . mysqli_real_escape_string($koneksi, $_POST['alamat_lengkap']) . "',
                file_ktp='$file_ktp', file_npwp='$file_npwp', file_spt='$file_spt', file_foto='$file_foto'
                WHERE id='$id'";
        
        if (!mysqli_query($koneksi, $stmt)) 
        throw new Exception(mysqli_error($koneksi));

        // --- 3. HAPUS & RE-INSERT DATA RELASI ---
        mysqli_query($koneksi, "DELETE FROM pendidikan WHERE id_ahli='$id'");
        mysqli_query($koneksi, "DELETE FROM sertifikasi WHERE id_ahli='$id'");
        mysqli_query($koneksi, "DELETE FROM referensi WHERE id_ahli='$id'");
        mysqli_query($koneksi, "DELETE FROM pengalaman_kerja WHERE id_ahli='$id'");

        // Insert Pendidikan
        if (!empty($_POST['jenjang'])) {
            foreach ($_POST['jenjang'] as $k => $v) {
                $ijazah = $_POST['old_ijazah_file'][$k];
                if (!empty($_FILES['ijazah_file']['name'][$k])) {
                    $ext = pathinfo($_FILES['ijazah_file']['name'][$k], PATHINFO_EXTENSION);
                    $ijazah = "IJAZAH-" . $id_pekerja . "-" . $k . "-" . time() . "." . $ext;
                    move_uploaded_file($_FILES['ijazah_file']['tmp_name'][$k], "uploads/ijazah/" . $ijazah);
                }
                $sql = "INSERT INTO pendidikan (
                id_ahli, 
                jenjang, 
                institusi, 
                jurusan, 
                tahun_lulus, 
                ijazah_file
                ) VALUES (
                '$id', 
                '{$_POST['jenjang'][$k]}', 
                '{$_POST['institusi'][$k]}', 
                '{$_POST['jurusan'][$k]}', 
                '{$_POST['tahun_lulus'][$k]}', 
                '$ijazah'
                )";
                mysqli_query($koneksi, $sql);
            }
        }

        // Insert Sertifikasi
        if (!empty($_POST['nama_sertifikasi'])) {
            foreach ($_POST['nama_sertifikasi'] as $k => $v) {
                $sertif = $_POST['old_file_sertifikat'][$k];
                if (!empty($_FILES['file_sertifikat']['name'][$k])) {
                    $ext = pathinfo($_FILES['file_sertifikat']['name'][$k], PATHINFO_EXTENSION);
                    $sertif = "SERTIFIKAT-" . $id_pekerja . "-" . $k . "-" . time() . "." . $ext;
                    move_uploaded_file($_FILES['file_sertifikat']['tmp_name'][$k], "uploads/sertifikasi/" . $sertif);
                }

                // --- INI LOGIKA YANG HARUS DIPERBAIKI ---
                $masa_raw = $_POST['masa_berlaku'][$k] ?? '';
                
                // Cek apakah teksnya adalah "Seumur Hidup" (sesuai JS kamu)
                if ($masa_raw === 'Seumur Hidup' || $masa_raw === 'lifetime') {
                    $masa_final = '9999-12-31';
                } else if (empty($masa_raw)) {
                    $masa_final = NULL; // Atau sesuaikan dengan default table kamu
                } else {
                    $masa_final = $masa_raw; // Ambil tanggal (YYYY-MM-DD)
                }
                
                $masa_final = mysqli_real_escape_string($koneksi, $masa_final);
                // ----------------------------------------

                $sql = "INSERT INTO sertifikasi (
                    id_ahli, 
                    nama_sertifikasi, 
                    penerbit, 
                    tanggal_terbit, 
                    masa_berlaku, 
                    file_sertifikat
                ) VALUES (
                    '$id', 
                    '" . mysqli_real_escape_string($koneksi, $_POST['nama_sertifikasi'][$k]) . "', 
                    '" . mysqli_real_escape_string($koneksi, $_POST['penerbit'][$k]) . "', 
                    '" . mysqli_real_escape_string($koneksi, $_POST['tanggal_terbit'][$k]) . "', 
                    '$masa_final', 
                    '$sertif'
                )";
                
                mysqli_query($koneksi, $sql);
            }
        }
        

        // Insert Pengalaman & Referensi
        if (!empty($_POST['nama_perusahaan'])) {
            foreach ($_POST['nama_perusahaan'] as $k => $v) {
                $sql_pk = "INSERT INTO pengalaman_kerja (
                id_ahli, 
                nama_perusahaan, 
                jabatan_perusahaan, 
                pemberi_tugas, 
                lokasi_pekerjaan, 
                tanggal_mulai, 
                tanggal_selesai, 
                deskripsi_tugas
                ) VALUES (
                '$id', 
                '{$_POST['nama_perusahaan'][$k]}', 
                '{$_POST['jabatan_perusahaan'][$k]}', 
                '{$_POST['pemberi_tugas'][$k]}', 
                '{$_POST['lokasi_pekerjaan'][$k]}', 
                '{$_POST['tanggal_mulai'][$k]}', 
                '{$_POST['tanggal_selesai'][$k]}', 
                '{$_POST['deskripsi_tugas'][$k]}'
                )";
                mysqli_query($koneksi, $sql_pk);
                $id_pk = mysqli_insert_id($koneksi);

                $ref = $_POST['old_file_referensi'][$k];
                if (!empty($_FILES['file_referensi']['name'][$k])) {
                    $ext = pathinfo($_FILES['file_referensi']['name'][$k], PATHINFO_EXTENSION);
                    $ref = "REFERENSI-" . $id_pekerja . "-" . $k . "-" . time() . "." . $ext;
                    move_uploaded_file($_FILES['file_referensi']['tmp_name'][$k], "uploads/referensi/" . $ref);
                }
                $sql_ref = "INSERT INTO referensi (id_ahli, id_pengalaman, nama_pemberi_referensi, jabatan_pemberi, file_referensi) VALUES ('$id', '$id_pk', '{$_POST['nama_pemberi_referensi'][$k]}', '{$_POST['jabatan_pemberi'][$k]}', '$ref')";
                mysqli_query($koneksi, $sql_ref);
            }
        }

        // Commit transaction
        mysqli_commit($koneksi);
        
        // Log & Redirect
        mysqli_query($koneksi, "INSERT INTO activity_log (aktivitas) VALUES ('Mengupdate data tenaga ahli: " . $_POST['nama'] . "')");
        // @file_get_contents("http://localhost/portal-ahli/sync_sheet.php");
        
        $_SESSION['showToast'] = "Data tenaga ahli berhasil diubah!";
        header("Location: index.php");
        exit;

    } catch (Exception $e) {
        mysqli_rollback($koneksi);
        die("Terjadi kesalahan: " . $e->getMessage());
    }
} else {
    header("Location: index.php");
    exit;
}
?>
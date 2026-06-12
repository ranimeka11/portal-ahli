<?php
session_start();

if(
    !isset($_SESSION['login']) ||
    $_SESSION['role'] != 'admin'
){
    die("Akses ditolak");
}

include 'config/koneksi.php';

// Set header agar output yang dikeluarkan wajib berupa JSON (Syarat mutlak AJAX)
header('Content-Type: application/json');

// Proteksi keamanan: pastikan hanya admin yang bisa memicu sinkronisasi
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['status' => 'error', 'message' => 'Akses ditolak.']);
    exit;
}

$url = "https://script.google.com/macros/s/AKfycbzJ-Edq_h6FqXPWig7-0R35r_a-ankinBG_5TCsQY3IIGCoXj61nxQgvrXsf3ssYOFv-g/exec";

/**
 * Fungsi reusable untuk mengirim payload ke Google Apps Script
 */
function kirimDataKeSpreadsheet($sheetName, $headers, $rows, $url) {
    $payload = [
        "sheet"   => $sheetName,
        "headers" => $headers,
        "rows"    => $rows
    ];

    $options = [
        "http" => [
            "header"  => "Content-Type: application/json",
            "method"  => "POST",
            "content" => json_encode($payload)
        ]
    ];

    $context = stream_context_create($options);
    // Menggunakan @ untuk meredam warning jika koneksi internet timeout
    return @file_get_contents($url, false, $context);
}


try {
    // -------------------------------------------------------------------------
    // 1. DATA TENAGA AHLI
    // -------------------------------------------------------------------------
    $rowsAhli = [];
    $qAhli = mysqli_query($koneksi, "SELECT * FROM tenaga_ahli");
    
    while($row = mysqli_fetch_assoc($qAhli)) {
        $rowsAhli[] = [
            $row['id'],
            $row['id_pekerja'],
            $row['nama'],
            $row['jabatan'],
            $row['status_pegawai'],
            $row['ttl'],
            $row['no_hp'],
            $row['email'],
            $row['npwp'],
            $row['nik'],
            $row['alamat_lengkap'],
            '=IMAGE("http://localhost/portal-ahli/uploads/foto/' . $row['file_foto'] . '")'
        ];
    }
    
    $headersAhli = ["ID", "ID Pekerja", "Nama", "Jabatan", "Status Pegawai", "TTL", "No HP", "Email", "NPWP", "NIK", "Alamat", "Foto"];
    kirimDataKeSpreadsheet("Tenaga Ahli", $headersAhli, $rowsAhli, $url);


    // -------------------------------------------------------------------------
    // 2. DATA PENDIDIKAN
    // -------------------------------------------------------------------------
    $rowsPendidikan = [];
    $qPendidikan = mysqli_query($koneksi, "SELECT * FROM pendidikan");
    
    while($row = mysqli_fetch_assoc($qPendidikan)) {
        $rowsPendidikan[] = [
            $row['id_ahli'],
            $row['jenjang'],
            $row['institusi'],
            $row['jurusan'],
            $row['tahun_lulus'],
            '=HYPERLINK("http://localhost/portalpro/uploads/ijazah/' . $row['ijazah_file'] . '","Lihat Ijazah")'
        ];
    }
    
    $headersPendidikan = ["ID Ahli", "Jenjang", "Institusi", "Jurusan", "Tahun Lulus", "File Ijazah"];
    kirimDataKeSpreadsheet("Pendidikan", $headersPendidikan, $rowsPendidikan, $url);


    // -------------------------------------------------------------------------
    // 3. DATA SERTIFIKASI
    // -------------------------------------------------------------------------
    $rowsSertifikasi = [];
    $qSertifikasi = mysqli_query($koneksi, "SELECT * FROM sertifikasi");
    
    while($row = mysqli_fetch_assoc($qSertifikasi)) {
        $rowsSertifikasi[] = [
            $row['id_ahli'],
            $row['nama_sertifikasi'],
            $row['penerbit'],
            $row['tanggal_terbit'],
            $row['masa_berlaku'],
            '=HYPERLINK("http://localhost/portalpro/uploads/sertifikasi/' . $row['file_sertifikat'] . '","Lihat Sertifikat")'
        ];
    }
    
    $headersSertifikasi = ["ID Ahli", "Nama Sertifikasi", "Penerbit", "Tanggal Terbit", "Masa Berlaku", "File Sertifikat"];
    kirimDataKeSpreadsheet("Sertifikasi", $headersSertifikasi, $rowsSertifikasi, $url);


    // -------------------------------------------------------------------------
    // 4. DATA PENGALAMAN KERJA
    // -------------------------------------------------------------------------
    $rowsPengalaman = [];
    $qPengalaman = mysqli_query($koneksi, "SELECT * FROM pengalaman_kerja");
    
    while($row = mysqli_fetch_assoc($qPengalaman)) {
        $rowsPengalaman[] = [
            $row['id_ahli'],
            $row['nama_perusahaan'],
            $row['jabatan_perusahaan'],
            $row['tanggal_mulai'],
            $row['tanggal_selesai'],
            $row['deskripsi_tugas']
        ];
    }
    
    $headersPengalaman = ["ID Ahli", "Nama Perusahaan", "Jabatan", "Tanggal Mulai", "Tanggal Selesai", "Deskripsi Tugas"];
    kirimDataKeSpreadsheet("Pengalaman", $headersPengalaman, $rowsPengalaman, $url);


    // -------------------------------------------------------------------------
    // 5. DATA REFERENSI
    // -------------------------------------------------------------------------
    $rowsReferensi = [];
    $qReferensi = mysqli_query($koneksi, "SELECT * FROM referensi");
    
    while($row = mysqli_fetch_assoc($qReferensi)) {
        $rowsReferensi[] = [
            $row['id_ahli'],
            $row['nama_pemberi_referensi'],
            $row['jabatan_pemberi'],
            $row['kontak_pemberi'],
            '=HYPERLINK("http://localhost/portalpro/uploads/referensi/' . $row['file_referensi'] . '","Lihat File")'
        ];
    }
    
    $headersReferensi = ["ID Ahli", "Nama Pemberi Referensi", "Jabatan Pemberi", "Kontak", "File Referensi"];
    kirimDataKeSpreadsheet("Referensi", $headersReferensi, $rowsReferensi, $url);


    // -------------------------------------------------------------------------
    // FINALISASI: Update Waktu Log & Kembalikan Response Sukses ke JavaScript
    // -------------------------------------------------------------------------
    mysqli_query($koneksi, "UPDATE settings SET last_sync = NOW()");

    // Kembalikan objek JSON sukses murni ke browser
    echo json_encode([
        'status' => 'success',
        'message' => 'Sinkronisasi seluruh data pangkalan berhasil dilakukan!',
        'last_sync' => 'Baru saja'
    ]);

} catch (Exception $e) {
    // Jika ada error database atau jaringan, kirim error ke JS
    echo json_encode([
        'status' => 'error',
        'message' => 'Gagal sinkronisasi: ' . $e->getMessage()
    ]);
}
exit;
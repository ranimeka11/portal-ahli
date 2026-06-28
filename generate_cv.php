<?php

session_start();
include 'config/koneksi.php';

$id = $_GET['id'];

$q = mysqli_query(
    $koneksi,
    "SELECT * FROM tenaga_ahli WHERE id='$id'"
);

$d = mysqli_fetch_assoc($q);

if (!$d) {
    die("Data tenaga ahli tidak ditemukan");
}

$url = "https://script.google.com/macros/s/AKfycbzrIdK4zcaV1aTRUIODJnovwbglVfVl0VS8833WO2F0ElXdCw6ddaKXq9lUinDtBBUc7w/exec";


/* ==================================================
   SERTIFIKASI
================================================== */

$sertifikatGabungan = '';

$qSertifikat = mysqli_query(
    $koneksi,
    "SELECT *
     FROM sertifikasi
     WHERE id_ahli='$id'"
);

while($s = mysqli_fetch_assoc($qSertifikat)){

    $sertifikatGabungan .=
    "• ".$s['nama_sertifikasi'];

    if(!empty($s['penerbit'])){
        $sertifikatGabungan .=
        " - ".$s['penerbit'];
    }

    $sertifikatGabungan .= "\n";
}

/* ==================================================
   PENGALAMAN KERJA
================================================== */

$pengalaman = [];

$qPengalaman = mysqli_query(
    $koneksi,
    "SELECT *
     FROM pengalaman_kerja
     WHERE id_ahli='$id'
     ORDER BY tanggal_mulai DESC"
);

while($p = mysqli_fetch_assoc($qPengalaman)){

    $qRef = mysqli_query(
        $koneksi,
        "SELECT *
         FROM referensi
         WHERE id_pengalaman='".$p['id_pengalaman']."'
         LIMIT 1"
    );

    $ref = mysqli_fetch_assoc($qRef);

    $pengalaman[] = [

        "nama_perusahaan" =>
        $p['nama_perusahaan'] ?? '',

        "lokasi" =>
        $p['lokasi_pekerjaan'] ?? '',

        "pengguna_jasa" =>
        $p['pemberi_tugas'] ?? '',

        "uraian" =>
        $p['deskripsi_tugas'] ?? '',

        "mulai" =>
        $p['tanggal_mulai'] ?? '',

        "selesai" =>
        $p['tanggal_selesai'] ?? '',

        "jabatan" =>
        $p['jabatan_perusahaan'] ?? '',

        "referensi_file" =>
        $ref['file_referensi'] ?? ''

    ];
}

/* ==================================================
   DOKUMEN PENDIDIKAN
================================================== */

$ijazah = '';

$qIjazah = mysqli_query(
    $koneksi,
    "SELECT *
     FROM pendidikan
     WHERE id_ahli='$id'
     ORDER BY tahun_lulus DESC
     LIMIT 1"
);

if($pdd = mysqli_fetch_assoc($qIjazah)){
    $ijazah = $pdd['ijazah_file'];
}

/* ==================================================
   FILE REFERENSI PERTAMA
================================================== */

$fileReferensi = '';

$qFileRef = mysqli_query(
    $koneksi,
    "SELECT *
     FROM referensi
     WHERE id_ahli='$id'
     LIMIT 1"
);

if($fr = mysqli_fetch_assoc($qFileRef)){
    $fileReferensi = $fr['file_referensi'];
}

/* ==================================================
   PAYLOAD
================================================== */

$payload = [

    "action" => "generate_cv",

    "nama" =>
    $d['nama'],

    "ttl" =>
    $d['ttl'],

    "keahlian" =>
    $d['keahlian'],

    "no_hp" =>
    $d['no_hp'],

    "email" =>
    $d['email'],

    "alamat" =>
    $d['alamat_lengkap'],

    "pendidikan" =>
    $d['pendidikan_terakhir'],

    "course" =>
    $d['course_singkat'],

    "sertifikasi" =>
    trim($sertifikatGabungan),

    "pengalaman" =>
    $pengalaman,

    "ijazah_file" =>
    $ijazah,

    "file_ktp" =>
    $d['file_ktp'],

    "file_npwp" =>
    $d['file_npwp'],

    "file_spt" =>
    $d['file_spt'],

    "file_referensi" =>
    $fileReferensi
];

/* ==================================================
   KIRIM KE APPS SCRIPT
================================================== */

$options = [
    "http" => [
        "header"  => "Content-Type: application/json",
        "method"  => "POST",
        "content" => json_encode($payload)
    ],
    // TAMBAHKAN BAGIAN SSL INI BUAT BYPASS ERROR CRYPTO DI LOKAL
    "ssl" => [
        "verify_peer"      => false,
        "verify_peer_name" => false,
    ]
];

$context = stream_context_create($options);

$result = file_get_contents(
    $url,
    false,
    $context
);

$response = json_decode($result, true);

echo "<pre>";
print_r($response);
echo "</pre>";
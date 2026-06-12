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

if (!isset($_GET['id'])) {
    die("ID tidak ditemukan");
}

$id = mysqli_real_escape_string($koneksi, $_GET['id']);

// =======================
// DATA UTAMA
// =======================
$q = mysqli_query($koneksi, "SELECT * FROM tenaga_ahli WHERE id='$id'");
$d = mysqli_fetch_assoc($q);

if (!$d) {
    die("Data tenaga ahli tidak ditemukan");
}

// =======================
// DATA RELASI
// =======================
$q_edu  = mysqli_query($koneksi, "SELECT * FROM pendidikan WHERE id_ahli='$id'");
$q_cert = mysqli_query($koneksi, "SELECT * FROM sertifikasi WHERE id_ahli='$id'");
$q_work = mysqli_query($koneksi, "SELECT * FROM pengalaman_kerja WHERE id_ahli='$id'");
$q_ref  = mysqli_query($koneksi, "SELECT * FROM referensi WHERE id_ahli='$id'");

?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="style.css">
<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

/* 1. SEBAGAI PENGENDALI SCROLLBAR UTAMA BROWSER */
html {
    position: static !important;
    height: auto !important;
    min-height: 100vh;
    overflow-y: auto !important;  /* Hak penuh scrollbar & roda mouse ada di sini */
    overflow-x: hidden !important;
}

/* 2. BODY DIBIKIN VISIBLE BIAR GAK MENJEBAK SENSOR RODA MOUSE */
body {
    font-family: Inter, sans-serif;
    background: #f1f5f9;
    padding: 30px;
    color: #0f172a;
    position: static !important;
    height: auto !important;
    overflow-y: visible !important; /* PENTING: Ubah jadi visible agar roda mouse tembus ke html */
    overflow-x: hidden !important;
}

/* 3. WRAPPER CONTAINER */
.container {
    position: relative !important;
    height: auto !important;
    max-height: none !important;
    overflow: visible !important; 
}

.page-content {
    display: none !important;     /* Hilang total, tidak akan menyumbat mouse wheel */
    position: relative !important;
}

/* Munculkan hanya halaman yang punya class .active */
.page-content.active {
    display: block !important;    
}

.page-title{
    font-size:34px;
    font-weight:800;
    margin-bottom:8px;
}

.page-subtitle{
    color:#64748b;
    margin-bottom:30px;
}

.card{
    background:#fff;
    border-radius:18px;
    padding:28px;
    margin-bottom:24px;
    border:1px solid #e2e8f0;
    box-shadow:0 4px 20px rgba(0,0,0,0.04);
}

.section-title{
    font-size:20px;
    font-weight:800;
    color:#2563eb;
    margin-bottom:22px;
    padding-bottom:14px;
    border-bottom:1px solid #e2e8f0;
}

.form-grid {
    display: grid;
    /* Mengunci kolom agar SELALU terbagi 2-2 di layar desktop */
    grid-template-columns: repeat(2, 1fr); 
    gap: 18px;
}

.form-group{
    display:flex;
    flex-direction:column;
    gap:8px;
}

label{
    font-size:12px;
    font-weight:700;
    color:#64748b;
    letter-spacing:.5px;
}

input,
select,
textarea{
    width:100%;
    border:1px solid #cbd5e1;
    border-radius:12px;
    padding:13px 14px;
    font-size:14px;
    background:#fff;
    transition:.2s;
}

input:focus,
select:focus,
textarea:focus{
    outline:none;
    border-color:#2563eb;
    box-shadow:0 0 0 4px rgba(37,99,235,0.1);
}

.dynamic-item{
    border:1px solid #dbeafe;
    background:#f8fbff;
    border-radius:16px;
    padding:22px;
    margin-bottom:18px;
    position:relative;
}

.dynamic-entry-item {
    position: relative; 
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 24px;
    margin-bottom: 20px;
    transition: all 0.3s ease;
}

/* ==========================================================
   FIX 1: TOMBOL X PAS DI TENGAH (BAIK NORMAL / HOVER)
   ========================================================== */
.btn-remove-entry {
    position: absolute;
    top: 15px;
    right: 15px;
    width: 32px;
    height: 32px;
    border-radius: 8px;
    background: #fff1f2;
    border: none;
    color: #e11d48;
    
    /* Pakai flexbox super-center */
    display: flex;
    align-items: center;
    justify-content: center;
    
    cursor: pointer;
    transition: all 0.2s ease;
    z-index: 10; 
}

.btn-remove-entry:hover {
    background: #fb7185;
    color: white;
    transform: rotate(90deg);
}

/* Perbaikan alignment karakter silang */
.btn-remove-entry::before {
    content: "×";        
    font-size: 20px;     
    font-weight: 600;
    line-height: 0;      
    display: inline-block;
    transform: translateY(-1px); 
}


/* ==========================================================
   FIX 2: MEMBERI RUANG KOSONG DI ATAS FORM (BIAR GA NEMPEL X)
   ========================================================== */
.dynamic-entry-item .form-grid,
.dynamic-item .form-grid {
    margin-top: 16px; 
}

.btn-add {
    width: 100%;
    border: 2px dashed #3b82f6;
    background: #eff6ff;
    color: #2563eb;
    border-radius: 14px;
    padding: 16px;
    cursor: pointer;
    font-weight: 700;
    transition: .2s;

    /* ------------------------------------------------------
       FIX 1: Menjamin konten tombol SELALU di tengah
       (Pakai Flexbox biar rata sempurna vertikal & horizontal)
       ------------------------------------------------------ */
    display: flex;          
    align-items: center;    
    justify-content: center;
    text-align: center;     
    gap: 10px;              

    /* ------------------------------------------------------
       FIX 2: Jarak dengan form input di atasnya biar LEGA
       ------------------------------------------------------ */
    margin-top: 40px;       
    margin-bottom: 8px;     
}

.btn-add:hover {
    background: #dbeafe;
    transform: translateY(-2px); 
    box-shadow: 0 4px 12px rgba(37,99,235,0.1); 
}

.btn-save{
    position:fixed;
    right:30px;
    bottom:30px;
    border:none;
    background:#2563eb;
    color:white;
    padding:16px 38px;
    border-radius:14px;
    font-weight:800;
    cursor:pointer;
    box-shadow:0 10px 30px rgba(37,99,235,0.3);
    z-index:999;
}

.photo-preview{
    width:120px;
    height:120px;
    border-radius:18px;
    object-fit:cover;
    border:3px solid #dbeafe;
    margin-top:10px;
}

.empty-text{
    text-align:center;
    color:#94a3b8;
    font-size:14px;
    padding:10px;
}

@media(max-width:768px){

    body{
        padding:15px;
    }

    .page-title{
        font-size:26px;
    }

    .btn-save{
        width:calc(100% - 30px);
        left:15px;
        right:15px;
        bottom:15px;
    }
}

/* ALERT CUSTOM */

.custom-alert{
    position:fixed;
    top:30px;
    right:30px;
    background:#fff;
    border-left:5px solid #ef4444;
    padding:18px 22px;
    border-radius:14px;
    box-shadow:0 10px 30px rgba(0,0,0,0.12);
    z-index:99999;
    width:340px;
    animation:slideIn .25s ease;
}

.custom-alert-title{
    font-size:15px;
    font-weight:800;
    color:#0f172a;
    margin-bottom:6px;
}

.custom-alert-text{
    font-size:13px;
    color:#64748b;
    line-height:1.5;
}

@keyframes slideIn{
    from{
        opacity:0;
        transform:translateX(40px);
    }
    to{
        opacity:1;
        transform:translateX(0);
    }
}

/* =========================
PHOTO UPLOAD MODERN
========================= */

.photo-upload-wrapper{
    display:flex;
    align-items:center;
    gap:24px;
    margin-top:14px;
    padding:24px;
    border:1px solid #dbeafe;
    border-radius:20px;
    background:linear-gradient(
        180deg,
        #f8fbff 0%,
        #f1f7ff 100%
    );
}

.photo-preview-box{
    flex-shrink:0;
}

.photo-preview{
    width:140px;
    height:140px;
    object-fit:cover;
    border-radius:24px;
    border:4px solid white;
    box-shadow:
        0 10px 30px rgba(37,99,235,0.15);
}

.photo-upload-info{
    display:flex;
    flex-direction:column;
    gap:10px;
}

.photo-upload-info h4{
    font-size:14px;
    font-weight:600;
    color:#475569;
    letter-spacing:.2px;
}

.photo-upload-info p{
    font-size:14px;
    line-height:1.6;
    color:#64748b;
    max-width:420px;
}

.btn-upload-photo{
    width:max-content;
    border:none;
    background:#2563eb;
    color:white;
    padding:12px 18px;
    border-radius:12px;
    font-weight:700;
    cursor:pointer;
    transition:.2s;
}

.btn-upload-photo:hover{
    background:#1d4ed8;
    transform:translateY(-1px);
}

.photo-file-name{
    font-size:13px;
    color:#64748b;
}

@media(max-width:768px){

    .photo-upload-wrapper{
        flex-direction:column;
        align-items:flex-start;
    }

    .photo-preview{
        width:120px;
        height:120px;
    }

}

/* ==========================================================
   MODERN DOCUMENT UPLOAD (DENGAN BOX SEKAT PREMIUM)
   ========================================================== */

.modern-upload {
    grid-column: 1 / -1; /* Tetap full width di bawah grid 2-2 */
    
    display: flex;
    align-items: center; /* Menjamin semua konten boks rata tengah secara vertikal */
    gap: 16px;
    
    margin-top: 0;
    padding: 10px 16px;  /* Padding vertikal ditipisin biar ga makan tempat */
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    
    border-radius: 12px;
}

/* Tombol Pilih File dibuat pas ukurannya */
.upload-btn {
    border: none;
    background: #2563eb;
    color: white;
    padding: 8px 14px;   /* Lebih compact */
    border-radius: 8px;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.2s ease;
    flex-shrink: 0;      /* Mencegah tombol gepeng */
}

.upload-btn:hover {
    background: #1d4ed8;
}

/* Nama File yang Terpilih */
.file-name {
    font-size: 13px;
    color: #64748b;
    font-weight: 500;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis; /* Kalau nama file kepanjangan bakal jadi titik-titik (...) */
}

.doc-link {
    margin-left: auto;   /* PUSH KE KANAN SECARA OTOMATIS */
    margin-top: 0 !important; 
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    font-size: 13px;
    font-weight: 600;
    color: #2563eb;
    background: #eff6ff;
    border-radius: 8px;
    text-decoration: none;
    transition: all 0.2s ease;
    white-space: nowrap;
}

.doc-link:hover {
    background: #dbeafe;
    color: #1d4ed8;
}

.empty-text {
    text-align: center;
    color: #94a3b8;
    font-size: 14px;
    padding: 20px 10px;     /* Padding vertikal dinaikkan dari 10px ke 20px */
}

/* CSS Khusus buat Deskripsi Tugas */
.form-control-deskripsi {
    width: 100% !important;
    min-height: 100px !important;
    padding: 10px 15px !important;
    border: 1px solid #cbd5e1 !important;
    border-radius: 8px !important;
    background-color: #ffffff !important;
    font-size: 14px !important;
    font-family: inherit !important;
    resize: vertical !important;
    margin-bottom: 15px !important; /* INI YANG KURANG BROK! */
    display: block !important; /* Memastikan dia punya baris sendiri */
}

/* Biar pas diklik dia berubah warna border-nya */
.form-control-deskripsi:focus {
    border-color: #0056b3 !important;
    outline: none !important;
    box-shadow: 0 0 0 2px rgba(0, 86, 179, 0.2) !important;
}

</style>
</head>

<body>
<div class="container">
    <div class="input-header">
        <a href="index.php" 
        onclick="localStorage.setItem('targetTab', 'data-ahli');" 
        class="btn-back">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="19" y1="12" x2="5" y2="12"></line>
                <polyline points="12 19 5 12 12 5"></polyline>
            </svg>
            Kembali ke Data Ahli
        </a>

        <div class="header-main">
            <h1 class="header-title">Edit Tenaga Ahli</h1>
            <p class="header-desc">Update data tenaga ahli perusahaan</p>
        </div>
    </div>
        

    <form id="formAhli" action="proses_update.php" method="POST" enctype="multipart/form-data">

        <input type="hidden" name="id" value="<?= $d['id']; ?>">

        <!-- ========================= -->
        <!-- DATA PRIBADI -->
        <!-- ========================= -->

        <div class="card">

            <div class="section-title">
                01. Data Pribadi
            </div>

            <div class="form-grid-profile">

                <div class="form-group">
                    <label>ID PEKERJA</label>
                    <input type="text" name="id_pekerja"
                    value="<?= htmlspecialchars($d['id_pekerja'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label>NAMA LENGKAP</label>
                    <input type="text" name="nama"
                    value="<?= htmlspecialchars($d['nama'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label>KEAHLIAN TENAGA AHLI</label>
                    <select name="keahlian" required>
                        <option value="">-- Pilih Keahlian --</option>
                            <optgroup label="Arsitektur & Landscape">
                                <option value="Ahli Arsitektur">Ahli Arsitektur</option>
                                <option value="Ahli Arsitektur Landscape">Ahli Arsitektur Landscape</option>
                                <option value="Ahli Desain Interior">Ahli Desain Interior</option>
                            </optgroup>
                            <optgroup label="Sipil & Struktur">
                                <option value="Ahli Struktur">Ahli Struktur</option>
                                <option value="Ahli Geoteknik">Ahli Geoteknik</option>
                                <option value="Ahli Jalan & Jembatan">Ahli Jalan & Jembatan</option>
                                <option value="Quantity Surveyor (QS)">Quantity Surveyor (QS) / Estimator</option>
                            </optgroup>
                            <optgroup label="Mekanikal & Elektrikal (MEP)">
                                <option value="Ahli Elektrikal">Ahli Elektrikal</option>
                                <option value="Ahli Mekanikal">Ahli Mekanikal</option>
                                <option value="Ahli Plambing & Sanitasi">Ahli Plambing & Sanitasi</option>
                            </optgroup>
                            <optgroup label="Lingkungan & Manajemen">
                                <option value="Ahli Lingkungan / AMDAL">Ahli Lingkungan / AMDAL</option>
                                <option value="Ahli K3 Konstruksi">Ahli K3 Konstruksi</option>
                                <option value="Ahli Manajemen Konstruksi">Ahli Manajemen Konstruksi</option>
                            </optgroup>
                            <optgroup label="Ukur & Studio Pendukung">
                                <option value="Ahli Geodesi / Topografi">Ahli Geodesi / Topografi</option>
                                <option value="Drafter CAD">Drafter CAD</option>
                                <option value="BIM Modeler">BIM Modeler</option>
                            </optgroup>
                    </select>
                </div>

                <div class="form-group">
                    <label>EMAIL</label>
                    <input type="email" name="email"
                    value="<?= htmlspecialchars($d['email'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label>NO HP</label>
                    <input type="text" name="no_hp"
                    value="<?= htmlspecialchars($d['no_hp'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label>STATUS</label>

                    <select name="status_pegawai">

                        <option value="Tetap"
                        <?= ($d['status_pegawai'] ?? '') == 'Tetap' ? 'selected' : ''; ?>>
                        Tetap
                        </option>

                        <option value="Kontrak"
                        <?= ($d['status_pegawai'] ?? '') == 'Kontrak' ? 'selected' : ''; ?>>
                        Kontrak
                        </option>

                    </select>
                </div>

                <div class="form-group">
                    <label>NIK</label>
                    <input type="text" name="nik"
                    value="<?= htmlspecialchars($d['nik'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label>NPWP</label>
                    <input type="text" name="npwp"
                    value="<?= htmlspecialchars($d['npwp'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label>TTL</label>
                    <input type="text" name="ttl"
                    value="<?= htmlspecialchars($d['ttl'] ?? ''); ?>">
                </div>

            </div>

            <div class="form-group" style="margin-top:20px;">
                <label>ALAMAT LENGKAP</label>

                <textarea name="alamat_lengkap" rows="4"><?= htmlspecialchars($d['alamat_lengkap'] ?? ''); ?></textarea>
            </div>

            <div class="form-group" style="margin-top:20px;">

                <label>FOTO PROFILE</label>

                <input 
                type="hidden" 
                name="old_file_foto" 
                value="<?= htmlspecialchars($d['file_foto'] ?? '') ?>">

                <!-- INPUT FILE -->
                <input 
                type="file" 
                name="file_foto"
                id="photoInput"
                accept="image/*"
                hidden>

                <!-- CUSTOM AREA -->
                <div class="photo-upload-wrapper">

                    <!-- PREVIEW -->
                    <div class="photo-preview-box">

                        <?php if(!empty($d['file_foto'])): ?>

                            <img
                            id="photoPreview"
                            src="uploads/foto/<?= htmlspecialchars($d['file_foto']); ?>"
                            class="photo-preview">

                        <?php else: ?>

                            <img
                            id="photoPreview"
                            src="https://via.placeholder.com/140x140?text=No+Photo"
                            class="photo-preview">

                        <?php endif; ?>

                    </div>

                    <!-- INFO -->
                    <div class="photo-upload-info">

                        <h4>Foto Profile Tenaga Ahli</h4>

                        <p>
                            Upload foto formal dengan background bersih.
                            Format JPG / PNG maksimal 5MB.
                        </p>

                        <button
                        type="button"
                        class="btn-upload-photo"
                        onclick="document.getElementById('photoInput').click()">

                        Pilih Foto Baru

                        </button>

                        <span id="photoFileName" class="photo-file-name">
                            Belum ada file dipilih
                        </span>

                    </div>

                </div>

            </div>

        </div>

<!-- ========================= -->
<!-- PENDIDIKAN -->
<!-- ========================= -->

<div class="card">

    <div class="section-title">
        02. Pendidikan
    </div>

    <div id="edu-container">

        <?php while($e = mysqli_fetch_assoc($q_edu)): ?>

        <div class="dynamic-item">

            <button 
                type="button" 
                class="btn-remove-entry"
                onclick="this.closest('.dynamic-item').remove()" 
                title="Hapus">
            </button>

            <div class="form-grid">

                <div class="form-group">
                    <label>Jenjang</label>
                    <input type="text" name="jenjang[]"
                    value="<?= htmlspecialchars($e['jenjang']); ?>">
                </div>

                <div class="form-group">
                    <label>Instansi</label>
                    <input type="text" name="institusi[]"
                    value="<?= htmlspecialchars($e['institusi']); ?>">
                </div>

                <div class="form-group">
                    <label>Jurusan</label>
                    <input type="text" name="jurusan[]"
                    value="<?= htmlspecialchars($e['jurusan']); ?>">
                </div>

                <div class="form-group">
                    <label>Tahun Lulus</label>

                    <input type="number"
                    name="tahun_lulus[]"
                    min="1900"
                    max="2099"
                    placeholder="2026"
                    value="<?= htmlspecialchars($e['tahun_lulus']); ?>">
                </div>

                <div class="form-group">
                    <label>File Ijazah</label>

                    <input type="hidden"
                    name="old_ijazah_file[]"
                    value="<?= htmlspecialchars($e['ijazah_file'] ?? '') ?>">

                    <div class="modern-upload">

                        <input
                        type="file"
                        name="ijazah_file[]"
                        class="file-input"
                        hidden>

                        <button
                        type="button"
                        class="upload-btn"
                        onclick="this.previousElementSibling.click()">

                        Upload File

                        </button>

                        <span class="file-name">
                            Belum ada file dipilih
                        </span>

                    </div>

                    <?php if(!empty($e['ijazah_file'])): ?>

                        <div style="margin-top:8px;">

                            <a
                                href="uploads/ijazah/<?= htmlspecialchars($e['ijazah_file']); ?>"
                                target="_blank"
                                class="doc-link">

                                Lihat Dokumen Saat Ini →

                                </a>

                        </div>

                    <?php endif; ?>

                </div>

            </div>

        </div>

        <?php endwhile; ?>

    </div>

    <button type="button"
    class="btn-add"
    onclick="addEducation()">
    + Tambah Pendidikan
    </button>

</div>

        <!-- ========================= -->
        <!-- SERTIFIKASI -->
        <!-- ========================= -->

        <div class="card">

            <div class="section-title">
                03. Sertifikasi
            </div>

            <div id="cert-container">

                <?php 
                while($c = mysqli_fetch_assoc($q_cert)): 
                    // ==========================================
                    // PENTING: DEFINE LOGIC-NYA DI SINI BROK!
                    // ==========================================
                    $is_seumur_hidup = (empty($c['masa_berlaku']) || $c['masa_berlaku'] == '0000-00-00');
                    $val_masa_berlaku = $is_seumur_hidup ? '' : $c['masa_berlaku'];
                    
                    // Jaga-jaga kalau tanggal terbit kosong / bernilai default DB
                    $val_tanggal_terbit = (!empty($c['tanggal_terbit']) && $c['tanggal_terbit'] != '0000-00-00') ? $c['tanggal_terbit'] : '';
                ?>

                <div class="dynamic-item">

                    <button 
                        type="button" 
                        class="btn-remove-entry"
                        onclick="this.closest('.dynamic-item').remove()" 
                        title="Hapus">
                    </button>

                    <div class="form-grid">

                        <div class="form-group">
                            <label>Nama Sertifikasi</label>
                            <input type="text" name="nama_sertifikasi[]"
                            value="<?= htmlspecialchars($c['nama_sertifikasi']); ?>">
                        </div>

                        <div class="form-group">
                            <label>Penerbit</label>
                            <input type="text" name="penerbit[]"
                            value="<?= htmlspecialchars($c['penerbit']); ?>">
                        </div>

                        <div class="form-group">
                            <label>Tanggal Terbit</label>
                            <input type="date" name="tanggal_terbit[]"
                            value="<?= htmlspecialchars($val_tanggal_terbit); ?>">
                        </div>

                        <div class="form-group">
                            <label>MASA BERLAKU</label>
                            <input type="date" name="masa_berlaku[]" class="form-control input-masa-berlaku" 
                                value="<?= htmlspecialchars($val_masa_berlaku); ?>"
                                style="<?= $is_seumur_hidup ? 'pointer-events: none; background-color: rgb(241, 245, 249); opacity: 0.6;' : ''; ?>">
                            
                            <label class="checkbox-seumur-container">
                                <input type="checkbox" class="chk-seumur-hidup" onchange="toggleMasaBerlaku(this)" <?= $is_seumur_hidup ? 'checked' : ''; ?>>
                                <span class="checkbox-label">SEUMUR HIDUP</span>
                            </label>
                        </div>

                        <div class="form-group">
                            <label>File Sertifikasi</label>

                            <input type="hidden"
                            name="old_sertifikat_file[]"
                            value="<?= htmlspecialchars($c['file_sertifikat'] ?? '') ?>">

                            <div class="modern-upload">

                                <input
                                type="file"
                                name="file_sertifikat[]"
                                class="file-input"
                                onchange="updateFileName(this)"
                                hidden>

                                <button
                                type="button"
                                class="upload-btn"
                                onclick="this.previousElementSibling.click()">

                                Upload Sertifikat

                                </button>

                                <span class="file-name">
                                    Belum ada file dipilih
                                </span>

                            </div>

                            <?php if(!empty($c['file_sertifikat'])): ?>

                                <div style="margin-top:8px;">

                                    <a
                                        href="uploads/sertifikasi/<?= htmlspecialchars($c['file_sertifikat']); ?>"
                                        target="_blank"
                                        class="doc-link">

                                        Lihat Sertifikat Saat Ini →

                                    </a>

                                </div>

                            <?php endif; ?>
                        </div>

                    </div>

                </div>

                <?php endwhile; ?>

            </div>

            <button type="button"
            class="btn-add"
            onclick="addCertification()">
            + Tambah Sertifikasi
            </button>

        </div>

        <!-- ========================= -->
        <!-- PENGALAMAN -->
        <!-- ========================= -->

        <div class="card">

            <div class="section-title">
                04. Pengalaman Kerja
            </div>

            <div id="work-container">

                <?php while($w = mysqli_fetch_assoc($q_work)): ?>

                <div class="dynamic-item">

                    <button 
                        type="button" 
                        class="btn-remove-entry"
                        onclick="this.closest('.dynamic-item').remove()" 
                        title="Hapus">
                    </button>

                    <div class="form-grid">

                        <div class="form-group">
                            <label>Nama Perusahaan</label>
                            <input type="text" name="nama_perusahaan[]"
                            value="<?= htmlspecialchars($w['nama_perusahaan']); ?>">
                        </div>

                        <div class="form-group">
                            <label>Jabatan</label>
                            <input type="text" name="jabatan_perusahaan[]"
                            value="<?= htmlspecialchars($w['jabatan_perusahaan']); ?>">
                        </div>

                        <div class="form-group">
                            <label>Tanggal Mulai</label>
                            <input type="date" name="tanggal_mulai[]"
                            value="<?= htmlspecialchars($w['tanggal_mulai']); ?>">
                        </div>

                        <div class="form-group">
                            <label>Tanggal Selesai</label>
                            <input type="date" name="tanggal_selesai[]"
                            value="<?= htmlspecialchars($w['tanggal_selesai']); ?>">
                        </div>

                        <div class="form-group">
                            <label>Deskripsi Tugas</label>
                            <textarea name="deskripsi_tugas[]" class="form-control-deskripsi" rows="4"><?= htmlspecialchars($w['deskripsi_tugas']); ?></textarea>
                        </div>

                    </div>

                </div>

                <?php endwhile; ?>

            </div>

            <button type="button"
            class="btn-add"
            onclick="addWork()">
            + Tambah Pengalaman
            </button>

        </div>

        <!-- ========================= -->
        <!-- REFERENSI -->
        <!-- ========================= -->

        <div class="card">

            <div class="section-title">
                05. Referensi
            </div>

            <div id="ref-container">

                <?php while($r = mysqli_fetch_assoc($q_ref)): ?>

                <div class="dynamic-item">

                   <button 
                        type="button" 
                        class="btn-remove-entry"
                        onclick="this.closest('.dynamic-item').remove()" 
                        title="Hapus">
                    </button>

                    <div class="form-grid">

                        <div class="form-group">
                            <label>Nama Pemberi Referensi</label>
                            <input type="text"
                            name="nama_pemberi_referensi[]"
                            value="<?= htmlspecialchars($r['nama_pemberi_referensi']); ?>">
                        </div>

                        <div class="form-group">
                            <label>Jabatan Pemberi</label>
                            <input type="text"
                            name="jabatan_pemberi[]"
                            value="<?= htmlspecialchars($r['jabatan_pemberi']); ?>">
                        </div>

                        <div class="form-group">
                            <label>Kontak Pemberi</label>
                            <input type="text"
                            name="kontak_pemberi[]"
                            value="<?= htmlspecialchars($r['kontak_pemberi']); ?>">
                        </div>

                        <div class="form-group">
                            <label>File Referensi</label>

                            <input type="hidden"
                            name="old_referensi_file[]"
                            value="<?= htmlspecialchars($r['file_referensi'] ?? '') ?>">
                            
                            <div class="modern-upload">

                                <input
                                type="file"
                                name="file_referensi[]"
                                class="file-input"
                                hidden>

                                <button
                                type="button"
                                class="upload-btn"
                                onclick="this.previousElementSibling.click()">

                                Upload Referensi

                                </button>

                                <span class="file-name">
                                    Belum ada file dipilih
                                </span>

                            </div>

                                <?php if(!empty($r['file_referensi'])): ?>

                                    <div style="margin-top:8px;">

                                        <a
                                            href="uploads/referensi/<?= htmlspecialchars($r['file_referensi']); ?>"
                                            target="_blank"
                                            class="doc-link">

                                            Lihat Referensi Saat Ini →

                                        </a>

                                    </div>

                                <?php endif; ?>
                        </div>

                    </div>

                </div>

                <?php endwhile; ?>

            </div>

            <button type="button"
            class="btn-add"
            onclick="addReference()">
            + Tambah Referensi
            </button>

        </div>

        <button type="submit"
        name="update"
        class="btn-save">
        SIMPAN PERUBAHAN
        </button>

    </form>

</div>

<script>
function addEducation(){

    document.getElementById('edu-container').insertAdjacentHTML('beforeend',`

    <div class="dynamic-item">

        <button 
            type="button" 
            class="btn-remove-entry"
            onclick="this.closest('.dynamic-item').remove()" 
            title="Hapus">
        </button>

        <div class="form-grid">

            <div class="form-group">
                <label>Jenjang</label>
                <input type="text" name="jenjang[]">
            </div>

            <div class="form-group">
                <label>Institusi</label>
                <input type="text" name="institusi[]">
            </div>

            <div class="form-group">
                <label>Jurusan</label>
                <input type="text" name="jurusan[]">
            </div>

            <div class="form-group">
                <label>Tahun Lulus</label>
                <input type="number" 
                name="tahun_lulus[]" 
                min="1900" 
                max="2099"
                placeholder="2026">
            </div>

            <div class="form-group">
                <label>File Ijazah</label>
                <input type="file" name="ijazah_file[]">
            </div>

        </div>

    </div>

    `);

}

function addCertification(){

    document.getElementById('cert-container').insertAdjacentHTML('beforeend',`

    <div class="dynamic-item">

        <button 
            type="button" 
            class="btn-remove-entry"
            onclick="this.closest('.dynamic-item').remove()" 
            title="Hapus">
        </button>

        <div class="form-grid">

            <div class="form-group">
                <label>Nama Sertifikasi</label>
                <input type="text" name="nama_sertifikasi[]">
            </div>

            <div class="form-group">
                <label>Penerbit</label>
                <input type="text" name="penerbit[]">
            </div>

            <div class="form-group">
                <label>Tanggal Terbit</label>
                <input type="date" name="tanggal_terbit[]">
            </div>

            <div class="form-group">
                <label>Masa Berlaku</label>
                <input type="date" name="masa_berlaku[]">
            </div>

            <div class="form-group">
                <label>File Sertifikat</label>
                <input type="file" name="file_sertifikat[]">
            </div>

        </div>

    </div>

    `);

}

function addWork(){

    document.getElementById('work-container').insertAdjacentHTML('beforeend',`

    <div class="dynamic-item">

        <button 
            type="button" 
            class="btn-remove-entry"
            onclick="this.closest('.dynamic-item').remove()" 
            title="Hapus">
        </button>

        <div class="form-grid">

            <div class="form-group">
                <label>Nama Perusahaan</label>
                <input type="text" name="nama_perusahaan[]">
            </div>

            <div class="form-group">
                <label>Jabatan</label>
                <input type="text" name="jabatan_perusahaan[]">
            </div>

            <div class="form-group">
                <label>Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai[]">
            </div>

            <div class="form-group">
                <label>Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai[]">
            </div>

            <div class="form-group">
                <label>Deskripsi Tugas</label>
                <textarea name="deskripsi_tugas[]"></textarea>
            </div>

        </div>

    </div>

    `);

}

function addReference(){

    document.getElementById('ref-container').insertAdjacentHTML('beforeend',`

    <div class="dynamic-item">

        <button 
            type="button" 
            class="btn-remove-entry"
            onclick="this.closest('.dynamic-item').remove()" 
            title="Hapus">
        </button>

        <div class="form-grid">

            <div class="form-group">
                <label>Nama Pemberi Referensi</label>
                <input type="text" name="nama_pemberi_referensi[]">
            </div>

            <div class="form-group">
                <label>Jabatan Pemberi</label>
                <input type="text" name="jabatan_pemberi[]">
            </div>

            <div class="form-group">
                <label>Kontak Pemberi</label>
                <input type="text" name="kontak_pemberi[]">
            </div>

            <div class="form-group">
                <label>File Referensi</label>
                <input type="file" name="file_referensi[]">
            </div>

        </div>

    </div>

    `);

}

// =========================
// AUTO CREATE FORM
// =========================

document.addEventListener("DOMContentLoaded", function(){

    if(document.getElementById('edu-container').children.length === 0){
        addEducation();
    }

    if(document.getElementById('cert-container').children.length === 0){
        addCertification();
    }

    if(document.getElementById('work-container').children.length === 0){
        addWork();
    }

    if(document.getElementById('ref-container').children.length === 0){
        addReference();
    }

});

function showAlert(message){

    // hapus alert lama kalau ada
    const oldAlert = document.querySelector(".custom-alert");

    if(oldAlert){
        oldAlert.remove();
    }

    // bikin element alert
    const alertBox = document.createElement("div");

    alertBox.className = "custom-alert";

    alertBox.innerHTML = `

        <div class="custom-alert-title">
            Upload Gagal
        </div>

        <div class="custom-alert-text">
            ${message}
        </div>

    `;

    document.body.appendChild(alertBox);

    // auto hilang
    setTimeout(() => {
        alertBox.remove();
    }, 3500);

}

// =========================
// VALIDASI UKURAN FILE
// =========================

console.log("VALIDATOR ACTIVE");

const maxSize = 5 * 1024 * 1024; // 5MB

document.getElementById("formAhli").addEventListener("submit", function(e){

    // ambil semua input file
    const fileInputs = document.querySelectorAll('input[type="file"]');

    for(let input of fileInputs){

        // kalau ada file dipilih
        if(input.files.length > 0){

            for(let file of input.files){

                // cek ukuran file
                if(file.size > maxSize){

                    showAlert(
                        `File "${file.name}" melebihi batas maksimal 5MB`
                    );

                    e.preventDefault();
                    return;
                }

            }

        }

    }

});

// =========================
// LIVE PHOTO PREVIEW
// =========================

const photoInput = document.getElementById("photoInput");
const photoPreview = document.getElementById("photoPreview");
const photoFileName = document.getElementById("photoFileName");

photoInput.addEventListener("change", function(){

    const file = this.files[0];

    if(file){

        // ubah preview realtime
        const reader = new FileReader();

        reader.onload = function(e){

            photoPreview.src = e.target.result;

        }

        reader.readAsDataURL(file);

        // tampilkan nama file
        photoFileName.textContent = file.name;

    }

});

// =========================
// SHOW FILE NAME
// =========================

document.querySelectorAll('.file-input').forEach(input => {

    input.addEventListener('change', function(){

        const fileName = this.files[0]
            ? this.files[0].name
            : 'Belum ada file dipilih';

        this.parentElement.querySelector('.file-name')
            .textContent = fileName;

    });

});

// SOLUSI PAMUNGKAS: Paksa halaman bergerak saat roda mouse diputar
window.addEventListener('wheel', function(e) {
    // Jika browser mendeteksi putaran roda mouse, paksa scroll halaman secara manual
    document.documentElement.scrollTop += e.deltaY;
}, { passive: true });

function updateFileName(input) {
    let fileName = input.files[0] ? input.files[0].name : "Belum ada file dipilih";
    input.closest('.modern-upload').querySelector('.file-name').innerText = fileName;
}
</script>
</body>
</html>
<?php
session_start();

if(!isset($_SESSION['login']) || $_SESSION['role'] != 'admin'){
    header("Location: landing.php");
    exit;
}

include 'config/koneksi.php';

if (!isset($_GET['id'])) {
    die("ID tidak ditemukan");
}

$id = mysqli_real_escape_string($koneksi, $_GET['id']);

// AMBIL DATA UTAMA
$q = mysqli_query($koneksi, "SELECT * FROM tenaga_ahli WHERE id='$id'");
$d = mysqli_fetch_assoc($q);

if (!$d) {
    die("Data tenaga ahli tidak ditemukan di Database.");
}

// AMBIL DATA RELASI
$q_edu  = mysqli_query($koneksi, "SELECT * FROM pendidikan WHERE id_ahli='$id'");
$q_cert = mysqli_query($koneksi, "SELECT * FROM sertifikasi WHERE id_ahli='$id'");
$q_work = mysqli_query($koneksi, "SELECT * FROM pengalaman_kerja WHERE id_ahli='$id'");
$q_ref  = mysqli_query($koneksi, "SELECT * FROM referensi WHERE id_ahli='$id'");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Tenaga Ahli</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=1.1">
    <style>
        /* =========================================
           1. WRAPPER & LAYOUT UTAMA
           ========================================= */
        .data-diri-wrapper { display: flex; flex-direction: column; gap: 24px; margin-top: 16px; }
        .data-diri-top { display: flex; gap: 32px; align-items: flex-start; }
        .fields-column { flex-grow: 1; display: flex; flex-direction: column; gap: 16px; }
        .data-diri-bottom { display: flex; flex-direction: column; gap: 16px; border-top: 1px solid #f1f5f9; padding-top: 24px; }
        
        /* =========================================
           2. AREA UPLOAD FOTO
           ========================================= */
        .photo-column { flex-shrink: 0; display: flex; flex-direction: column; gap: 8px; margin-top: -2px; }
        .photo-upload-box {
            border: 2px dashed #cbd5e1; border-radius: 12px; width: 100%; min-width: 140px; aspect-ratio: 3 / 4;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            background-color: #f8fafc; cursor: pointer; color: #64748b; transition: all 0.2s ease;
            position: relative; overflow: hidden;
        }
        .photo-upload-box:hover { border-color: #3b82f6; background-color: #f0f9ff; }
        .photo-upload-box svg { margin-bottom: 12px; color: #94a3b8; }
        .photo-upload-box span { font-weight: 600; font-size: 14px; color: #334155; }
        .photo-upload-box small { font-size: 11px; margin-top: 4px; }
        .photo-options { font-size: 11px; margin-top: -2px; text-align: center; }

        /* =========================================
           3. FORM INPUT
           ========================================= */
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; align-items: flex-start; }
        .form-group { display: flex; flex-direction: column; gap: 6px; }
        .form-group label { font-size: 12px; font-weight: 700; color: #475569; text-transform: uppercase; letter-spacing: 0.5px; }
        .form-group input, .form-group select, .form-group textarea {
            padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; color: #1e293b; outline: none; transition: border-color 0.2s;
        }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus { border-color: #3b82f6; }
        .input-inline-container { display: flex; align-items: center; gap: 8px; }
        .input-inline-container input { flex: 1; height: 44px; padding: 0 15px; border: 1px solid #cbd5e0; border-radius: 6px; box-sizing: border-box; }
        
        .btn-attach {
            height: 48px; padding: 0 16px; background: #f8fafc; border: 1px dashed #a0aec0; color: #4a5568;
            border-radius: 6px; cursor: pointer; font-size: 0.85rem; white-space: nowrap; transition: 0.2s ease;
        }
        .btn-attach:hover { background: #edf2f7; border-color: #3182ce; color: #3182ce; }
        
        .upload-full-column {
            width: 100%; height: 44px; border: 1px dashed #a0aec0; border-radius: 6px; background: #f8fafc;
            display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.3s ease; box-sizing: border-box;
        }
        .upload-full-column:hover { border-color: #3182ce; background: #ebf8ff; color: #3182ce; }
        .badge-opsional { font-size: 10px; padding: 1px 5px; background: #edf2f7; color: #718096; border-radius: 3px; font-weight: bold; }
        .file-status:empty { display: none; }
        .file-status { display: block; margin-top: 6px; font-size: 12px; color: #3166b0; font-weight: 500; }

        /* =========================================
           4. EDIT-SPECIFIC CSS
           ========================================= */
        .doc-preview-card {
            display: flex; align-items: center; justify-content: space-between; margin-top: 8px;
        }
        .doc-preview-card a { font-size: 12px; font-weight: 600; color: #1d4ed8; text-decoration: none; display: flex; align-items: center; gap: 6px; }
        .doc-preview-card a:hover { text-decoration: underline; }
        .dynamic-entry-item {
            border: 1px solid #e2e8f0; background: #ffffff; border-radius: 12px; padding: 24px; margin-bottom: 18px; position: relative;
        }
        .btn-remove-entry {
            position: absolute; top: 15px; right: 15px; width: 32px; height: 32px; border-radius: 8px; background: #fff1f2; border: none; color: #e11d48;
            display: flex; align-items: center; justify-content: center; cursor: pointer; transition: 0.2s;
        }
        .btn-remove-entry:hover { background: #fb7185; color: white; transform: rotate(90deg); }
        .btn-add-dashed {
            width: 100%; border: 2px dashed #cbd5e1; background: #fff; color: #475569; border-radius: 12px; padding: 14px;
            cursor: pointer; font-weight: 600; font-size: 14px; margin-top: 8px; transition: all 0.2s; display: flex; align-items: center; justify-content: center;
        }
        .btn-add-dashed:hover { border-color: #2563eb; color: #2563eb; background: #f0f5ff; }
        .entry-badge { background: #e0f2fe; color: #0284c7; padding: 4px 10px; border-radius: 4px; font-size: 12px; font-weight: 600; }
        .grid-form { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .full-width { grid-column: 1 / -1; }
        .btn-upload-primary { display: inline-block; padding: 8px 16px; background: #3b82f6; color: white; border-radius: 6px; cursor: pointer; font-size: 12px; font-weight: bold; }
        .custom-file-uploader-box { display: flex; align-items: center; gap: 10px; border: 1px solid #cbd5e1; padding: 10px; border-radius: 8px; }
        .display-filename-info { font-size: 12px; color: #64748b; }
        .btn-submit-full {
            position: fixed; right: 40px; bottom: 40px; border: none; background: #2563eb; color: white; padding: 16px 36px;
            border-radius: 12px; font-weight: 700; font-size: 15px; cursor: pointer; box-shadow: 0 10px 25px -5px rgba(37, 99, 235, 0.4); z-index: 999;
        }

        @media (max-width: 768px) { 
            .form-row, .grid-form, .inner-grid { grid-template-columns: 1fr; display: flex; flex-direction: column; gap: 15px; } 
            .data-diri-top { flex-direction: column; align-items: center; }
        }

        /* 1. Hapus flex-end biar dia bisa narik dari kiri ke kanan */
        .form-actions-footer {
            display: flex;
            justify-content: center; /* Posisikan button di tengah (opsional, bisa hapus juga) */
            margin-top: 32px;
            padding-top: 24px;
            border-top: 2px dashed #cbd5e1;
        }

        /* 2. Ubah width jadi 100% biar dia lebar mentok kiri-kanan */
        .btn-submit-full {
            position: static !important;
            background: #2563eb !important; 
            color: white !important; 
            padding: 16px 40px !important;
            border-radius: 12px !important; 
            font-weight: 700 !important; 
            font-size: 15px !important; 
            cursor: pointer !important; 
            border: none !important;
            width: 100% !important; /* SEKARANG DIA FULL WIDTH */
            max-width: 100%;        /* Memastikan tidak melebihi container */
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2) !important;
            transition: all 0.2s ease !important;
            text-align: center;      /* Biar teks di dalem tombol tetep di tengah */
        }

        .btn-submit-full:hover { 
            background: #1d4ed8 !important; 
            transform: translateY(-2px); 
        }

        /* Di mobile tetep full width, aman */
        @media (max-width: 768px) { 
            .form-row, .grid-form { grid-template-columns: 1fr; } 
            .data-diri-top { flex-direction: column; align-items: center; }
            /* Gak perlu ubah apa-apa lagi di sini karena desktop udah 100% */
        }

        /* Styling Badge Biru */
        .ref-header-blue {
            color: #2563eb !important; /* Warna biru */
            background-color: #eff6ff !important; /* Background biru muda tipis */
            border: 1px solid #dbeafe !important;
        }

        /* Indentasi untuk Section Referensi */
        .ref-section-wrapper {
            padding-left: 20px !important; /* "Menjorok" ke dalam */
            padding-right: 10px;
            margin-top: 15px;
            border-top: 1px dashed #cbd5e1;
            padding-top: 15px;
        }
    </style>
</head>

<body class="input-page">

    <div class="input-layout">
        <div class="input-header">
            <a href="index.php" class="btn-back">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="19" y1="12" x2="5" y2="12"></line>
                    <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
                Kembali ke Dashboard
            </a>
            <div class="header-main">
                <h1 class="header-title">Edit Tenaga Ahli</h1>
                <p class="header-desc">Perbarui data profesional tenaga ahli perusahaan</p>
            </div>
        </div>

        <form action="proses_update.php" method="POST" enctype="multipart/form-data" novalidate>
            <input type="hidden" name="id" value="<?= $d['id']; ?>">

            <section class="card">
                <div class="section-title">01. Data Pribadi</div>
                
                <div class="form-group" style="margin-bottom: 16px;">
                    <label>ID PEGAWAI</label>
                    <input type="text" name="id_pekerja" value="<?= htmlspecialchars($d['id_pekerja'] ?? ''); ?>" readonly style="background:#f8fafc; color:#0f172a; font-weight:700; cursor:not-allowed;">
                </div>

                <div class="data-diri-wrapper">
                    <div class="data-diri-top">
                        <div class="photo-column">
                            <input type="hidden" name="old_file_foto" value="<?= htmlspecialchars($d['file_foto'] ?? '') ?>">
                            <div class="photo-upload-box" onclick="document.getElementById('in-foto').click()">
                                <?php if(!empty($d['file_foto'])): ?>
                                    <img id="preview-foto-img" src="uploads/foto/<?= htmlspecialchars($d['file_foto']); ?>" style="width:100%; height:100%; object-fit:cover; position:absolute; top:0; left:0; border-radius: 10px;">
                                <?php else: ?>
                                    <div class="upload-placeholder">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path>
                                            <circle cx="12" cy="13" r="4"></circle>
                                        </svg>
                                        <p style="margin: -2px 0 0; font-size: 12px;">Pilih Foto</p>
                                        <span style="font-size: 9px; opacity: 0.7;">(3:4)</span>
                                    </div>
                                    <img id="preview-foto-img" style="display:none; width:100%; height:100%; object-fit:cover; position:absolute; top:0; left:0; border-radius: 10px;">
                                <?php endif; ?>
                            </div>
                            <div class="photo-options"><p style="margin: 0; color: #94a3b8; font-size: 10px;">Max 2MB (JPG/PNG)</p></div>
                        </div>

                        <div class="fields-column">
                            <input type="file" id="in-foto" name="file_foto" hidden accept="image/*" onchange="previewImage(this)">
                            <div class="form-row">
                                <div class="form-group">
                                    <label>NAMA LENGKAP</label>
                                    <input type="text" name="nama" value="<?= htmlspecialchars($d['nama'] ?? ''); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>KEAHLIAN TENAGA AHLI</label>
                                    <select name="keahlian" required>
                                        <option value="">-- Pilih Keahlian --</option>
                                        <?php $kl = $d['keahlian'] ?? ''; ?>
                                        <optgroup label="Arsitektur & Landscape">
                                            <option value="Ahli Arsitektur" <?= $kl == 'Ahli Arsitektur'?'selected':'';?>>Ahli Arsitektur</option>
                                            <option value="Ahli Arsitektur Landscape" <?= $kl == 'Ahli Arsitektur Landscape'?'selected':'';?>>Ahli Arsitektur Landscape</option>
                                            <option value="Ahli Desain Interior" <?= $kl == 'Ahli Desain Interior'?'selected':'';?>>Ahli Desain Interior</option>
                                        </optgroup>
                                        <optgroup label="Sipil & Struktur">
                                            <option value="Ahli Struktur" <?= $kl == 'Ahli Struktur'?'selected':'';?>>Ahli Struktur</option>
                                            <option value="Ahli Geoteknik" <?= $kl == 'Ahli Geoteknik'?'selected':'';?>>Ahli Geoteknik</option>
                                            <option value="Ahli Jalan & Jembatan" <?= $kl == 'Ahli Jalan & Jembatan'?'selected':'';?>>Ahli Jalan & Jembatan</option>
                                            <option value="Quantity Surveyor (QS)" <?= $kl == 'Quantity Surveyor (QS)'?'selected':'';?>>Quantity Surveyor (QS) / Estimator</option>
                                        </optgroup>
                                        <optgroup label="Mekanikal & Elektrikal (MEP)">
                                            <option value="Ahli Elektrikal" <?= $kl == 'Ahli Elektrikal'?'selected':'';?>>Ahli Elektrikal</option>
                                            <option value="Ahli Mekanikal" <?= $kl == 'Ahli Mekanikal'?'selected':'';?>>Ahli Mekanikal</option>
                                            <option value="Ahli Plambing & Sanitasi" <?= $kl == 'Ahli Plambing & Sanitasi'?'selected':'';?>>Ahli Plambing & Sanitasi</option>
                                        </optgroup>
                                        <optgroup label="Lingkungan & Manajemen">
                                            <option value="Ahli Lingkungan / AMDAL" <?= $kl == 'Ahli Lingkungan / AMDAL'?'selected':'';?>>Ahli Lingkungan / AMDAL</option>
                                            <option value="Ahli K3 Konstruksi" <?= $kl == 'Ahli K3 Konstruksi'?'selected':'';?>>Ahli K3 Konstruksi</option>
                                            <option value="Ahli Manajemen Konstruksi" <?= $kl == 'Ahli Manajemen Konstruksi'?'selected':'';?>>Ahli Manajemen Konstruksi</option>
                                        </optgroup>
                                        <optgroup label="Ukur & Studio Pendukung">
                                            <option value="Ahli Geodesi / Topografi" <?= $kl == 'Ahli Geodesi / Topografi'?'selected':'';?>>Ahli Geodesi / Topografi</option>
                                            <option value="Drafter CAD" <?= $kl == 'Drafter CAD'?'selected':'';?>>Drafter CAD</option>
                                            <option value="BIM Modeler" <?= $kl == 'BIM Modeler'?'selected':'';?>>BIM Modeler</option>
                                        </optgroup>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label>STATUS PEGAWAI</label>
                                    <select name="status_pegawai">
                                        <?php $st = $d['status_pegawai'] ?? ''; ?>
                                        <option value="Tetap" <?= $st == 'Tetap'?'selected':'';?>>Pegawai Tetap</option>
                                        <option value="Kontrak" <?= $st == 'Kontrak'?'selected':'';?>>Kontrak</option>
                                        <option value="Freelance" <?= $st == 'Freelance'?'selected':'';?>>Freelance</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>TEMPAT, TANGGAL LAHIR</label>
                                    <input type="text" name="ttl" value="<?= htmlspecialchars($d['ttl'] ?? ''); ?>">
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label>NOMOR HP</label>
                                    <input type="text" name="no_hp" value="<?= htmlspecialchars($d['no_hp'] ?? ''); ?>">
                                </div>
                                <div class="form-group">
                                    <label>EMAIL PROFESIONAL</label>
                                    <input type="email" name="email" value="<?= htmlspecialchars($d['email'] ?? ''); ?>">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="data-diri-bottom">
                        <div class="form-row">
                            <div class="form-group">
                                <label>NPWP</label>
                                <input type="hidden" name="old_file_npwp" value="<?= htmlspecialchars($d['file_npwp'] ?? ''); ?>">
                                <div class="input-inline-container">
                                    <input type="text" name="npwp" value="<?= htmlspecialchars($d['npwp'] ?? ''); ?>">
                                    <input type="file" id="file_npwp" name="file_npwp" accept=".pdf,.jpg,.jpeg,.png" hidden onchange="updateFileName(this, 'status_npwp')">
                                    <button type="button" class="btn-attach" onclick="document.getElementById('file_npwp').click()">Ganti NPWP</button>
                                </div>
                                <small id="status_npwp" class="file-status"></small>
                                <?php if(!empty($d['file_npwp'])): ?>
                                    <div class="doc-preview-card">
                                        <a href="uploads/dokumen/<?= $d['file_npwp']; ?>" target="_blank">Lihat File NPWP Saat Ini</a>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="form-group">
                                <label>NIK (NOMOR INDUK KEPENDUDUKAN)</label>
                                <input type="hidden" name="old_file_ktp" value="<?= htmlspecialchars($d['file_ktp'] ?? ''); ?>">
                                <div class="input-inline-container">
                                    <input type="text" name="nik" value="<?= htmlspecialchars($d['nik'] ?? ''); ?>">
                                    <input type="file" id="file_ktp" name="file_ktp" accept=".pdf,.jpg,.jpeg,.png" hidden onchange="updateFileName(this, 'status_ktp')">
                                    <button type="button" class="btn-attach" onclick="document.getElementById('file_ktp').click()">Ganti KTP</button>
                                </div>
                                <small id="status_ktp" class="file-status"></small>
                                <?php if(!empty($d['file_ktp'])): ?>
                                    <div class="doc-preview-card">
                                        <a href="uploads/dokumen/<?= $d['file_ktp']; ?>" target="_blank">Lihat File KTP Saat Ini</a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>BPJS</label>
                                <input type="text" name="bpjs" value="<?= htmlspecialchars($d['bpjs'] ?? ''); ?>">
                            </div>
                            <div class="form-group">
                                <label>PENDIDIKAN TERAKHIR</label>
                                <input type="text" id="pendidikan_terakhir_display" name="pendidikan_terakhir" value="<?= htmlspecialchars($d['pendidikan_terakhir'] ?? ''); ?>" readonly style="background-color: #f3f4f6; cursor: not-allowed;">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>ALAMAT LENGKAP SESUAI KTP</label>
                                <textarea name="alamat_lengkap" class="textarea-alamat" style="height: 140px;"><?= htmlspecialchars($d['alamat_lengkap'] ?? ''); ?></textarea>
                            </div>

                            <div class="form-group" style="justify-content: space-between;">
                                <div class="form-group">
                                    <label>COURSE / PELATIHAN SINGKAT</label>
                                    <input type="text" name="course_singkat" value="<?= htmlspecialchars($d['course_singkat'] ?? ''); ?>">
                                </div>
                                <div style="margin-top: 16px;">
                                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                                        <label style="margin: 0;">SPT TAHUNAN (1 LEMBAR)</label>
                                        <span class="badge-opsional">OPSIONAL</span>
                                    </div>
                                    <input type="hidden" name="old_file_spt" value="<?= htmlspecialchars($d['file_spt'] ?? ''); ?>">
                                    <div class="upload-full-column" onclick="document.getElementById('file_spt').click()">
                                        <input type="file" id="file_spt" name="file_spt" accept=".pdf,.jpg,.jpeg,.png" hidden onchange="updateFileName(this, 'text_spt')">
                                        <span id="text_spt" style="font-weight: 500; font-size: 0.85rem; color: #718096;">+ Klik untuk Ganti File</span>
                                    </div>
                                    <?php if(!empty($d['file_spt'])): ?>
                                        <div class="doc-preview-card">
                                            <a href="uploads/dokumen/<?= $d['file_spt']; ?>" target="_blank">Lihat File SPT Saat Ini</a>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="card">
                <div class="section-title">02. Riwayat Pendidikan</div>
                <div id="edu-container" class="entry-container">
                    <?php while($e = mysqli_fetch_assoc($q_edu)): $unique_id = uniqid(); ?>
                    <div class="dynamic-entry-item">
                        <button type="button" class="btn-remove-entry" onclick="this.closest('.dynamic-entry-item').remove(); updatePendidikanTerakhir();">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6L6 18M6 6l12 12"></path></svg>
                        </button>
                        <div class="entry-header" style="margin-bottom: 15px;"><span class="entry-badge">Riwayat Pendidikan</span></div>
                        <div class="grid-form">
                            <div class="form-group">
                                <label>Jenjang</label>
                                <select name="jenjang[]" required>
                                    <?php $jjg = $e['jenjang'] ?? ''; ?>
                                    <option value="SD" <?= $jjg == 'SD' ? 'selected' : ''; ?>>SD / Sederajat</option>
                                    <option value="SMP" <?= $jjg == 'SMP' ? 'selected' : ''; ?>>SMP / Sederajat</option>
                                    <option value="SMA" <?= $jjg == 'SMA' ? 'selected' : ''; ?>>SMA / Sederajat</option>
                                    <option value="SMK" <?= $jjg == 'SMK' ? 'selected' : ''; ?>>SMK / Sederajat</option>
                                    <option value="D3" <?= $jjg == 'D3' ? 'selected' : ''; ?>>Diploma (D3)</option>
                                    <option value="S1" <?= $jjg == 'S1' ? 'selected' : ''; ?>>Sarjana (S1)</option>
                                    <option value="S2" <?= $jjg == 'S2' ? 'selected' : ''; ?>>Magister (S2)</option>
                                    <option value="S3" <?= $jjg == 'S3' ? 'selected' : ''; ?>>Doktor (S3)</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Nama Institusi</label>
                                <input type="text" name="institusi[]" value="<?= htmlspecialchars($e['institusi'] ?? ''); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Jurusan</label>
                                <input type="text" name="jurusan[]" value="<?= htmlspecialchars($e['jurusan'] ?? ''); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Tahun Lulus</label>
                                <input type="number" name="tahun_lulus[]" value="<?= htmlspecialchars($e['tahun_lulus'] ?? ''); ?>" required>
                            </div>
                            <div class="form-group full-width">
                                <label>Lampiran Ijazah</label>
                                <input type="hidden" name="old_ijazah_file[]" value="<?= htmlspecialchars($e['ijazah_file'] ?? ''); ?>">
                                <div class="custom-file-uploader-box">
                                    <input type="file" id="file-ijazah-<?= $unique_id ?>" name="ijazah_file[]" style="display: none;" onchange="updateFileName(this)">
                                    <label for="file-ijazah-<?= $unique_id ?>" class="btn-upload-primary">Ganti File</label>
                                    <span class="display-filename-info"><?= !empty($e['ijazah_file']) ? $e['ijazah_file'] : 'Belum ada file dipilih'; ?></span>
                                </div>
                                <?php if(!empty($e['ijazah_file'])): ?>
                                    <div class="doc-preview-card" style="width: fit-content; margin-top: 10px;">
                                        <a href="uploads/ijazah/<?= $e['ijazah_file']; ?>" target="_blank">Lihat Ijazah Saat Ini</a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
                <button type="button" class="btn-add-dashed" onclick="addEducation()">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right: 8px;"><path d="M12 5v14M5 12h14"></path></svg>
                    <span>Tambah Riwayat Pendidikan</span>
                </button>
            </section>

            <section class="card">
                <div class="section-title">03. Sertifikat & Lisensi</div>
                <div id="cert-container" class="entry-container">
                    <?php while($c = mysqli_fetch_assoc($q_cert)): $unique_id = uniqid(); ?>
                    <div class="dynamic-entry-item">
                        <button type="button" class="btn-remove-entry" onclick="this.closest('.dynamic-entry-item').remove()">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6L6 18M6 6l12 12"></path></svg>
                        </button>
                        <div class="entry-header" style="margin-bottom: 15px;"><span class="entry-badge">Sertifikasi / Lisensi</span></div>
                        <div class="grid-form">
                            <div class="form-group">
                                <label>Nama Sertifikat</label>
                                <input type="text" name="nama_sertifikasi[]" value="<?= htmlspecialchars($c['nama_sertifikasi'] ?? ''); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Lembaga Penerbit</label>
                                <input type="text" name="penerbit[]" value="<?= htmlspecialchars($c['penerbit'] ?? ''); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>TANGGAL TERBIT</label>
                                <input type="date" name="tanggal_terbit[]" value="<?= htmlspecialchars($c['tanggal_terbit'] ?? ''); ?>" class="input-terbit" onchange="calculateExpiry(this)">
                            </div>
                            <div class="form-group">
                                <label>MASA BERLAKU</label>
                                <div class="input-inline-container">
                                    <?php 
                                    $db_date = $c['masa_berlaku'] ?? ''; 
                                    $is_lifetime = ($db_date == '9999-12-31' || $db_date == ''); 
                                    $input_value = $is_lifetime ? 'Seumur Hidup' : $db_date;
                                    $input_type = $is_lifetime ? 'text' : 'date';
                                    $select_value = $is_lifetime ? 'lifetime' : 'custom';
                                    ?>
                                    <select class="select-durasi" onchange="calculateExpiry(this)" style="width: 50%;">
                                        <option value="">-- Durasi --</option>
                                        <option value="lifetime" <?= $select_value == 'lifetime' ? 'selected' : '' ?>>Seumur Hidup</option>
                                        <option value="3m">3 Bulan</option>
                                        <option value="6m">6 Bulan</option>
                                        <option value="1y">1 Tahun</option>
                                        <option value="2y">2 Tahun</option>
                                        <option value="3y">3 Tahun</option>
                                        <option value="5y">5 Tahun</option>
                                        <option value="custom" <?= $select_value == 'custom' ? 'selected' : '' ?>>Manual</option>
                                    </select>
                                    <input type="<?= $input_type ?>" name="masa_berlaku[]" value="<?= htmlspecialchars($input_value); ?>" class="input-masa-berlaku" <?= $is_lifetime ? 'readonly' : '' ?>>
                                </div>
                            </div>
                            <div class="form-group full-width">
                                <label>Lampiran Sertifikat</label>
                                <input type="hidden" name="old_sertifikat_file[]" value="<?= htmlspecialchars($c['file_sertifikat'] ?? ''); ?>">
                                <div class="custom-file-uploader-box">
                                    <input type="file" id="file-sertifikat-<?= $unique_id ?>" name="file_sertifikat[]" style="display: none;" onchange="updateFileName(this)">
                                    <label for="file-sertifikat-<?= $unique_id ?>" class="btn-upload-primary">Ganti File</label>
                                    <span class="display-filename-info"><?= !empty($c['file_sertifikat']) ? $c['file_sertifikat'] : 'Belum ada file dipilih'; ?></span>
                                </div>
                                <?php if(!empty($c['file_sertifikat'])): ?>
                                    <div class="doc-preview-card" style="width: fit-content; margin-top: 10px;">
                                        <a href="uploads/sertifikasi/<?= $c['file_sertifikat']; ?>" target="_blank">Lihat Sertifikat Saat Ini</a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
                <button type="button" class="btn-add-dashed" onclick="addCertification()">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right: 8px;"><path d="M12 5v14M5 12h14"></path></svg>
                    <span>Tambah Sertifikat / Lisensi</span>
                </button>
            </section>

            <section class="card">
                <div class="section-title">04. Pengalaman Kerja & Referensi</div>
                <div id="work-container" class="entry-container">
                    <?php 
                    if(mysqli_num_rows($q_ref) > 0) mysqli_data_seek($q_ref, 0);
                    while($w = mysqli_fetch_assoc($q_work)): 
                        $r = mysqli_fetch_assoc($q_ref) ?: [];
                        $unique_id = uniqid();
                    ?>
                    <div class="dynamic-entry-item">
                        <button type="button" class="btn-remove-entry" onclick="this.closest('.dynamic-entry-item').remove()">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6L6 18M6 6l12 12"></path></svg>
                        </button>
                        <div class="entry-header" style="margin-bottom: 15px;"><span class="entry-badge">Pengalaman Kerja</span></div>
                        <div class="grid-form">
                            <div class="form-group">
                                <label>NAMA PERUSAHAAN</label>
                                <input type="text" name="nama_perusahaan[]" value="<?= htmlspecialchars($w['nama_perusahaan'] ?? ''); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>JABATAN</label>
                                <input type="text" name="jabatan_perusahaan[]" value="<?= htmlspecialchars($w['jabatan_perusahaan'] ?? ''); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>PEMBERI TUGAS</label>
                                <input type="text" name="pemberi_tugas[]" value="<?= htmlspecialchars($w['pemberi_tugas'] ?? ''); ?>">
                            </div>
                            <div class="form-group">
                                <label>LOKASI PEKERJAAN</label>
                                <input type="text" name="lokasi_pekerjaan[]" value="<?= htmlspecialchars($w['lokasi_pekerjaan'] ?? ''); ?>">
                            </div>
                            <div class="form-group">
                                <label>TANGGAL MULAI</label>
                                <input type="date" name="tanggal_mulai[]" value="<?= htmlspecialchars($w['tanggal_mulai'] ?? ''); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>TANGGAL SELESAI</label>
                                <input type="date" name="tanggal_selesai[]" value="<?= htmlspecialchars($w['tanggal_selesai'] ?? ''); ?>">
                            </div>
                            <div class="form-group full-width">
                                <label>DESKRIPSI TUGAS</label>
                                <textarea name="deskripsi_tugas[]" rows="2"><?= htmlspecialchars($w['deskripsi_tugas'] ?? ''); ?></textarea>
                            </div>
                            
                            <div class="full-width" style="margin-top: 15px; border: 1px dashed #cbd5e1; padding-top: 24px; border-radius: 6px;">
                                <div class="entry-header" style="padding: 0px 24px 0px 24px;"><span class="entry-badge">Referensi & Verifikasi</span></div>
                                <div class="grid-form" style="padding: 0px 24px 24px 24px;">
                                    <div class="form-group">
                                        <label>NAMA PEMBERI</label>
                                        <input type="text" name="nama_pemberi_referensi[]" value="<?= htmlspecialchars($r['nama_pemberi_referensi'] ?? ''); ?>">
                                    </div>
                                    <div class="form-group">
                                        <label>JABATAN PEMBERI</label>
                                        <input type="text" name="jabatan_pemberi[]" value="<?= htmlspecialchars($r['jabatan_pemberi'] ?? ''); ?>">
                                    </div>
                                    <div class="form-group full-width">
                                        <label>FILE REFERENSI</label>
                                        <input type="hidden" name="old_referensi_file[]" value="<?= htmlspecialchars($r['file_referensi'] ?? ''); ?>">
                                        <div class="custom-file-uploader-box">
                                            <input type="file" id="file-referensi-<?= $unique_id ?>" name="file_referensi[]" style="display: none;" onchange="updateFileName(this)">
                                            <label for="file-referensi-<?= $unique_id ?>" class="btn-upload-primary">Ganti File</label>
                                            <span class="display-filename-info"><?= !empty($r['file_referensi']) ? $r['file_referensi'] : 'Belum ada file dipilih'; ?></span>
                                        </div>
                                        <?php if(!empty($r['file_referensi'])): ?>
                                            <div class="doc-preview-card" style="width: fit-content; margin-top: 10px;">
                                                <a href="uploads/referensi/<?= $r['file_referensi']; ?>" target="_blank">Lihat Referensi Saat Ini</a>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
                <button type="button" class="btn-add-dashed" onclick="addWorkExperience()">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right: 8px;"><path d="M12 5v14M5 12h14"></path></svg>
                    <span>Tambah Pengalaman Kerja</span>
                </button>
            </section>

            <div class="form-actions-footer">
                <button type="submit" name="update" class="btn-submit-full">SIMPAN PERUBAHAN DATA</button>
            </div>
        </form>
    </div>

    <script>
        // Preview Foto Profil
        function previewImage(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    let img = document.getElementById('preview-foto-img');
                    img.src = e.target.result;
                    img.style.display = 'block';
                    let placeholder = document.querySelector('.upload-placeholder');
                    if(placeholder) placeholder.style.display = 'none';
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        // Teks Nama File
        function updateFileName(input, textId = null) {
            let fileName = input.files[0] ? input.files[0].name : "Belum ada file dipilih";
            if (textId) {
                let el = document.getElementById(textId);
                if(el) el.innerText = fileName;
            } else {
                let parent = input.closest('.custom-file-uploader-box');
                if(parent) {
                    let display = parent.querySelector('.display-filename-info');
                    if(display) display.textContent = fileName;
                }
            }
        }

        // Logic Durasi Sertifikat
        function calculateExpiry(element) {
            const container = element.closest('.dynamic-entry-item'); 
            const tglTerbitInput = container.querySelector('.input-terbit');
            const dateInput = container.querySelector('.input-masa-berlaku');
            const duration = element.value;

            if (duration === 'lifetime') {
                dateInput.type = 'text';
                dateInput.value = 'Seumur Hidup';
                dateInput.readOnly = true;
                return;
            } 

            dateInput.type = 'date';
            dateInput.readOnly = false;

            if (duration === 'custom') {
                dateInput.value = '';
                dateInput.focus();
                return;
            }

            if (duration !== '') {
                if (!tglTerbitInput.value) {
                    alert("Silakan isi Tanggal Terbit terlebih dahulu!");
                    element.value = '';
                    dateInput.value = ''; 
                    return;
                }
                let date = new Date(tglTerbitInput.value);
                if (duration.includes('y')) {
                    date.setFullYear(date.getFullYear() + parseInt(duration));
                } else if (duration.includes('m')) {
                    date.setMonth(date.getMonth() + parseInt(duration));
                }
                dateInput.value = date.toISOString().split('T')[0];
            } else {
                dateInput.value = '';
            }
        }

        // Auto Update Pendidikan
        function updatePendidikanTerakhir() {
            const entries = document.querySelectorAll('#edu-container .dynamic-entry-item');
            const jenjangWeight = {
                "SD": 1,
                "SMP": 2,
                "SMA": 3,
                "SMK": 3,
                "D1": 4,
                "D2": 4,
                "D3": 4,
                "D4": 5,
                "S1": 5,
                "S2": 6,
                "S3": 7
            };
            let highestWeight = 0;
            let finalPendidikan = "";

            entries.forEach(entry => {
                const jenjangSelect = entry.querySelector('select[name="jenjang[]"]');
                const jurusanInput = entry.querySelector('input[name="jurusan[]"]');
                if (jenjangSelect && jurusanInput) {
                    const jenjangValue = jenjangSelect.value;
                    const jurusanText = jurusanInput.value.trim();
                    const currentWeight = jenjangWeight[jenjangValue] || 0;

                    if (currentWeight > highestWeight) {
                        highestWeight = currentWeight;
                        finalPendidikan = jurusanText ? `${jenjangValue} ${jurusanText}` : jenjangValue;
                    }
                }
            });

            const targetInput = document.getElementById('pendidikan_terakhir_display');
            if (targetInput) targetInput.value = finalPendidikan;
        }

        document.getElementById('edu-container').addEventListener('input', updatePendidikanTerakhir);
        document.getElementById('edu-container').addEventListener('change', updatePendidikanTerakhir);
        document.addEventListener('DOMContentLoaded', updatePendidikanTerakhir);

        // GENERATE ROWS
        function addEducation() {
            const uniqueId = Date.now();
            const html = `
            <div class="dynamic-entry-item">
                <button type="button" class="btn-remove-entry" onclick="this.closest('.dynamic-entry-item').remove(); updatePendidikanTerakhir();">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6L6 18M6 6l12 12"></path></svg>
                </button>
                <div class="entry-header" style="margin-bottom: 15px;"><span class="entry-badge">Riwayat Pendidikan</span></div>
                <div class="grid-form">
                    <div class="form-group"><label>Jenjang</label><select name="jenjang[]" required><option value="SD">SD / Sederajat</option><option value="SMP">SMP / Sederajat</option><option value="SMA">SMA / SMK / Sederajat</option><option value="D3">Diploma (D3)</option><option value="S1">Sarjana (S1)</option><option value="S2">Magister (S2)</option><option value="S3">Doktor (S3)</option></select></div>
                    <div class="form-group"><label>Nama Institusi</label><input type="text" name="institusi[]" required></div>
                    <div class="form-group"><label>Jurusan</label><input type="text" name="jurusan[]" required></div>
                    <div class="form-group"><label>Tahun Lulus</label><input type="number" name="tahun_lulus[]" required></div>
                    <div class="form-group full-width">
                        <label>Lampiran Ijazah</label>
                        <input type="hidden" name="old_ijazah_file[]" value="">
                        <div class="custom-file-uploader-box">
                            <input type="file" id="file-ijazah-${uniqueId}" name="ijazah_file[]" style="display: none;" onchange="updateFileName(this)">
                            <label for="file-ijazah-${uniqueId}" class="btn-upload-primary">Pilih File</label>
                            <span class="display-filename-info">Belum ada file dipilih</span>
                        </div>
                    </div>
                </div>
            </div>`;
            document.getElementById('edu-container').insertAdjacentHTML('beforeend', html);
        }

        function addCertification() {
            const uniqueId = Date.now();
            const html = `
            <div class="dynamic-entry-item">
                <button type="button" class="btn-remove-entry" onclick="this.closest('.dynamic-entry-item').remove()">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6L6 18M6 6l12 12"></path></svg>
                </button>
                <div class="entry-header" style="margin-bottom: 15px;"><span class="entry-badge">Sertifikasi / Lisensi</span></div>
                <div class="grid-form">
                    <div class="form-group"><label>Nama Sertifikat</label><input type="text" name="nama_sertifikasi[]" required></div>
                    <div class="form-group"><label>Lembaga Penerbit</label><input type="text" name="penerbit[]" required></div>
                    <div class="form-group"><label>TANGGAL TERBIT</label><input type="date" name="tanggal_terbit[]" class="input-terbit" onchange="calculateExpiry(this)"></div>
                    <div class="form-group">
                        <label>MASA BERLAKU</label>
                        <div class="input-inline-container">
                            <select class="select-durasi" onchange="calculateExpiry(this)" style="width: 50%;">
                                <option value="">-- Durasi --</option><option value="lifetime">Seumur Hidup</option><option value="3m">3 Bulan</option><option value="6m">6 Bulan</option><option value="1y">1 Tahun</option><option value="2y">2 Tahun</option><option value="3y">3 Tahun</option><option value="5y">5 Tahun</option><option value="custom">Manual</option>
                            </select>
                            <input type="date" name="masa_berlaku[]" class="input-masa-berlaku">
                        </div>
                    </div>
                    <div class="form-group full-width">
                        <label>Lampiran Sertifikat</label>
                        <input type="hidden" name="old_sertifikat_file[]" value="">
                        <div class="custom-file-uploader-box">
                            <input type="file" id="file-sertifikat-${uniqueId}" name="file_sertifikat[]" style="display: none;" onchange="updateFileName(this)">
                            <label for="file-sertifikat-${uniqueId}" class="btn-upload-primary">Pilih File</label>
                            <span class="display-filename-info">Belum ada file dipilih</span>
                        </div>
                    </div>
                </div>
            </div>`;
            document.getElementById('cert-container').insertAdjacentHTML('beforeend', html);
        }

        function addWorkExperience() {
            const uniqueId = Date.now();
            const html = `
            <div class="dynamic-entry-item">
                <button type="button" class="btn-remove-entry" onclick="this.closest('.dynamic-entry-item').remove()">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6L6 18M6 6l12 12"></path></svg>
                </button>
                <div class="entry-header" style="margin-bottom: 15px;"><span class="entry-badge">Pengalaman Kerja</span></div>
                <div class="grid-form">
                    <div class="form-group"><label>NAMA PERUSAHAAN</label><input type="text" name="nama_perusahaan[]" required></div>
                    <div class="form-group"><label>JABATAN</label><input type="text" name="jabatan_perusahaan[]" required></div>
                    <div class="form-group"><label>PEMBERI TUGAS</label><input type="text" name="pemberi_tugas[]"></div>
                    <div class="form-group"><label>LOKASI PEKERJAAN</label><input type="text" name="lokasi_pekerjaan[]"></div>
                    <div class="form-group"><label>TANGGAL MULAI</label><input type="date" name="tanggal_mulai[]" required></div>
                    <div class="form-group"><label>TANGGAL SELESAI</label><input type="date" name="tanggal_selesai[]"></div>
                    <div class="form-group full-width"><label>DESKRIPSI TUGAS</label><textarea name="deskripsi_tugas[]" rows="2"></textarea></div>
                    
                    <div class="full-width ref-section-wrapper">
                        <div class="entry-header" style="margin-bottom: 15px;">
                            <span class="entry-badge ref-header-blue">Referensi & Verifikasi</span>
                        </div>
                        <div class="grid-form" style="grid-template-columns: 1fr 1fr;">
                            <div class="form-group"><label>NAMA PEMBERI</label><input type="text" name="nama_pemberi_referensi[]"></div>
                            <div class="form-group"><label>JABATAN PEMBERI</label><input type="text" name="jabatan_pemberi[]"></div>
                            <div class="form-group full-width">
                                <label>FILE REFERENSI</label>
                                <input type="hidden" name="old_referensi_file[]" value="">
                                <div class="custom-file-uploader-box">
                                    <input type="file" id="file-referensi-${uniqueId}" name="file_referensi[]" style="display: none;" onchange="updateFileName(this)">
                                    <label for="file-referensi-${uniqueId}" class="btn-upload-primary">Pilih File</label>
                                    <span class="display-filename-info">Belum ada file dipilih</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    </div>
            </div>`;
            document.getElementById('work-container').insertAdjacentHTML('beforeend', html);
        }
    </script>
</body>
</html>
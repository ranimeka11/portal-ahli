<!-- tambah_ahli.php -->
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

$role = $_SESSION['role'] ?? 'user';

if($_SESSION['role'] != 'admin'){
    header("Location: index.php");
    exit;
}

// AUTO ID
$query = mysqli_query(
    $koneksi,
    "SELECT MAX(id) as last_id FROM tenaga_ahli"
);

$data = mysqli_fetch_assoc($query);

$last_id = $data['last_id'] ?? 0;

$next_id = $last_id + 1;

$kode_otomatis =
    'TA-' . str_pad($next_id, 3, '0', STR_PAD_LEFT);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=1.1">
    <style>
        /* Layout Khusus Wrapper Data Diri */
        .data-diri-wrapper {
            display: flex;
            flex-direction: column;
            gap: 24px;
            margin-top: 16px;
        }

        /* Bagian Atas: Foto (Kiri) dan Input (Kanan) */
        .data-diri-top {
            display: flex;
            gap: 32px;
            align-items: flex-start; /* Mencegah kolom foto ketarik (stretch) ke bawah */
        }

        /* Area Upload Foto */
        .photo-column {
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            gap: 8px; /* Jarak antara box foto dengan teks di bawahnya */
            margin-top: -2px;
        }

        .photo-upload-box {
            border: 2px dashed #cbd5e1;
            border-radius: 12px;
            width: 100%;
            aspect-ratio: 3 / 4; /* Kunci rasio 3:4 biar nggak peyang/kegencet */
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background-color: #f8fafc;
            cursor: pointer;
            color: #64748b;
            transition: all 0.2s ease;
        }

        .photo-upload-box:hover {
            border-color: #3b82f6;
            background-color: #f0f9ff;
        }

        .photo-upload-box svg {
            margin-bottom: 12px;
            color: #94a3b8;
        }

        .photo-upload-box span {
            font-weight: 600;
            font-size: 14px;
            color: #334155;
        }

        .photo-upload-box small {
            font-size: 11px;
            margin-top: 4px;
        }

        .photo-actions {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px; /* Jarak antara baris tombol dan teks format */
        }

        .photo-actions .links,
        .photo-actions p {
            margin: 0 !important; 
            padding: 0;
        }

        .photo-actions .links {
            font-size: 11px;
            color: #94a3b8;
        }

        .photo-actions a {
            color: #64748b;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s;
        }

        .photo-actions a:hover {
            color: #3b82f6;
        }

        .photo-actions p {
            font-size: 10px;
            color: #94a3b8;
            margin-top: 1px; /* Jarak super tipis antara tombol atas dan teks format */
        }

        /* Area Input Kanan dan Bawah */
        .fields-column {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr; /* Membagi input jadi 2 kolom rata */
            gap: 20px;
            align-items: flex-start;
        }

        .data-diri-bottom {
            display: flex;
            flex-direction: column;
            gap: 16px;
            border-top: 1px solid #f1f5f9;
            padding-top: 24px;
        }

        /* Utility Class untuk form */
        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .form-group label {
            font-size: 12px;
            font-weight: 700;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-group input, 
        .form-group select, 
        .form-group textarea {
            padding: 10px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            color: #1e293b;
            outline: none;
            transition: border-color 0.2s;
        }

        .form-group input:focus, 
        .form-group select:focus, 
        .form-group textarea:focus {
            border-color: #3b82f6;
        }

        /* --- Mini Upload Component --- */
        .mini-upload {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 8px;
        }

        .btn-mini-upload {
            background-color: #edf2f7;
            border: 1px solid #cbd5e0;
            color: #4a5568;
            padding: 8px 12px;
            border-radius: 6px;
            font-size: 0.8rem;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-mini-upload:hover {
            background-color: #e2e8f0;
            border-color: #a0aec0;
        }

        .mini-upload-text {
            font-size: 0.75rem;
            color: #a0aec0;
            font-style: italic;
        }

        /* --- Responsive (Stacking) --- */
        @media (max-width: 768px) {
            .form-row {
                flex-direction: column;
                gap: 15px;
            }
        }

        .input-inline-container {
            display: flex;
            align-items: center; /* Menjaga posisi tengah secara vertikal */
            gap: 8px; /* Jarak antar elemen */
        }

        /* Kita buat tinggi input dan button sama persis (misal: 44px) */
        .input-inline-container input {
            flex: 1; /* Input memakan ruang sisa */
            height: 44px; 
            padding: 0 15px; /* Padding samping */
            border: 1px solid #cbd5e0;
            border-radius: 6px;
            box-sizing: border-box; /* Biar border tidak menambah tinggi */
        }

        .optional-label {
            font-size: 0.75rem;
            color: #a0aec0; /* Warna abu-abu pudar */
            font-style: italic;
            white-space: nowrap;
            margin-right: 5px;
        }

        /* Update tombol lampiran NIK & NPWP biar ada garis putus-putus */
        .btn-attach {
            height: 48px;
            padding: 0 16px;
            background: #f8fafc;
            border: 1px dashed #a0aec0; /* Garis putus-putus ngasih kesan area upload */
            color: #4a5568;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.85rem;
            white-space: nowrap;
            transition: 0.2s ease;
        }

        .btn-attach:hover {
            background: #edf2f7;
            border-color: #3182ce;
            color: #3182ce;
        }

        /* CSS buat Upload SPT yang Full 1 Kolom */
        .upload-full-column {
            width: 100%;
            height: 44px; /* Samain tingginya sama form input text biar konsisten */
            border: 1px dashed #a0aec0;
            border-radius: 6px;
            background: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            box-sizing: border-box;
        }

        .upload-full-column:hover {
            border-color: #3182ce;
            background: #ebf8ff;
            color: #3182ce;
        }

        /* Label Opsional */
        .badge-opsional {
            font-size: 10px;       /* Ukuran teks diperkecil */
            padding: 1px 5px;      /* Padding ditipisin banget */
            background: #edf2f7;
            color: #718096;
            border-radius: 3px;
            font-weight: bold;
            letter-spacing: 0.3px;
            display: inline-block;
            line-height: 1;
        }

        /* 2. Kunci tinggi textarea Alamat biar setara sama Course + SPT di kanannya */
        .textarea-alamat {
            width: 100%;
            /* Hitungannya: 44px(Input Course) + 20px(Gap) + 20px(Label SPT) + 44px(Box SPT) = 128px */
            height: 128px; 
            padding: 12px 15px;
            box-sizing: border-box;
            border: 1px solid #cbd5e0;
            border-radius: 6px;
            resize: none; /* Wajib biar user ga bisa tarik-tarik ujungnya dan ngerusak UI */
            font-family: inherit;
        }

        /* Sembunyikan elemen kalau tidak ada teks di dalamnya */
        .file-status:empty {
            display: none;
        }

        .file-status {
            display: block;
            margin-top: 6px;
            font-size: 12px;
            color: #3166b0; /* Warna abu-abu gelap yang soft */
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 500;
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
                <h1 class="header-title">Tambah Tenaga Ahli</h1>
                <p class="header-desc">Lengkapi data profesional tenaga ahli perusahaan</p>
            </div>
        </div>

        <form action="proses_simpan.php" method="POST" enctype="multipart/form-data" novalidate>
            <section class="card">
                <div class="section-title">01. Data Pribadi</div>
                
                <div class="form-group">
                    <label>ID PEGAWAI</label>
                    <input 
                        type="text" 
                        name="id_pekerja" 
                        value="<?= $kode_otomatis; ?>" 
                        readonly
                        style="
                            background:#f8fafc;
                            color:#0f172a;
                            font-weight:700;
                            cursor:not-allowed;
                        "
                    >
                </div>
            
                <div class="data-diri-wrapper">
                    <div class="data-diri-top">
                        <div class="photo-column">
                            <div class="photo-upload-box" onclick="document.getElementById('in-foto').click()">
                                <div class="upload-placeholder">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path>
                                        <circle cx="12" cy="13" r="4"></circle>
                                    </svg>
                                    <p style="margin: -2px 0 0; font-size: 12px;">Pilih Foto</p>
                                    <span style="font-size: 9px; opacity: 0.7;">(3:4)</span>
                                </div>
                            </div>

                            <div class="photo-options" style="font-size: 11px; margin-top: -2px;">
                                <button type="button" class="btn-photo-text" onclick="removePhoto()">Hapus</button>
                                <span class="divider">·</span> <button type="button" class="btn-photo-text" onclick="useInitial()">Inisial</button>
                            </div>
                            <p class="photo-options" style="font-size: 9px; margin-top: -4px;">Max 2MB (JPG/PNG)</p>
                        </div>

                        <div class="fields-column">
                            <div class="form-row">
                                <input type="file" id="in-foto" name="file_foto" hidden accept="image/*" onchange="previewImage(this)">

                                <div class="form-group">
                                    <label>NAMA LENGKAP</label>
                                    <input type="text" name="nama" placeholder="Nama & Gelar" required>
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
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label>STATUS PEGAWAI</label>
                                    <select name="status_pegawai">
                                        <option value="Pegawai Tetap">Pegawai Tetap</option>
                                        <option value="Kontrak">Kontrak</option>
                                        <option value="Freelance">Freelance</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>TEMPAT, TANGGAL LAHIR</label>
                                    <input type="text" name="ttl" placeholder="Jakarta, 01-01-1990">
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label>NOMOR HP</label>
                                    <input type="text" name="no_hp" placeholder="0812...">
                                </div>
                                <div class="form-group">
                                    <label>EMAIL PROFESIONAL</label>
                                    <input type="email" name="email" placeholder="nama@perusahaan.com">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="data-diri-bottom">

                        <div class="form-row">
                            <div class="form-group">
                                <label>NPWP</label>
                                <div class="input-inline-container">
                                    <input type="text" name="npwp" placeholder="00.000.000.0-000.000">
                                    
                                    <input type="file" id="file_npwp" name="file_npwp" accept=".pdf,.jpg,.jpeg,.png" hidden onchange="updateFileName(this, 'status_npwp')">
                                    
                                    <button type="button" class="btn-attach" onclick="document.getElementById('file_npwp').click()">
                                        Lampirkan NPWP
                                    </button>
                                </div>
                                <small id="status_npwp" class="file-status"></small>
                            </div>

                            <div class="form-group">
                                <label>NIK (NOMOR INDUK KEPENDUDUKAN)</label>
                                <div class="input-inline-container">
                                    <input type="text" name="nik" placeholder="16 Digit Nomor Induk">
                                    <input type="file" id="file_ktp" name="file_ktp" accept=".pdf,.jpg,.jpeg,.png" hidden onchange="updateFileName(this, 'status_ktp')">
                                    <button type="button" class="btn-attach" onclick="document.getElementById('file_ktp').click()">
                                        Lampirkan KTP
                                    </button>
                                </div>
                                <small id="status_ktp" class="file-status"></small>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>BPJS</label>
                                <input type="text" name="bpjs" placeholder="Nomor BPJS">
                            </div>

                            <div class="form-group">
                                <label>PENDIDIKAN TERAKHIR</label>
                                <input type="text" id="pendidikan_terakhir_display" name="pendidikan_terakhir" placeholder="Otomatis terisi dari riwayat pendidikan tertinggi..." readonly style="background-color: #f3f4f6; cursor: not-allowed;">
                            </div>
                        </div>

                        <div class="form-row" style="display: flex; align-items: stretch; margin-bottom: 24px;">
                            <div class="form-group" style="flex: 1; display: flex; flex-direction: column; margin-bottom: 0;">
                                <label>ALAMAT LENGKAP SESUAI KTP</label>
                                <textarea name="alamat_lengkap" placeholder="Sebutkan nama jalan, blok, RT/RW, dan Kecamatan..." style="flex-grow: 1; resize: none; width: 100%; box-sizing: border-box; border: 1px solid #cbd5e0; border-radius: 6px; padding: 12px 15px; font-family: inherit; margin: 0;"></textarea>
                            </div>

                            <div class="form-group" style="flex: 1; display: flex; flex-direction: column; justify-content: space-between; margin-bottom: 0;">
                                    
                                <div class="form-group">
                                    <label>COURSE / PELATIHAN SINGKAT</label>
                                    <input type="text" name="course_singkat" placeholder="Bahasa Inggris, AutoCAD, dll">
                                </div>

                                <div style="margin-top: 16px;">
                                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                                        <label style="margin: 0; font-size: 0.85rem;">SPT TAHUNAN (1 LEMBAR)</label>
                                        <span class="badge-opsional">OPSIONAL</span>
                                    </div>
                                        
                                    <div class="upload-full-column" onclick="document.getElementById('file_spt').click()" style="cursor: pointer;">
                                        <input type="file" id="file_spt" name="file_spt" accept=".pdf,.jpg,.jpeg,.png" hidden onchange="updateFileName(this, 'text_spt')">
                                        
                                        <span id="text_spt" style="font-weight: 500; font-size: 0.85rem; color: #718096; transition: all 0.2s;">+ Klik untuk Lampirkan File (PDF/JPG/PNG)</span>
                                    </div>
                                    
                                </div>

                            </div>
                        </div>

                    </div>
                </div>
            </section>

            <section class="card" style="margin-top: 30px;">
                <div class="section-title">02. Riwayat Pendidikan</div>
                <div id="edu-container" class="entry-container"></div>
                <button type="button" class="btn-add-dashed" onclick="addEducation()">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right: 8px;">
                        <path d="M12 5v14M5 12h14"></path>
                    </svg>
                    Tambah Jenjang Pendidikan
                </button>
            </section>

            <section class="card" style="margin-top: 30px;">
                <div class="section-title">03. Sertifikat & Lisensi</div>
                <div id="cert-container" class="entry-container"></div>
                <button type="button" class="btn-add-dashed" onclick="addCertification()">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 5v14M5 12h14"></path>
                    </svg>
                    <span>Tambah Sertifikat / Lisensi</span>
                </button>
            </section>

            <section class="card" style="margin-top: 30px;">
                <div class="section-title">04. Pengalaman Kerja</div>
                <div id="work-container" class="entry-container"></div>
                <button type="button" class="btn-add-dashed" onclick="addWorkExperience()">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 5v14M5 12h14"></path>
                    </svg>
                    <span>Tambah Pengalaman Kerja</span>
                </button>
            </section>

            <div class="form-actions-footer">
                <button type="submit" class="btn-submit-full">SIMPAN DATA TENAGA AHLI</button>
            </div>
        </form>

    </div>

    <script src="script.js"></script>
    <script> 
        // Panggil sekali pas halaman loading biar muncul 1 form awal
        document.addEventListener('DOMContentLoaded', function() {
            addDataDiri();
            addEducation();
            addCertification();
            addWorkExperience();
        });
    </script>
</body>
</html>
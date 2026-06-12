<?php

session_start();

if(!isset($_SESSION['login'])){
    header("Location: landing.php");
    exit;
}
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'config/koneksi.php';

if (!$koneksi) {
    die("Koneksi database gagal");
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id_ahli = mysqli_real_escape_string($koneksi, $_GET['id']);

$query_ahli = mysqli_query($koneksi, "SELECT * FROM tenaga_ahli WHERE id = '$id_ahli' LIMIT 1");
if (mysqli_num_rows($query_ahli) == 0) {
    die("Data tenaga ahli tidak ditemukan.");
}
$ahli = mysqli_fetch_assoc($query_ahli);

$isComplete = true;

// =========================
// DATA UTAMA
// =========================

if(
    empty($ahli['nama']) ||
    empty($ahli['jabatan']) ||
    empty($ahli['email']) ||
    empty($ahli['file_foto'])
){
    $isComplete = false;
}

// =========================
// PENDIDIKAN
// =========================

$qEduCheck = mysqli_query(
    $koneksi,
    "SELECT * FROM pendidikan 
    WHERE id_ahli='$id_ahli' 
    LIMIT 1"
);

if(mysqli_num_rows($qEduCheck) == 0){
    $isComplete = false;
}

// =========================
// SERTIFIKASI
// =========================

$qCertCheck = mysqli_query(
    $koneksi,
    "SELECT * FROM sertifikasi 
    WHERE id_ahli='$id_ahli' 
    LIMIT 1"
);

if(mysqli_num_rows($qCertCheck) == 0){
    $isComplete = false;
}

// =========================
// PENGALAMAN KERJA
// =========================

$qWorkCheck = mysqli_query(
    $koneksi,
    "SELECT * FROM pengalaman_kerja 
    WHERE id_ahli='$id_ahli' 
    LIMIT 1"
);

if(mysqli_num_rows($qWorkCheck) == 0){
    $isComplete = false;
}

// =========================
// REFERENSI
// =========================

$qRefCheck = mysqli_query(
    $koneksi,
    "SELECT * FROM referensi 
    WHERE id_ahli='$id_ahli' 
    LIMIT 1"
);

if(mysqli_num_rows($qRefCheck) == 0){
    $isComplete = false;
}

// =========================
// FINAL STATUS
// =========================

$statusText = $isComplete
    ? 'Data Lengkap'
    : 'Belum Lengkap';

$statusClass = $isComplete
    ? 'status-complete'
    : 'status-incomplete';

$statusDesc = $isComplete
    ? 'Seluruh data tenaga ahli telah terisi lengkap.'
    : 'Masih terdapat data atau dokumen yang belum dilengkapi.';

$statusIcon = $isComplete
    ? '✓'
    : '!';

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Tenaga Ahli - <?= htmlspecialchars($ahli['nama']); ?></title>
    <link rel="stylesheet" href="detail_ahli.css"> 
</head>
<body class="mode-admin">

<div class="detail-wrapper">
    
    <div class="back-nav-container">
        <a href="index.php" class="btn-back" onclick="localStorage.setItem('targetTab', 'data-ahli')">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="19" y1="12" x2="5" y2="12"></line>
                <polyline points="12 19 5 12 12 5"></polyline>
            </svg>
            Kembali ke Dashboard Utama
        </a>
    </div>

    <div class="hero-slim-card">
        <div class="hero-avatar">
            <?php if (!empty($ahli['file_foto']) && file_exists('uploads/foto/' . $ahli['file_foto'])): ?>
                <img src="uploads/foto/<?= htmlspecialchars($ahli['file_foto']); ?>" alt="Foto">
            <?php else: ?>
                <div class="avatar-placeholder"><?= strtoupper(substr($ahli['nama'], 0, 2)); ?></div>
            <?php endif; ?>
        </div>
        <div class="hero-info">
            <span class="badge-role">PROFIL TENAGA AHLI</span>
            <h1 class="hero-name"><?= htmlspecialchars($ahli['nama']); ?></h1>
            <h2 class="hero-job"><?= htmlspecialchars($ahli['keahlian']); ?></h2>
            <span class="badge-status"><?= htmlspecialchars($ahli['status_pegawai']); ?></span>
        </div>

        <div class="hero-status-panel">
            <span class="status-title">
                Status Data
            </span>
            <span class="badge-status <?= $statusClass ?>">
                <?= $statusIcon ?> <?= $statusText ?>
            </span>
            <div class="status-meta">
                <?= $statusDesc ?>
            </div>
        </div>
    </div>

    <div class="detail-card section-pribadi">
        <div class="card-header">
            <div class="header-title">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
                <h2>Data Pribadi Eksklusif</h2>
            </div>
        </div>
        <div class="data-pribadi-grid">
            <div class="dp-item"><label>ID Pegawai</label><span><?= htmlspecialchars($ahli['id_pekerja']); ?></span></div>
            <div class="dp-item"><label>NIK (Nomor Induk Kependudukan)</label><span><?= htmlspecialchars($ahli['nik'] ?: '-'); ?></span></div>
            <div class="dp-item dp-highlight"><label>Alamat Email Resmi</label><span><?= htmlspecialchars($ahli['email'] ?: '-'); ?></span></div>
            <div class="dp-item dp-highlight"><label>No. HP / WhatsApp Kontak</label><span><?= htmlspecialchars($ahli['no_hp'] ?: '-'); ?></span></div>
            <div class="dp-item"><label>Tempat, Tanggal Lahir</label><span><?= htmlspecialchars($ahli['ttl'] ?: '-'); ?></span></div>
            <div class="dp-item"><label>NPWP</label><span><?= htmlspecialchars($ahli['npwp'] ?: '-'); ?></span></div>
            <div class="dp-item dp-full"><label>Alamat Lengkap Sesuai KTP</label><span class="alamat-text"><?= htmlspecialchars($ahli['alamat_lengkap'] ?: '-'); ?></span></div>
        </div>
    </div>

    <div class="detail-card section-pendidikan">
        <div class="card-header">
            <div class="header-title">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"></path><path d="M6 12v5c0 2 2 3 6 3s6-1 6-3v-5"></path></svg>
                <h2>Riwayat Pendidikan Akademik</h2>
            </div>
        </div>
        <div class="table-wrapper">
            <table class="perfect-table">
                <thead>
                    <tr>
                        <th>Jenjang</th>
                        <th>Program Studi / Jurusan</th>
                        <th>Institusi / Universitas</th>
                        <th>Tahun Lulus</th>
                        <th class="col-action">Validasi Dokumen</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $q_edu = mysqli_query($koneksi, "SELECT * FROM pendidikan WHERE id_ahli = '$id_ahli' ORDER BY tahun_lulus DESC");
                    if (mysqli_num_rows($q_edu) > 0):
                        while ($edu = mysqli_fetch_assoc($q_edu)):
                    ?>
                        <tr>
                            <td><span class="badge-jenjang"><?= htmlspecialchars($edu['jenjang']); ?></span></td>
                            <td><strong class="table-important-text"><?= htmlspecialchars($edu['jurusan'] ?: '-'); ?></strong></td>
                            <td><?= htmlspecialchars($edu['institusi']); ?></td>
                            <td><span class="table-year"><?= htmlspecialchars($edu['tahun_lulus']); ?></span></td>
                            <td class="col-action">
                                <?php if (!empty($edu['ijazah_file'])): ?>
                                    <a href="uploads/ijazah/<?= $edu['ijazah_file']; ?>" target="_blank" class="btn-document">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                                        Buka Ijazah
                                    </a>
                                <?php else: ?>
                                    <span class="no-doc">Berkas tidak ada</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; else: ?>
                        <tr><td colspan="5" class="empty-state">Belum ada riwayat pendidikan terdata.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="detail-card section-sertifikasi">
        <div class="card-header">
            <div class="header-title">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                <h2>Sertifikasi Kompetensi & Keahlian</h2>
            </div>
        </div>
        <div class="table-wrapper">
            <table class="perfect-table">
                <thead>
                    <tr>
                        <th>Nama Sertifikasi Profesional</th>
                        <th>Lembaga Penerbit</th>
                        <th>Tanggal Terbit</th>
                        <th>Masa Berlaku Berkas</th>
                        <th class="col-action">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $q_cert = mysqli_query($koneksi, "SELECT * FROM sertifikasi WHERE id_ahli = '$id_ahli'");
                    if (mysqli_num_rows($q_cert) > 0):
                        while ($cert = mysqli_fetch_assoc($q_cert)):
                    ?>
                        <tr>
                            <td><strong class="table-important-text"><?= htmlspecialchars($cert['nama_sertifikasi']); ?></strong></td>
                            <td><?= htmlspecialchars($cert['penerbit']); ?></td>
                            <td>
                                <?php 
                                // Format Tanggal Terbit
                                if (!empty($cert['tanggal_terbit']) && $cert['tanggal_terbit'] != '0000-00-00') {
                                    echo date('d-m-Y', strtotime($cert['tanggal_terbit']));
                                } else {
                                    echo '<span style="color: #94a3b8;">-</span>';
                                }
                                ?>
                            </td>
                            <td>
                                <span class="badge-status-date">
                                    <?php 
                                    // Format Masa Berlaku + Fallback Seumur Hidup
                                    if (!empty($cert['masa_berlaku']) && $cert['masa_berlaku'] != '0000-00-00') {
                                        echo date('d-m-Y', strtotime($cert['masa_berlaku']));
                                    } else {
                                        echo 'Seumur Hidup';
                                    }
                                    ?>
                                </span>
                            </td>
                            <td class="col-action">
                                <?php if (!empty($cert['file_sertifikat'])): ?>
                                    <a href="uploads/sertifikasi/<?= $cert['file_sertifikat']; ?>" target="_blank" class="btn-document">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                                        Lihat Sertifikat
                                    </a>
                                <?php else: ?>
                                    <span class="no-doc">Berkas tidak ada</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; else: ?>
                        <tr><td colspan="5" class="empty-state">Belum ada data sertifikasi terdaftar.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="detail-card section-pengalaman">
        <div class="pengalaman-header-fix">
            <div class="card-header">
                <div class="header-title">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path></svg>
                    <h2>Rekam Jejak Pengalaman Kerja</h2>
                </div>
            </div>
        </div>
        
        <div class="timeline-wrapper">
            <?php
            // 1. Fungsi ditaruh di luar loop
            function formatTanggal($date) {
                if (!$date || $date == '0000-00-00') return 'Sekarang';
                $d = new DateTime($date);
                return $d->format('d F Y');
            }

            // 2. Query data pengalaman
            $q_exp = mysqli_query($koneksi, "SELECT * FROM pengalaman_kerja WHERE id_ahli = '$id_ahli' ORDER BY tanggal_mulai DESC");
            
            // BIKIN FLAG: Buat nandain beneran ada isinya atau cuma baris kosong
            $punya_pengalaman = false; 

            if (mysqli_num_rows($q_exp) > 0):
                while ($exp = mysqli_fetch_assoc($q_exp)):
                    
                    // LOGIC FILTER DATA HANTU: 
                    // Kalau jabatan dan nama perusahaannya kosong, berarti ini inputan kosong yang kesave. SKIP aja!
                    if (empty(trim($exp['jabatan_perusahaan'])) && empty(trim($exp['nama_perusahaan']))) {
                        continue; 
                    }
                    
                    // Kalau lolos filter atas, berarti datanya beneran ada
                    $punya_pengalaman = true;
            ?>
                    <div class="tl-item">
                        <div class="tl-indicator">
                            <div class="tl-dot"></div>
                        </div>
                        <div class="tl-content">
                            <div class="tl-header-box">
                                <div class="tl-header-left">
                                    <h3 class="tl-role-title"><?= htmlspecialchars($exp['jabatan_perusahaan']); ?></h3>
                                    <span class="tl-company"><?= htmlspecialchars($exp['nama_perusahaan']); ?></span>
                                </div>
                                
                                <div class="tl-date-highlight">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line></svg>
                                    <?= formatTanggal($exp['tanggal_mulai']); ?> — <?= formatTanggal($exp['tanggal_selesai']); ?>
                                </div>
                            </div>
                            
                            <div class="tl-body-content">
                                <div class="tl-row-desc">
                                    <span class="tl-desc-label">Lingkup Kerja & Deskripsi Tugas:</span>
                                    <p class="tl-desc-text"><?= nl2br(htmlspecialchars($exp['deskripsi_tugas'])); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
            <?php 
                endwhile; 
            endif; 

            // LOGIC EMPTY STATE: 
            // Kalau setelah dicek ternyata nggak ada pengalaman (atau datanya hantu semua)
            if (!$punya_pengalaman): 
            ?>
                <div class="empty-state">
                    <p>Belum ada riwayat pengalaman kerja profesional yang terdata.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="detail-card section-referensi">
        <div class="card-header">
            <div class="header-title">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle></svg>
                <h2>Referensi & Rekomendasi Profesional</h2>
            </div>
        </div>
        
        <div class="referensi-grid">
            <?php
            $q_ref = mysqli_query($koneksi, "SELECT * FROM referensi WHERE id_ahli = '$id_ahli'");
            if (mysqli_num_rows($q_ref) > 0):
                while ($ref = mysqli_fetch_assoc($q_ref)):
            ?>

            <div class="ref-card">
                <div class="ref-profile-zone">
                    <div class="ref-identity">
                        <h3 class="ref-name"><?= htmlspecialchars($ref['nama_pemberi_referensi']); ?></h3>
                        <span class="ref-job"><?= htmlspecialchars($ref['jabatan_pemberi']); ?></span>
                    </div>
                </div>
                
                <div class="ref-contact-split-box">
                    <div class="ref-contact-label-side">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                        <span>Contact</span>
                    </div>
                    <div class="ref-contact-value-side">
                        <?= htmlspecialchars($ref['kontak_pemberi']); ?>
                    </div>
                </div>

                <div class="ref-action-footer">
                    <?php if (!empty($ref['file_referensi'])): ?>
                        <a href="uploads/referensi/<?= $ref['file_referensi']; ?>" target="_blank" class="btn-document">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                            Verifikasi Dokumen Pendukung
                        </a>
                    <?php else: ?>
                        <span class="ref-no-file">Tidak Ada Dokumen Fisik</span>
                    <?php endif; ?>
                </div>
            </div>

            <?php endwhile; else: ?>
                <p class="empty-state align-left">Belum ada data referensi yang dilampirkan.</p>
            <?php endif; ?>
        </div>
    </div>

</div>

</body>
<script src="script.js"></script>
</html>
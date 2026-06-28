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
                    <div class="dp-item"><label>ID Pegawai</label><span><?= htmlspecialchars($ahli['id_pekerja'] ?: '-'); ?></span></div>
                    <div class="dp-item"><label>Tempat, Tanggal Lahir</label><span><?= htmlspecialchars($ahli['ttl'] ?: '-'); ?></span></div>
                    <div class="dp-item"><label>No. HP / WhatsApp</label><span><?= htmlspecialchars($ahli['no_hp'] ?: '-'); ?></span></div>

                    <div class="dp-item">
                        <label>NIK</label>
                        <span><?= htmlspecialchars($ahli['nik'] ?: '-'); ?> 
                            <?php if(!empty($ahli['file_ktp'])): ?>
                                <a href="uploads/dokumen/<?= $ahli['file_ktp']; ?>" target="_blank" class="file-badge ready">Lihat</a>
                            <?php else: ?>
                                <span class="file-badge none">Kosong</span>
                            <?php endif; ?>
                        </span>
                    </div>
                    <div class="dp-item">
                        <label>NPWP</label>
                        <span><?= htmlspecialchars($ahli['npwp'] ?: '-'); ?> 
                            <?php if(!empty($ahli['file_npwp'])): ?>
                                <a href="uploads/dokumen/<?= $ahli['file_npwp']; ?>" target="_blank" class="file-badge ready">Lihat</a>
                            <?php else: ?>
                                <span class="file-badge none">Kosong</span>
                            <?php endif; ?>
                        </span>
                    </div>
                    <div class="dp-item"><label>BPJS</label><span><?= htmlspecialchars($ahli['bpjs'] ?: '-'); ?></span></div>

                    <div class="dp-item"><label>Alamat Email Resmi</label><span><?= htmlspecialchars($ahli['email'] ?: '-'); ?></span></div>
                    <div class="dp-item"><label>Course / Pelatihan</label><span><?= htmlspecialchars($ahli['course_singkat'] ?: '-'); ?></span></div>
                    <div class="dp-item"><label>Pendidikan Terakhir</label><span><?= htmlspecialchars($ahli['pendidikan_terakhir'] ?: '-'); ?></span></div>

                    <div class="dp-item dp-span-2">
                        <label>Alamat Lengkap Sesuai KTP</label>
                        <span class="alamat-text"><?= htmlspecialchars($ahli['alamat_lengkap'] ?: '-'); ?></span>
                    </div>
                    <div class="dp-item dp-span-1">
                        <label>SPT Tahunan</label>
                        <span style="display:block;">
                            <?php if(!empty($ahli['file_spt'])): ?>
                                <a href="uploads/dokumen/<?= $ahli['file_spt']; ?>" target="_blank" class="file-badge-spt ready" style="padding: 6px 12px; margin left: 0px;">Lihat Dokumen SPT</a>
                            <?php else: ?>
                                <span class="file-badge-spt none">Tidak Ada</span>
                            <?php endif; ?>
                        </span>
                    </div>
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
                            // Query tetap DESC agar tahun terbesar (terbaru) ada di atas
                            $q_edu = mysqli_query($koneksi, "SELECT * FROM pendidikan WHERE id_ahli = '$id_ahli' ORDER BY tahun_lulus DESC");
                            
                            if (mysqli_num_rows($q_edu) > 0):
                                while ($edu = mysqli_fetch_assoc($q_edu)):
                            ?>
                                <tr>
                                    <td>
                                        <span class="badge-jenjang"><?= htmlspecialchars($edu['jenjang']); ?></span>
                                    </td>

                                    <td>
                                        <?php 
                                        $jurusan = trim($edu['jurusan']);
                                        if (empty($jurusan) || $jurusan === '-') {
                                            // Tampilan kalau ga ada jurusan (misal SMP/SD), otomatis tertulis 'Umum' dengan gaya abu-abu miring
                                            echo '<span class="text-muted-italic">Umum</span>';
                                        } else {
                                            // Tampilan kalau ada jurusannya (tetep tebal & hitam)
                                            echo '<strong class="table-important-text">' . htmlspecialchars($jurusan) . '</strong>';
                                        }
                                        ?>
                                    </td>

                                    <td><?= htmlspecialchars($edu['institusi']); ?></td>
                                    <td><span class="table-year"><?= htmlspecialchars($edu['tahun_lulus']); ?></span></td>
                                    <td class="col-action">
                                        <?php if (!empty($edu['ijazah_file'])): ?>
                                            <a href="uploads/ijazah/<?= $edu['ijazah_file']; ?>" target="_blank" class="btn-document">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                                                Buka Ijazah
                                            </a>
                                        <?php else: ?>
                                            <span class="no-doc">-</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; else: ?>
                                <tr><td colspan="5" style="text-align:center; padding: 20px; color: #94a3b8;">Belum ada riwayat pendidikan terdata.</td></tr>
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
                                    // Logika untuk mendeteksi seumur hidup
                                    $masa = $cert['masa_berlaku'];
                                    $is_lifetime = (empty($masa) || $masa == '0000-00-00' || $masa == '9999-12-31');
                            ?>
                                    <tr>
                                        <td><strong class="table-important-text"><?= htmlspecialchars($cert['nama_sertifikasi']); ?></strong></td>
                                        <td><?= htmlspecialchars($cert['penerbit']); ?></td>
                                        <td>
                                            <?php 
                                            if (!empty($cert['tanggal_terbit']) && $cert['tanggal_terbit'] != '0000-00-00') {
                                                echo date('d-m-Y', strtotime($cert['tanggal_terbit']));
                                            } else {
                                                echo '<span style="color: #94a3b8;">-</span>';
                                            }
                                            ?>
                                        </td>
                                        <td>
                                            <?php if ($is_lifetime): ?>
                                                <span class="badge-lifetime">Seumur Hidup</span>
                                            <?php else: ?>
                                                <?= date('d-m-Y', strtotime($masa)); ?>
                                            <?php endif; ?>
                                        </td>
                                        <td class="col-action">
                                            <?php if (!empty($cert['file_sertifikat'])): ?>
                                                <a href="uploads/sertifikasi/<?= htmlspecialchars($cert['file_sertifikat']); ?>" target="_blank" class="btn-document">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                                                    Lihat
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
                            <h2>Pengalaman Kerja & Dokumen Pendukung</h2>
                        </div>
                    </div>
                </div>
                    
                <div class="timeline-wrapper">
                    <?php
                    if (!function_exists('formatTanggal')) {
                        function formatTanggal($date) {
                            if (!$date || $date == '0000-00-00') return 'Sekarang';
                            $d = new DateTime($date);
                            return $d->format('d F Y');
                        }
                    }

                    $q_exp = mysqli_query($koneksi, "
                        SELECT * FROM pengalaman_kerja 
                        WHERE id_ahli = '$id_ahli' 
                        ORDER BY 
                            CASE WHEN tanggal_selesai = '0000-00-00' OR tanggal_selesai IS NULL THEN 1 ELSE 0 END DESC, 
                            tanggal_selesai DESC, 
                            tanggal_mulai DESC
                    ");

                    if (mysqli_num_rows($q_exp) > 0):
                        while ($exp = mysqli_fetch_assoc($q_exp)):
                            // Validasi data kosong sebelum ngerender UI
                            if (empty(trim($exp['jabatan_perusahaan'])) && empty(trim($exp['nama_perusahaan']))) {
                                continue;
                            }

                            // Perbaikan: Pakai ID unik pengalaman ($exp['id']) agar referensinya sesuai tiap tempat kerja
                            $id_pengalaman = $exp['id_pengalaman']; 
                            $q_ref = mysqli_query($koneksi, "SELECT * FROM referensi WHERE id_pengalaman = '$id_pengalaman' LIMIT 1");
                            $ref = mysqli_fetch_assoc($q_ref);
                    ?>
                            <div class="tl-item">
                                <div class="tl-indicator">
                                    <div class="tl-dot"></div>
                                </div>
                                <div class="tl-content">
                                    <div class="tl-header-box">
                                        <div class="tl-header-left">
                                            <div class="modern-job-header">
                                                <h3 class="job-title"><?= htmlspecialchars($exp['jabatan_perusahaan'] ?: '-'); ?></h3>
                                                <div class="company-name">
                                                    <?= htmlspecialchars($exp['nama_perusahaan'] ?: '-'); ?>
                                                </div>
                                            </div>
                                        </div>
                                                                                                                                                                                                                        
                                        <div class="tl-date-highlight">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line></svg>
                                            <?= formatTanggal($exp['tanggal_mulai']); ?> — <?= formatTanggal($exp['tanggal_selesai']); ?>
                                        </div>
                                    </div>
                                    
                                    <div class="tl-body-content">
                                        <div class="exp-grid-2">
                                            <div class="dp-item">
                                                <label>PEMBERI TUGAS / KLIEN</label>
                                                <span><?= htmlspecialchars($exp['pemberi_tugas'] ?: '-'); ?></span>
                                            </div>
                                            <div class="dp-item">
                                                <label>LOKASI PEKERJAAN</label>
                                                <span><?= htmlspecialchars($exp['lokasi_pekerjaan'] ?: '-'); ?></span>
                                            </div>
                                        </div>

                                        <div class="task-desc-container">
                                            <div class="desc-main-content">
                                                <label>LINGKUP KERJA & DESKRIPSI TUGAS</label>
                                                <span><?= nl2br(htmlspecialchars($exp['deskripsi_tugas'])); ?></span>
                                            </div>

                                            <?php if (!empty($ref['nama_pemberi_referensi'])): ?>
                                                <div class="ref-sub-section">
                                                    <div class="ref-identity">
                                                        <span class="ref-title">REFERENSI PROFESIONAL</span>
                                                        <div class="ref-name"><?= htmlspecialchars($ref['nama_pemberi_referensi']); ?></div>
                                                        <div class="ref-job"><?= htmlspecialchars($ref['jabatan_pemberi']); ?></div>
                                                    </div>

                                                    <div class="ref-action-footer">
                                                        <?php if (!empty($ref['file_referensi'])): ?>
                                                            <a href="uploads/referensi/<?= htmlspecialchars($ref['file_referensi']); ?>" target="_blank" class="btn-document">
                                                                Verifikasi Dokumen Pendukung
                                                            </a>
                                                        <?php else: ?>
                                                            <span class="btn-document-disabled">Tidak Ada Dokumen Fisik</span>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            <?php else: ?>
                                                <div class="ref-sub-section empty-ref-state">
                                                    <span class="text-muted-italic">Belum ada referensi yang dilampirkan</span>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                    <?php 
                        endwhile; 
                    else: 
                    ?>
                        <div class="empty-state">
                            <p>Belum ada riwayat pengalaman kerja & dokumen pendukung yang terdata.</p>
                        </div>
                    <?php endif; ?>
                </div>

                <a
                href="export_cv.php?id=<?= $d['id']; ?>"
                class="btn">

                Generate CV

                </a>
            </div>
        </div>
    </body>
<script src="script.js"></script>
</html>
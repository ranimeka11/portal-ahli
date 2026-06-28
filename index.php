<?php
session_start();

if(!isset($_SESSION['login'])){

    header("Location: landing.php");
    exit;

}

include 'config/koneksi.php';

if(!isset($_SESSION['role'])){
    $_SESSION['role'] = 'user';
}

$role = $_SESSION['role'];

// TOTAL TENAGA AHLI
$qTotal = mysqli_query($koneksi, "
    SELECT COUNT(*) as total
    FROM tenaga_ahli
");
$totalAhli = mysqli_fetch_assoc($qTotal)['total'];

// DATA PENDING (LOGIC RELASI & MANDATORY FIELDS)
$qPending = mysqli_query($koneksi, "
    SELECT COUNT(DISTINCT t.id) as total
    FROM tenaga_ahli t
    LEFT JOIN pendidikan p ON t.id = p.id_ahli
    LEFT JOIN pengalaman_kerja pk ON t.id = pk.id_ahli
    LEFT JOIN sertifikasi s ON t.id = s.id_ahli
    WHERE 
        (t.file_foto IS NULL OR t.file_foto = '') OR
        (t.nik IS NULL OR t.nik = '') OR
        (t.npwp IS NULL OR t.npwp = '') OR
        
        (p.id_ahli IS NULL) OR     -- Belum isi riwayat pendidikan
        (pk.id_ahli IS NULL) OR    -- Belum isi pengalaman kerja
        (s.id_ahli IS NULL)        -- Belum upload sertifikasi
");

if (!$qPending) {
    die("Error di Query Pending: " . mysqli_error($koneksi)); 
}

$totalPending = mysqli_fetch_assoc($qPending)['total'];

// SERTIFIKAT AKTIF
$qAktif = mysqli_query($koneksi, "
    SELECT COUNT(*) as total
    FROM sertifikasi
    WHERE masa_berlaku >= CURDATE()
");
$totalAktif = mysqli_fetch_assoc($qAktif)['total'];

// SERTIFIKAT EXPIRED
$qExpired = mysqli_query($koneksi, "
    SELECT COUNT(*) as total
    FROM sertifikasi
    WHERE masa_berlaku < CURDATE()
");
$totalExpired = mysqli_fetch_assoc($qExpired)['total'];

// RECENT ACTIVITY
$qActivity = mysqli_query($koneksi, "
    SELECT *
    FROM activity_log
    ORDER BY waktu DESC
    LIMIT 6
");

$query = mysqli_query($koneksi, "SELECT MAX(id) as last_id FROM tenaga_ahli");
$data = mysqli_fetch_assoc($query);
$last_id = $data['last_id'] ?? 0;
$next_id = $last_id + 1;
$kode_otomatis = 'TA-' . str_pad($next_id, 3, '0', STR_PAD_LEFT);

$qSetting = mysqli_query($koneksi, "SELECT * FROM settings LIMIT 1");
$setting = mysqli_fetch_assoc($qSetting);

$spreadsheet_id = $setting['spreadsheet_id'];
// Mengambil status dari query yang sama, default 0 jika kosong
$status_sync = isset($setting['auto_sync']) ? $setting['auto_sync'] : 0;

// SEARCH DATA AHLI
$search = mysqli_real_escape_string($koneksi, $_GET['search'] ?? '');
$status = mysqli_real_escape_string($koneksi, $_GET['status'] ?? '');

$where = "WHERE 1=1";
if(!empty($search)){
    $where .= " AND (nama LIKE '%$search%' OR jabatan LIKE '%$search%' OR email LIKE '%$search%' OR id_pekerja LIKE '%$search%')";
}
if(!empty($status)){
    $where .= " AND status_pegawai='$status'";
}

$queryAhli = "SELECT * FROM tenaga_ahli $where ORDER BY id DESC";
$resultAhli = mysqli_query($koneksi, $queryAhli);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Tenaga Ahli</title>
    <link rel="stylesheet" href="style.css?v=666">
</head>
<body class="mode-<?= $role; ?>">

    <div id="toast" class="toast">
        <div class="toast-content">
            <svg id="toast-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
            <span id="toast-message">Pesan notifikasi di sini</span>
        </div>
    </div>

    <div class="app-layout">
        
        <aside class="sidebar" style="display: flex; flex-direction: column; justify-content: space-between; height: 100vh;">
            <div class="sidebar-top" style="display: flex; flex-direction: column; gap: 20px; width: 100%;">
                <div class="sidebar-header" style="padding: 24px 15px 20px 28px; text-align: left; width: 100%; box-sizing: border-box; border-bottom: 1px solid #e2e8f0;">
                    <h2 style="margin: 0; font-size: 24px; font-weight: 800; letter-spacing: -0.5px; color: #0f172a; line-height: 1.1;">
                        Tri Bina <span style="color: #2563eb;">Buana</span>
                    </h2>
                    <span style="font-size: 11px; color: #94a3b8; font-weight: 700; text-transform: uppercase; letter-spacing: 1.5px; display: block; margin-top: 6px;">
                        Corporate Portal
                    </span>
                </div>

                <nav class="sidebar-nav" style="display: flex; flex-direction: column; gap: 8px;">
                    <button class="nav-item active" onclick="switchPage('dashboard', this)">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
                        Dashboard
                    </button>

                    <?php if($role == 'admin') : ?>
                    <button class="nav-item" onclick="switchPage('data-ahli', this)">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                        Data Ahli
                    </button>
                
                    <button class="nav-item admin-only" onclick="switchPage('pengaturan', this)">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
                        Pengaturan
                    </button>
                    <?php endif; ?>
                </nav>
            </div>

            <?php if($role == 'admin') : ?>
            <div class="sidebar-bottom" style="width: 100%; border-top: 1px solid #e2e8f0; margin-top: auto; padding: 0;">
                <button class="nav-item highlight-input" onclick="window.location.href='tambah_ahli.php'" style="width: 100%; box-sizing: border-box; display: flex; align-items: center; justify-content: center; gap: 8px; padding: 18px 16px; border-radius: 0; margin: 0; height: 55px;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0;">
                        <line x1="12" y1="5" x2="12" y2="19"></line>
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                    Tambah Tenaga Ahli
                </button>
            </div>
            <?php endif; ?>
        </aside>

        <main class="main-content" style="padding: 24px !important; background-color: #f8fafc !important; min-height: 100vh !important; display: block !important; box-sizing: border-box !important;">

            <div id="page-dashboard" class="page-content active">
                <header class="page-header" style="display: flex !important; justify-content: space-between !important; align-items: center !important; margin-top: 16px !important; margin-bottom: 28px !important; width: 100% !important; padding: 0 !important; max-width: none !important; box-sizing: border-box !important;">
                    <div style="text-align: left !important;">
                        <h1 style="margin: 0 0 6px 0 !important; font-family: 'Inter', sans-serif !important; font-size: 28px !important; font-weight: 600 !important; color: #1e293b !important;">Database Tenaga Ahli</h1>
                        <p style="margin: 0 !important; font-size: 14px !important; color: #64748b !important;">Cari personel berdasarkan nama, keahlian, atau dokumen.</p>
                    </div>

                    <div class="topbar-actions" style="display: flex !important; align-items: center !important; gap: 10px !important;">

                        <?php if($role == 'admin') : ?>
                            <span style="background: #fef2f2; color: #ef4444; border: 1px solid #fee2e2; height: 36px !important; padding: 0 14px !important; display: inline-flex !important; align-items: center !important; box-sizing: border-box !important; border-radius: 8px; font-size: 12px; font-weight: 700; font-family: 'Inter', sans-serif;">
                                Admin Mode
                            </span>
                            
                            <button onclick="window.location.href='pindah_mode.php?action=ke_user'" style="background: #f1f5f9; color: #334155; border: 1px solid #cbd5e1; height: 36px !important; padding: 0 16px !important; display: inline-flex !important; align-items: center !important; justify-content: center !important; box-sizing: border-box !important; border-radius: 8px; font-size: 12px; font-weight: 600; cursor: pointer; font-family: 'Inter', sans-serif; transition: all 0.2s;">
                                Lihat User Mode
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="margin-left: 6px; display: inline-block; vertical-align: middle;">
                                    <path d="M5 12h14"/>
                                    <path d="m12 5 7 7-7 7"/>
                                </svg>
                            </button>

                            <button onclick="window.location.href='logout.php'" style="background: #ffffff; color: #64748b; border: 1px solid #e2e8f0; height: 36px !important; padding: 0 16px !important; display: inline-flex !important; align-items: center !important; justify-content: center !important; box-sizing: border-box !important; border-radius: 8px; font-size: 12px; font-weight: 600; cursor: pointer; font-family: 'Inter', sans-serif;">
                                Logout
                            </button>

                        <?php elseif($role == 'user' && isset($_SESSION['role_asli']) && $_SESSION['role_asli'] == 'admin') : ?>
                            <span style="background: #fffbeb; color: #d97706; border: 1px solid #fde68a; height: 36px !important; padding: 0 14px !important; display: inline-flex !important; align-items: center !important; box-sizing: border-box !important; border-radius: 8px; font-size: 12px; font-weight: 700; font-family: 'Inter', sans-serif;">
                                User Mode (Admin)
                            </span>
                            
                            <button onclick="window.location.href='pindah_mode.php?action=kembali_ke_admin'" style="background: #ea580c; color: #ffffff; border: 1px solid #ea580c; height: 36px !important; padding: 0 16px !important; display: inline-flex !important; align-items: center !important; justify-content: center !important; box-sizing: border-box !important; border-radius: 8px; font-size: 12px; font-weight: 700; cursor: pointer; font-family: 'Inter', sans-serif; box-shadow: 0 2px 4px rgba(234,88,12,0.1);">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 6px; display: inline-block; vertical-align: middle;">
                                    <path d="m12 19-7-7 7-7"/>
                                    <path d="M19 12H5"/>
                                </svg>
                                Kembali ke Admin
                            </button>

                            <button onclick="window.location.href='logout.php'" style="background: #ffffff; color: #64748b; border: 1px solid #e2e8f0; height: 36px !important; padding: 0 16px !important; display: inline-flex !important; align-items: center !important; justify-content: center !important; box-sizing: border-box !important; border-radius: 8px; font-size: 12px; font-weight: 600; cursor: pointer; font-family: 'Inter', sans-serif;">
                                Logout
                            </button>

                        <?php else : ?>
                            <span style="background: #eff6ff; color: #2563eb; border: 1px solid #dbeafe; height: 36px !important; padding: 0 14px !important; display: inline-flex !important; align-items: center !important; box-sizing: border-box !important; border-radius: 8px; font-size: 12px; font-weight: 700; font-family: 'Inter', sans-serif;">
                                User Mode
                            </span>

                            <button onclick="window.location.href='logout.php'" style="background: #ffffff; color: #64748b; border: 1px solid #e2e8f0; height: 36px !important; padding: 0 16px !important; display: inline-flex !important; align-items: center !important; justify-content: center !important; box-sizing: border-box !important; border-radius: 8px; font-size: 12px; font-weight: 600; cursor: pointer; font-family: 'Inter', sans-serif;">
                                Logout
                            </button>

                        <?php endif; ?>

                    </div>
                </header>

                <div class="dashboard-stats" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px; margin-bottom: 30px;">
    
                    <div class="stat-card" style="background: #ffffff; border-radius: 12px; padding: 24px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -2px rgba(0,0,0,0.05); border-left: 6px solid #3b82f6; display: flex; justify-content: space-between; align-items: center; transition: transform 0.2s;">
                        <div class="stat-info">
                            <span class="stat-label" style="font-size: 13px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 8px;">Total Tenaga Ahli</span>
                            <h2 class="stat-value" style="font-size: 36px; font-weight: 800; color: #0f172a; margin: 0; line-height: 1; font-family: 'Inter', sans-serif;"><?= $totalAhli; ?></h2>
                        </div>
                        <div class="stat-icon" style="background: #eff6ff; padding: 16px; border-radius: 50%; color: #3b82f6; display: flex;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                        </div>
                    </div>
                    
                    <div class="stat-card" style="background: #fff7ed; border-radius: 12px; padding: 24px; box-shadow: 0 10px 15px -3px rgba(234, 88, 12, 0.15); border-left: 6px solid #f97316; display: flex; justify-content: space-between; align-items: center; transition: transform 0.2s;">
                        <div class="stat-info">
                            <span class="stat-label" style="font-size: 13px; font-weight: 800; color: #ea580c; text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 8px;">Data Pending</span>
                            <h2 class="stat-value" style="font-size: 36px; font-weight: 800; color: #9a3412; margin: 0; line-height: 1; font-family: 'Inter', sans-serif;"><?= $totalPending; ?></h2>
                        </div>
                        <div class="stat-icon" style="background: #ffedd5; padding: 16px; border-radius: 50%; color: #ea580c; display: flex;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                        </div>
                    </div>

                    <div class="stat-card" style="background: #ffffff; border-radius: 12px; padding: 24px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -2px rgba(0,0,0,0.05); border-left: 6px solid #10b981; display: flex; justify-content: space-between; align-items: center; transition: transform 0.2s;">
                        <div class="stat-info">
                            <span class="stat-label" style="font-size: 13px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 8px;">Sertifikat Aktif</span>
                            <h2 class="stat-value" style="font-size: 36px; font-weight: 800; color: #0f172a; margin: 0; line-height: 1; font-family: 'Inter', sans-serif;"><?= $totalAktif; ?></h2>
                        </div>
                        <div class="stat-icon" style="background: #ecfdf5; padding: 16px; border-radius: 50%; color: #10b981; display: flex;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                        </div>
                    </div>

                    <div class="stat-card" style="background: #fef2f2; border-radius: 12px; padding: 24px; box-shadow: 0 10px 15px -3px rgba(239, 68, 68, 0.15); border-left: 6px solid #ef4444; display: flex; justify-content: space-between; align-items: center; transition: transform 0.2s;">
                        <div class="stat-info">
                            <span class="stat-label" style="font-size: 13px; font-weight: 800; color: #dc2626; text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 8px;">Masa Berlaku Habis</span>
                            <h2 class="stat-value" style="font-size: 36px; font-weight: 800; color: #991b1b; margin: 0; line-height: 1; font-family: 'Inter', sans-serif;"><?= $totalExpired; ?></h2>
                        </div>
                        <div class="stat-icon" style="background: #fee2e2; padding: 16px; border-radius: 50%; color: #ef4444; display: flex;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>
                        </div>
                    </div>

                </div>

                <?php if($role == 'admin') : ?>
                <div class="action-header" style="display: flex !important; gap: 12px !important; margin-bottom: 24px !important; justify-content: flex-end !important;">
                    <button class="btn-export-excel admin-only" onclick="exportToSpreadsheet()" style="padding: 10px 16px; border: 1px solid #e2e8f0; border-radius: 8px; background: white; cursor: pointer; display: flex; align-items: center; gap: 8px; font-weight: 600; font-size: 13px; color: #475569;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
                        Export
                    </button>
                    <button class="btn-add-data admin-only" onclick="window.location.href='tambah_ahli.php'" style="background-color: #2563eb; color: white; padding: 10px 16px; border: none; border-radius: 8px; font-weight: 600; font-size: 13px; cursor: pointer; display: flex; align-items: center; gap: 8px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                        Tambah Ahli
                    </button>
                </div>
                <?php endif; ?>

                <?php if($role == 'admin') : ?>
                <div class="recent-activity-card" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; margin-bottom: 28px; box-shadow: 0 1px 3px rgba(0,0,0,0.02); font-family: 'Inter', sans-serif;">
                    <div class="activity-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid #f1f5f9; padding-bottom: 14px;">
                        <h3 style="font-size: 16px; font-weight: 700; color: #0f172a; margin: 0;">Aktivitas Terbaru</h3>
                        <span style="font-size: 11px; font-weight: 700; color: #2563eb; background: #eff6ff; padding: 4px 10px; border-radius: 20px; text-transform: uppercase; letter-spacing: 0.5px;">Realtime Update</span>
                    </div>
                    <div class="activity-list" style="display: flex; flex-direction: column; gap: 20px; position: relative; padding-left: 24px;">
                        <div style="position: absolute; left: 5px; top: 8px; bottom: 8px; width: 2px; background: #e2e8f0;"></div>
                        <?php while($activity = mysqli_fetch_assoc($qActivity)) : ?>
                            <div class="activity-item" style="display: flex; align-items: flex-start; position: relative; padding: 2px 0;">
                                <div class="activity-dot" style="position: absolute; left: -24px; top: 4px; width: 10px; height: 10px; border-radius: 50%; background: #2563eb; border: 2px solid #ffffff; box-shadow: 0 0 0 3px #dbeafe; z-index: 2;"></div>
                                <div class="activity-content" style="display: flex; flex-direction: column; gap: 4px; text-align: left;">
                                    <strong style="font-size: 14px; font-weight: 600; color: #334155; line-height: 1.4; margin: 0;"><?= $activity['aktivitas']; ?></strong>
                                    <p style="font-size: 12px; color: #94a3b8; margin: 0; font-weight: 500;"><span style="vertical-align: middle; margin-right: 4px;">🕒</span><?= date('d M Y H:i', strtotime($activity['waktu'])); ?></p>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>
                <?php endif; ?>
        
                <div class="search-container-v3">
                    <div class="search-main-row">
                        <div class="search-input-group">
                            <svg class="icon-search" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                            <input type="text" placeholder="Cari Nama atau ID Tenaga Ahli..." id="smartSearch" onkeyup="applyFilters()">
                        </div>
                        <button class="btn-filter-toggle" onclick="toggleFilter()">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="4" y1="21" x2="4" y2="14"></line><line x1="4" y1="10" x2="4" y2="3"></line><line x1="12" y1="21" x2="12" y2="12"></line><line x1="12" y1="8" x2="12" y2="3"></line><line x1="20" y1="21" x2="20" y2="16"></line><line x1="20" y1="12" x2="20" y2="3"></line><line x1="1" y1="14" x2="7" y2="14"></line><line x1="9" y1="8" x2="15" y2="8"></line><line x1="17" y1="16" x2="23" y2="16"></line></svg>
                            Filter
                        </button>
                        <button class="btn-primary-search" onclick="applyFilters()">Cari</button>
                    </div>
                </div>

                <div class="filter-dropdown-area" id="filterArea">
                    <div class="filter-grid">
                        <div class="filter-item">
                            <label>Posisi Relevan</label>
                            <select id="posisi" onchange="applyFilters()">
                                <option value="">Semua Posisi</option>
                                <?php
                                $qPosisi = mysqli_query($koneksi, "SELECT DISTINCT keahlian FROM tenaga_ahli WHERE keahlian IS NOT NULL AND keahlian != '' ORDER BY keahlian ASC");
                                while($posisi = mysqli_fetch_assoc($qPosisi)) :
                                ?>
                                    <option value="<?= strtolower($posisi['keahlian']); ?>"><?= $posisi['keahlian']; ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="filter-item">
                            <label>Pendidikan</label>
                            <select id="pendidikan" onchange="applyFilters()">
                                <option value="">Semua</option>
                                <option value="s1">S1</option>
                                <option value="s2">S2</option>
                            </select>
                        </div>
                        <div class="filter-item">
                            <label>Status Berkas</label>
                            <select id="status" onchange="applyFilters()">
                                <option value="">Semua</option>
                                <option value="lengkap">Lengkap</option>
                                <option value="pending">Pending</option>
                                <option value="expired">Expired</option>
                                <option value="belum sertifikasi">Belum Sertifikasi</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="card table-card">
                    <table class="data-table">
                        <thead>
                            <tr class="table-row">
                                <th>Tenaga Ahli</th>
                                <th>Posisi</th>
                                <th>Pendidikan Terakhir</th>
                                <th>Status</th>
                                <th style="text-align: right;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tableBody">
                        <?php
                        $ambil = mysqli_query($koneksi, "SELECT * FROM tenaga_ahli ORDER BY id DESC");
                        while($row = mysqli_fetch_assoc($ambil)) :
                            $idAhli = $row['id'];
                            $qPendidikan = mysqli_query($koneksi, "SELECT jenjang FROM pendidikan WHERE id_ahli = '$idAhli' ORDER BY id_pendidikan DESC LIMIT 1");
                            $dataPendidikan = mysqli_fetch_assoc($qPendidikan);
                            $jenjang = strtolower($dataPendidikan['jenjang'] ?? '-');

                            $statusData = 'lengkap';
                            if(empty($row['file_foto']) || empty($dataPendidikan['jenjang'])){
                                $statusData = 'pending';
                            }

                            $qSertifikat = mysqli_query($koneksi, "SELECT masa_berlaku FROM sertifikasi WHERE id_ahli = '$idAhli' ORDER BY masa_berlaku DESC LIMIT 1");
                            $dataSertifikat = mysqli_fetch_assoc($qSertifikat);

                            if(!$dataSertifikat){
                                $statusData = 'belum sertifikasi';
                            } elseif(strtotime($dataSertifikat['masa_berlaku']) < time()){
                                $statusData = 'expired';
                            }
                        ?>
                        <tr class="table-row" data-keahlian="<?= strtolower($row['keahlian']); ?>" data-pendidikan="<?= $jenjang; ?>" data-status="<?= strtolower($statusData); ?>">
                            <td>
                                <div class="table-user">
                                    <div class="user-avatar">
                                        <?php if(!empty($row['file_foto'])) : ?>
                                            <img src="uploads/foto/<?= $row['file_foto']; ?>" alt="Foto" class="avatar-img">
                                        <?php else : ?>
                                            <?= strtoupper(substr($row['nama'], 0, 1)); ?>
                                        <?php endif; ?>
                                    </div>
                                    <div>
                                        <strong><?= $row['nama']; ?></strong><br>
                                        <small><?= $row['id_pekerja']; ?></small>
                                    </div>
                                </div>
                            </td>
                            <td><?= $row['keahlian']; ?></td>
                            <td><?= $dataPendidikan['jenjang'] ?? '-'; ?></td>
                            <td>
                                <span class="status <?= str_replace(' ', '-', $statusData); ?>">
                                    <?= ucfirst($statusData); ?>
                                </span>
                            </td>
                            <td style="text-align:right;">
                                <a href="detail_ahli.php?id=<?= $row['id']; ?>" class="btn-detail">View Detail</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div id="page-data-ahli" class="page-content">
                <div class="table-container">
                    <div class="header-area data-ahli-header">
                        <h2>Data Tenaga Ahli</h2>
                    </div>

                    <form class="filter-bar" onsubmit="return false;">
                        <input type="text" name="search" placeholder="Cari nama, jabatan, email..." onkeyup="filterDataAhli()">
                        <select name="status" onchange="filterDataAhli()">
                            <option value="">Semua Status</option>
                            <option value="Tetap" <?= ($_GET['status'] ?? '') == 'Tetap' ? 'selected' : '' ?>>Tetap</option>
                            <option value="Kontrak" <?= ($_GET['status'] ?? '') == 'Kontrak' ? 'selected' : '' ?>>Kontrak</option>
                        </select>
                        <button type="button" onclick="filterDataAhli()" class="btn-search-ahli">Cari Data</button>
                    </form>

                    <table>
                        <thead>
                            <tr>
                                <th>Foto</th>
                                <th>Informasi Dasar</th>
                                <th>Jabatan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if(mysqli_num_rows($resultAhli) > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($resultAhli)): ?>
                            <tr>
                                <td>
                                    <?php if(!empty($row['file_foto']) && file_exists("uploads/foto/".$row['file_foto'])): ?>
                                        <img src="uploads/foto/<?php echo $row['file_foto']; ?>" class="img-thumbnail">
                                    <?php else: ?>
                                        <div class="no-pic">No Pic</div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <strong><?php echo $row['nama']; ?></strong><br>
                                    <small style="color:#94a3b8;"><?php echo $row['email']; ?></small>
                                </td>
                                <td><?php echo $row['keahlian']; ?></td>
                                <td>
                                    <span class="badge <?= $row['status_pegawai'] == 'Tetap' ? 'badge-success' : 'badge-warning'; ?>">
                                        <?php echo $row['status_pegawai']; ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="detail_ahli.php?id=<?php echo $row['id']; ?>" class="btn-action btn-view">Detail</a>
                                        <a href="edit_ahli.php?id=<?php echo $row['id']; ?>" class="btn-action btn-edit">Edit</a>
                                        <button type="button" class="btn-action btn-delete" onclick="confirmCustomDelete('hapus_ahli.php?id=<?php echo $row['id']; ?>')">Hapus</button>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="empty-state">Data tidak ditemukan</td>
                            </tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <?php if($role == 'admin') : ?>
            <div id="page-pengaturan" class="page-content settings-page-container">
                <header class="settings-main-header">
                    <div class="settings-header-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
                    </div>
                    <div class="settings-header-text">
                        <h1>Pengaturan Sistem</h1>
                        <p>Kelola konfigurasi akun, sinkronisasi pangkalan data, dan integrasi Google Spreadsheet.</p>
                    </div>
                </header>

                <div class="settings-cards-stack">
                    <article class="settings-row-card">
                        <div class="settings-sidebar-info">
                            <h3>Keamanan Akun</h3>
                            <p>Perbarui kredensial login berkala untuk menjaga keamanan data portal admin.</p>
                        </div>
                        <div class="settings-main-content">
                            <form action="update_password.php" method="POST" class="settings-internal-form">
                                <div class="settings-input-group">
                                    <label>Email Admin</label>
                                    <input type="email" value="<?= $_SESSION['admin_email'] ?? 'admin@portalpro.com'; ?>" readonly class="settings-field field-readonly">
                                </div>
                                <div class="settings-input-row">
                                    <div class="settings-input-group">
                                        <label>Password Lama</label>
                                        <input type="password" name="old_password" class="settings-field" placeholder="••••••••" required>
                                    </div>
                                    <div class="settings-input-group">
                                        <label>Password Baru</label>
                                        <input type="password" name="new_password" class="settings-field" placeholder="Minimal 6 karakter" required>
                                    </div>
                                </div>
                                <div class="settings-action-footer">
                                    <button type="submit" class="settings-btn btn-indigo">Simpan Perubahan Password</button>
                                </div>
                            </form>
                        </div>
                    </article>

                    <article class="settings-row-card">
                        <div class="settings-sidebar-info">
                            <h3>Integrasi Google Spreadsheet</h3>
                            <p>Hubungkan pangkalan data tenaga ahli langsung ke cloud storage Google Spreadsheet Anda.</p>
                        </div>
                        <div class="settings-main-content">
                            <div class="settings-input-group">
                                <label>Spreadsheet ID Aktif</label>
                                <div class="settings-input-with-button">
                                    <input type="text" value="1BvBMVaBy7X9jEjS..." readonly class="settings-field field-readonly field-mono">
                                    <button type="button" class="settings-inline-btn">Ubah ID</button>
                                </div>
                            </div>

                            <div class="settings-toggle-container">
                                <div class="settings-toggle-desc">
                                    <h4>Sinkronisasi Otomatis</h4>
                                    <p>Otomatis mengirimkan pembaruan data ke lembar kerja cloud setiap ada perubahan.</p>
                                </div>
                                <label class="settings-switch-wrapper">
                                    <input type="checkbox" id="autoSyncToggle" <?= $status_sync == 1 ? 'checked' : ''; ?>>
                                    <span class="settings-switch-slider"></span>
                                </label>
                            </div>

                            <div class="settings-meta-box">
                                <div class="settings-meta-item">
                                    <span class="settings-meta-label">Status Koneksi</span>
                                    <span class="settings-status-tag status-connected"><span class="status-pulse"></span>Terhubung</span>
                                </div>
                                <div class="settings-meta-item">
                                    <span class="settings-meta-label">Terakhir Sinkron</span>
                                    <strong class="settings-meta-val" id="sync-time-display">2 menit yang lalu</strong>
                                </div>
                            </div>

                            <div class="settings-action-footer group-buttons">
                                <button type="button" id="btn-sync-spreadsheet" class="settings-btn btn-green">
                                    <svg class="icon-spin" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21.5 2v6h-6M21.34 15.57a10 10 0 1 1-.57-8.38l5.67-5.67"/></svg>
                                    <span>Sinkronkan Sekarang</span>
                                </button>
                                <a href="https://docs.google.com/spreadsheets/d/1f8ZVy67CVS1zi9HBSd9zdr12cyiam96G6k8wA2to-VQ/edit" target="_blank" class="btn-spreadsheet">
                                    <i class="ri-file-excel-line"></i> Buka Spreadsheet Sumber
                                </a>
                                <button type="button" class="settings-btn btn-link-red">Putuskan Koneksi</button>
                            </div>
                        </div>
                    </article>

                    <article class="settings-row-card card-danger-zone">
                        <div class="settings-sidebar-info">
                            <h3 class="txt-danger">Tindakan Berbahaya</h3>
                            <p class="txt-danger-sub">Area penghapusan data krusial. Seluruh tindakan di bawah ini bersifat permanen.</p>
                        </div>
                        <div class="settings-main-content">
                            <div class="danger-info-block">
                                <span class="badge-danger">Permanen</span>
                                <h4>Reset Seluruh Database Portal</h4>
                                <p>Menghapus permanen seluruh berkas data, dokumen, sertifikasi, dan riwayat pengalaman kerja tenaga ahli.</p>
                            </div>
                            <div class="danger-action-block">
                                <input type="text" id="input-confirm-reset" class="settings-field field-danger-focus" placeholder="Ketik 'RESET' untuk konfirmasi">
                                <button id="btn-reset-db" class="settings-btn btn-danger-solid" disabled>Hapus Data Permanen</button>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
            <?php endif; ?>

        </main> 
    </div> 

    <div id="customDeleteModal" class="modal-overlay" style="display:none; align-items:center; justify-content:center; z-index:99999;">
        <div style="background:#fff; width:340px; border-radius:16px; padding:24px; text-align:center; box-shadow:0 10px 40px rgba(0,0,0,0.1);">
            <div style="width:50px; height:50px; background:#fee2e2; color:#ef4444; border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 16px;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"></path><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
            </div>
            <h3 style="margin:0 0 8px; color:#0f172a; font-size:18px;">Hapus Data?</h3>
            <p style="margin:0 0 24px; color:#64748b; font-size:14px; line-height:1.5;">Data yang dihapus tidak dapat dikembalikan. Yakin ingin melanjutkan?</p>
            
            <div style="display:flex; gap:10px;">
                <button onclick="closeDeleteModal()" style="flex:1; padding:12px; border:1px solid #e2e8f0; background:#fff; color:#475569; border-radius:10px; cursor:pointer; font-weight:600;">Batal</button>
                <a href="#" id="confirmDeleteBtn" style="flex:1; padding:12px; background:#ef4444; color:#fff; border:none; border-radius:10px; text-decoration:none; font-weight:600;">Ya, Hapus</a>
            </div>
        </div>
    </div>

<script src="script.js?v=999"></script>
<script type="module" src="firebase-config.js"></script>

<?php if(isset($_SESSION['notif_pesan'])): ?>
    <script>
        // Ini PHP yang manggil fungsi JS lo
        showToast("<?php echo $_SESSION['notif_pesan']; ?>", "success");
    </script>
    <?php unset($_SESSION['notif_pesan']); // Hapus suratnya biar nggak muncul lagi kalau di-refresh ?>
<?php endif; ?>
</body>
</html>
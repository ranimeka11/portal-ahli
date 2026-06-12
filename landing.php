<?php
session_start();

if(isset($_SESSION['login'])){
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Tenaga Ahli - PT. Tribina Buana</title>
    
    <!-- 1. Custom CSS Asli Lu -->
    <link class="styles" rel="stylesheet" href="landing.css">
    
    <!-- 2. TAILWIND ENGINE CDN (Ini yang tadi ketinggalan) -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Google Fonts: Inter (Biar sinkron dengan font di CSS) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>

<div class="fullscreen-wrapper">
    
    <!-- ================= SISI KIRI: BRAND VISUAL PANEL ================= -->
    <div class="brand-panel">
        <div class="brand-inner">
            <span class="system-badge">Enterprise Portal</span>
            <h2>PT. TRIBINA BUANA</h2>
            <p>Sistem Informasi Terintegrasi Manajemen Kompetensi, Sertifikasi, dan Rekam Jejak Digital Tenaga Ahli.</p>
        </div>
        <div class="brand-footer">
            <p>&copy; <?php echo date('Y'); ?> PT. Tribina Buana. All Rights Reserved.</p>
        </div>
    </div>

    <!-- ================= SISI KANAN: INTEGRATED LOGIN FORM (PREMIUM REFINED) ================= -->
    <div class="control-panel flex flex-col justify-center items-center p-8 sm:p-12 md:p-16 bg-white min-h-screen">
        <!-- Lebar dinaikin ke max-w-[420px] biar proporsi grid desktop-nya super pas -->
        <div class="w-full max-w-[420px] mx-auto space-y-10">
            
            <!-- Bagian Head: Logo & Titling Terkelompok Rapi -->
            <div class="flex flex-col items-center text-center space-y-6">
                <div class="h-24 w-auto flex items-center justify-center">
                    <img src="uploads/profile/logo-tribina.png" alt="Logo PT. Tribina Buana" class="h-full object-contain">
                </div>
                <div class="space-y-1.5">
                    <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight sm:text-3xl">Portal Tenaga Ahli</h1>
                    <p class="text-sm text-slate-400 font-medium">Hello! Welcome back, silakan masuk ke akun Anda.</p>
                </div>
            </div>

            <!-- Form Konten dengan Spacing Proposional -->
            <form id="login-form" action="proses_login.php" method="POST" class="space-y-6">
                
                <!-- 🟥 BOX ALERT ERROR (Tetap stand-by dengan layout rapi) -->
                <div id="error-alert" class="hidden p-4 rounded-xl bg-red-50 border border-red-100 flex items-center gap-3 transition-all">
                    <svg class="w-5 h-5 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <span id="error-message" class="text-xs font-semibold text-red-700 leading-relaxed"></span>
                </div>

                <!-- SEGMENTED TABS (Dibuat lebih sleek & menyatu) -->
                <div class="space-y-2">
                    <label class="text-[11px] font-bold text-slate-400 uppercase tracking-widest block text-center">Mode Akses</label>
                    <div class="grid grid-cols-2 gap-1 p-1 bg-slate-100/80 rounded-xl border border-slate-200/50">
                        <!-- Tab User -->
                        <button type="button" id="tab-user" onclick="switchMode('user')" class="w-full py-2.5 text-xs font-bold rounded-lg transition-all duration-200 bg-white text-blue-600 shadow-sm focus:outline-none">
                            User Mode
                        </button>
                        <!-- Tab Admin -->
                        <button type="button" id="tab-admin" onclick="switchMode('admin')" class="w-full py-2.5 text-xs font-bold rounded-lg transition-all duration-200 text-slate-500 hover:text-slate-800 focus:outline-none">
                            Admin Mode
                        </button>
                    </div>
                    <input type="hidden" name="mode" id="auth-mode" value="user">
                </div>

                <!-- Input Fields Group -->
                <div class="space-y-4">
                    <!-- Input Email -->
                    <div class="space-y-1.5">
                        <label class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Email Address</label>
                        <input 
                            type="email" 
                            name="email" 
                            placeholder="nama@perusahaan.com" 
                            class="w-full px-4 py-3.5 rounded-xl bg-slate-50 border border-slate-200/70 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:bg-white focus:border-slate-950 focus:ring-4 focus:ring-slate-950/5 transition-all duration-200"
                            required
                        >
                    </div>

                    <!-- Input Password -->
                    <div class="space-y-1.5">
                        <label class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Password</label>
                        <input 
                            type="password" 
                            name="password" 
                            placeholder="••••••••" 
                            class="w-full px-4 py-3.5 rounded-xl bg-slate-50 border border-slate-200/70 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:bg-white focus:border-slate-950 focus:ring-4 focus:ring-slate-950/5 transition-all duration-200"
                            required
                        >
                    </div>
                </div>

                <!-- Button Submit (Padding ditebelin biar kokoh) -->
                <button 
                    type="submit" 
                    id="btn-submit" 
                    class="w-full py-4 px-4 mt-2 rounded-xl text-sm font-bold text-white tracking-wide bg-blue-600 hover:bg-blue-700 shadow-lg shadow-blue-600/10 focus:outline-none focus:ring-4 focus:ring-blue-500/20 transition-all duration-200"
                >
                    Masuk sebagai User
                </button>
            </form>

        </div>
    </div>

</div>

<!-- Script Switcher Mode Login -->
<script>
    function switchMode(mode) {
        document.getElementById('auth-mode').value = mode;
        
        const tabUser = document.getElementById('tab-user');
        const tabAdmin = document.getElementById('tab-admin');
        const btnSubmit = document.getElementById('btn-submit');

        if (mode === 'user') {
            tabUser.className = "w-full py-2 text-xs font-bold rounded-lg transition-all duration-200 bg-white text-blue-600 shadow-sm";
            tabAdmin.className = "w-full py-2 text-xs font-bold rounded-lg transition-all duration-200 text-slate-500 hover:text-slate-800";
            
            btnSubmit.innerText = "Masuk sebagai User";
            btnSubmit.className = "w-full py-3.5 px-4 mt-2 rounded-xl text-sm font-bold text-white tracking-wide bg-blue-600 hover:bg-blue-700 shadow-md shadow-blue-600/10 transition-all duration-200";
        } else {
            tabUser.className = "w-full py-2 text-xs font-bold rounded-lg transition-all duration-200 text-slate-500 hover:text-slate-800";
            tabAdmin.className = "w-full py-2 text-xs font-bold rounded-lg transition-all duration-200 bg-white text-indigo-600 shadow-sm";
            
            btnSubmit.innerText = "Masuk sebagai Admin";
            btnSubmit.className = "w-full py-3.5 px-4 mt-2 rounded-xl text-sm font-bold text-white tracking-wide bg-indigo-600 hover:bg-indigo-700 shadow-md shadow-indigo-600/10 transition-all duration-200";
        }
    }

    // --- JAVASCRIPT UTK INTERCEPT FORM SUBMISSION (AJAX) ---
    document.getElementById('login-form').addEventListener('submit', function(e) {
        e.preventDefault(); // Mencegah browser reload/pindah halaman asli

        const formData = new FormData(this);
        const errorAlert = document.getElementById('error-alert');
        const errorMessage = document.getElementById('error-message');
        const btnSubmit = document.getElementById('btn-submit');
        
        // Sembunyikan alert lama kalau ada
        errorAlert.classList.add('hidden');
        
        // Ubah status tombol jadi Loading State
        btnSubmit.disabled = true;
        const originalBtnText = btnSubmit.innerText;
        btnSubmit.innerText = "Memverifikasi Akun...";

        // Kirim data ke proses_login.php secara background
        fetch('proses_login.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json()) // Kita expect return-nya berupa format JSON
        .then(data => {
            // Kembalikan status tombol tombol
            btnSubmit.disabled = false;
            btnSubmit.innerText = originalBtnText;

            if (data.status === 'success') {
                // Jika sukses, langsung lempar ke halaman index/dashboard yang sesuai
                window.location.href = data.redirect;
            } else {
                // Jika gagal, munculkan box alert merah dan isi teks pesannya
                errorAlert.classList.remove('hidden');
                errorMessage.innerText = data.message;
            }
        })
        .catch(error => {
            btnSubmit.disabled = false;
            btnSubmit.innerText = originalBtnText;
            errorAlert.classList.remove('hidden');
            errorMessage.innerText = "Terjadi kegagalan sistem. Coba beberapa saat lagi.";
        });
    });
</script>
</body>
</html>
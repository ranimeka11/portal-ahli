<?php

session_start();

if(isset($_SESSION['login'])){
    header("Location: index.php");
    exit;
}

$mode = $_GET['mode'] ?? 'user';

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Portal - PT. Tribina Buana</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#0f172a] min-h-screen flex flex-col justify-between p-4 md:p-8 relative overflow-x-hidden antialiased">

    <!-- Efek Ambient Glow Premium di Background biar gak kosong -->
    <div class="absolute top-[-20%] left-[-10%] w-[600px] h-[600px] rounded-full bg-blue-900/20 blur-[120px] pointer-events-none"></div>
    <div class="absolute bottom-[-20%] right-[-10%] w-[600px] h-[600px] rounded-full bg-indigo-900/20 blur-[120px] pointer-events-none"></div>

    <!-- Container Utama -->
    <div class="flex-1 flex flex-col justify-center items-center w-full z-10">
        
        <!-- Card Login Premium (Lebih Lebar & Berdimensi) -->
        <div class="w-full max-w-[490px] bg-white rounded-2xl shadow-[0_25px_50px_-12px_rgba(0,0,0,0.5)] border border-slate-800/10 p-10 md:p-12 transition-all duration-300">
            
            <!-- Bagian Logo (Udah Gede & Berwibawa) -->
            <div class="w-full flex justify-center mb-8">
                <img src="uploads/profile/logo-tribina.png" alt="Logo PT. Tribina Buana" class="h-20 w-auto object-contain">
            </div>

            <!-- Header Text & Badge -->
            <div class="text-center space-y-2.5 mb-8">
                <?php if($mode == 'admin'): ?>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-indigo-50 text-indigo-600 border border-indigo-100 uppercase tracking-wider">
                        <span class="w-1.5 h-1.5 rounded-full bg-indigo-500 animate-pulse"></span>
                        Admin Portal
                    </span>
                <?php else: ?>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-600 border border-blue-100 uppercase tracking-wider">
                        <span class="w-1.5 h-1.5 rounded-full bg-blue-500 animate-pulse"></span>
                        User Portal
                    </span>
                <?php endif; ?>
                
                <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">
                    Selamat Datang Kembali
                </h1>
                <p class="text-sm text-slate-400 font-medium">
                    Silakan masukkan kredensial hak akses Anda.
                </p>
            </div>

            <!-- Form Konten -->
            <form action="proses_login.php" method="POST" class="space-y-5">
                
                <input type="hidden" name="mode" value="<?= $mode ?>">

                <!-- Input Email -->
                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Alamat Email</label>
                    <input 
                        type="email" 
                        name="email" 
                        placeholder="nama@perusahaan.com" 
                        class="w-full px-4 py-3.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition-all"
                        required
                    >
                </div>

                <!-- Input Password -->
                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Kata Sandi</label>
                    <input 
                        type="password" 
                        name="password" 
                        placeholder="••••••••" 
                        class="w-full px-4 py-3.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition-all"
                        required
                    >
                </div>

                <!-- Tombol Submit -->
                <button 
                    type="submit" 
                    class="w-full py-4 px-6 mt-2 rounded-xl text-sm font-bold text-white tracking-wide transition-all duration-200 focus:outline-none focus:ring-4 
                    <?= $mode == 'admin' 
                        ? 'bg-indigo-600 hover:bg-indigo-700 shadow-lg shadow-indigo-600/20 focus:ring-indigo-500/20' 
                        : 'bg-blue-600 hover:bg-blue-700 shadow-lg shadow-blue-600/20 focus:ring-blue-500/20'; ?>"
                >
                    Masuk ke Dashboard
                </button>

            </form>

            <!-- Back Navigasi -->
            <div class="mt-8 pt-6 border-t border-slate-100 text-center">
                <a href="landing.php" class="inline-flex items-center text-xs font-bold text-slate-400 hover:text-slate-600 transition-colors group">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 mr-1.5 transform group-hover:-translate-x-0.5 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali ke Pilih Mode
                </a>
            </div>

        </div>

    </div>

    <!-- Footer Bawah -->
    <div class="w-full text-center text-xs text-slate-500 font-medium pt-6 z-10">
        &copy; 2026 PT. Tribina Buana. All Rights Reserved.
    </div>

</body>
</html>
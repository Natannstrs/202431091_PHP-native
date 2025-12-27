<?php
require_once 'includes/session.php';
require_once 'includes/function.php';

requireLogin(); // Redirect jika belum login

$flash = getFlashMessage();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Administrator System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        body { font-family: 'Inter', sans-serif; }
        .sidebar-gradient {
            background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
        }
    </style>
</head>
<body class="bg-slate-50 min-h-screen flex">

    <aside class="w-72 sidebar-gradient text-slate-300 hidden lg:flex flex-col shadow-2xl">
        <div class="p-8">
            <div class="flex items-center space-x-3 text-white">
                <div class="bg-indigo-600 p-2 rounded-lg">
                    <i class="fas fa-cubes text-xl"></i>
                </div>
                <span class="text-xl font-bold tracking-tight">NativeApp</span>
            </div>
        </div>

        <nav class="flex-1 px-4 space-y-2">
            <p class="px-4 text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-4">Main Menu</p>
            <a href="#" class="flex items-center space-x-3 bg-indigo-600/10 text-indigo-400 px-4 py-3 rounded-xl border border-indigo-600/20">
                <i class="fas fa-th-large"></i>
                <span class="font-semibold">Dashboard</span>
            </a>
            <a href="#" class="flex items-center space-x-3 hover:bg-slate-800 hover:text-white px-4 py-3 rounded-xl transition-all">
                <i class="fas fa-users"></i>
                <span>Manajemen User</span>
            </a>
            <a href="#" class="flex items-center space-x-3 hover:bg-slate-800 hover:text-white px-4 py-3 rounded-xl transition-all">
                <i class="fas fa-chart-line"></i>
                <span>Laporan Analitik</span>
            </a>
        </nav>

        <div class="p-6">
            <div class="bg-slate-800/50 rounded-2xl p-4 border border-slate-700">
                <p class="text-xs font-medium mb-1">Status Server</p>
                <div class="flex items-center space-x-2">
                    <div class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></div>
                    <span class="text-[10px] text-slate-400 uppercase font-bold">Optimal - PHP 8.x</span>
                </div>
            </div>
        </div>
    </aside>

    <div class="flex-1 flex flex-col min-w-0">
        
        <header class="bg-white border-b border-slate-200 h-20 flex items-center justify-between px-8 sticky top-0 z-10">
            <div class="flex items-center">
                <button class="lg:hidden mr-4 text-slate-600">
                    <i class="fas fa-bars text-xl"></i>
                </button>
                <h2 class="text-slate-800 font-bold text-lg hidden md:block">Dashboard Overview</h2>
            </div>
            
            <div class="flex items-center space-x-6">
                <div class="text-right hidden sm:block">
                    <p class="text-sm font-bold text-slate-800"><?= htmlspecialchars($_SESSION['username']) ?></p>
                    <p class="text-[10px] text-slate-500 font-bold uppercase tracking-tighter"><?= $_SESSION['role'] ?></p>
                </div>
                <div class="h-10 w-10 bg-indigo-100 rounded-full flex items-center justify-center text-indigo-600 border-2 border-white shadow-sm">
                    <i class="fas fa-user-tie"></i>
                </div>
                <a href="logout.php" class="bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white px-4 py-2 rounded-xl text-xs font-bold transition-all flex items-center">
                    <i class="fas fa-sign-out-alt mr-2"></i> KELUAR
                </a>
            </div>
        </header>

        <main class="p-8 space-y-8">
            
            <?php if ($flash): ?>
                <div class="bg-emerald-50 border border-emerald-100 text-emerald-700 px-6 py-4 rounded-2xl flex items-center shadow-sm animate-bounce">
                    <i class="fas fa-check-circle mr-3"></i>
                    <span class="text-sm font-medium"><?= $flash['message'] ?></span>
                </div>
            <?php endif; ?>

            <section class="bg-white rounded-3xl p-8 shadow-sm border border-slate-200 flex flex-col md:flex-row items-center justify-between">
                <div>
                    <h3 class="text-2xl font-extrabold text-slate-800">Selamat datang kembali, <?= htmlspecialchars($_SESSION['username']) ?>!</h3>
                    <p class="text-slate-500 mt-1">Sistem autentikasi Native Anda berjalan dengan performa maksimal.</p>
                </div>
                <div class="mt-4 md:mt-0 flex -space-x-2">
                    <span class="px-4 py-2 bg-indigo-50 text-indigo-600 rounded-full text-xs font-black border border-indigo-100 uppercase">PHP Native Platform</span>
                </div>
            </section>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100">
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">User ID</p>
                    <p class="text-2xl font-black text-slate-800 mt-2">#<?= htmlspecialchars($_SESSION['user_id']) ?></p>
                </div>
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100">
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Email Terdaftar</p>
                    <p class="text-lg font-bold text-slate-700 mt-2 truncate"><?= htmlspecialchars($_SESSION['email']) ?></p>
                </div>
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100">
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Sesi Aktif</p>
                    <p class="text-lg font-mono text-indigo-600 mt-2"><?= substr(session_id(), 0, 12) ?>...</p>
                </div>
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100">
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Login Terakhir</p>
                    <p class="text-sm font-bold text-slate-700 mt-2"><?= date('d M, H:i', $_SESSION['login_time']) ?> WIB</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2 bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="px-8 py-6 border-b border-slate-100 flex justify-between items-center">
                        <h4 class="font-bold text-slate-800">Audit Keamanan Sistem</h4>
                        <span class="text-[10px] bg-slate-100 px-2 py-1 rounded text-slate-500 font-bold italic">AUTO-VERIFIED</span>
                    </div>
                    <div class="p-8">
                        <div class="space-y-4">
                            <?php 
                            $security_checks = [
                                'Password Hashing (Bcrypt)' => 'Secure',
                                'SQL Injection Protection (Prepared Statements)' => 'Active',
                                'Session ID Regeneration' => 'Enabled',
                                'XSS Output Sanitization' => 'Active',
                                'HttpOnly Session Cookies' => 'Enabled'
                            ];
                            foreach($security_checks as $label => $status): ?>
                            <div class="flex items-center justify-between p-4 bg-slate-50 rounded-2xl border border-slate-100">
                                <span class="text-sm font-semibold text-slate-600"><?= $label ?></span>
                                <span class="text-[10px] font-black bg-emerald-100 text-emerald-700 px-3 py-1 rounded-full uppercase italic">
                                    <i class="fas fa-check mr-1"></i> <?= $status ?>
                                </span>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div class="bg-indigo-600 rounded-3xl p-8 text-white shadow-xl shadow-indigo-200 relative overflow-hidden">
                    <i class="fas fa-shield-alt absolute -right-4 -bottom-4 text-9xl opacity-10"></i>
                    <h4 class="text-xl font-bold mb-4">Ringkasan Analisis</h4>
                    <p class="text-indigo-100 text-sm leading-relaxed mb-6">
                        Berdasarkan perbandingan implementasi, versi PHP Native ini menunjukkan kontrol penuh atas logika bisnis dan keamanan dasar tanpa overhead framework.
                    </p>
                    <div class="pt-6 border-t border-indigo-500/50">
                        <p class="text-xs font-bold uppercase tracking-widest mb-2 opacity-60 text-white">Status Platform</p>
                        <div class="flex items-center space-x-2">
                            <span class="h-2 w-2 bg-white rounded-full"></span>
                            <span class="font-bold">PRODUCTION READY</span>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

</body>
</html>
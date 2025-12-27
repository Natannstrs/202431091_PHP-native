<?php

require_once 'config/database.php';

require_once 'includes/session.php';

require_once 'includes/function.php';



requireGuest(); // Redirect jika sudah login



$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validasi CSRF token (optional tapi recommended)
    $username = sanitizeInput($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // Validasi input
    if (empty($username) || empty($password)) {
        $error = 'Username dan password harus diisi';
    } else {
        $conn = getDBConnection();  

        // Prepared statement untuk mencegah SQL injection
        $stmt = $conn->prepare("SELECT id, username, email, password, role FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            // Verifikasi password dengan password_verify
            if (password_verify($password, $user['password'])) {
                // Regenerasi session ID untuk keamanan
                regenerateSession();  
                // Set session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['login_time'] = time();

                setFlashMessage('success', 'Login berhasil!');
                header('Location: dashboard.php');
                exit();
            } else {
                $error = 'Username atau password salah';
            }
        } else {
            $error = 'Username atau password salah';
        }

        $stmt->close();
        $conn->close();
    }
}

$flash = getFlashMessage();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - PHP Native</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        /* Custom Background Mesh */
        body {
            background-color: #0f172a;
            background-image: 
                radial-gradient(at 0% 0%, rgba(79, 70, 229, 0.33) 0, transparent 50%), 
                radial-gradient(at 100% 0%, rgba(220, 38, 38, 0.2) 0, transparent 50%);
            font-family: 'Inter', sans-serif;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-6">

    <div class="w-full max-w-md">
        <div class="glass-card rounded-3xl p-10 shadow-2xl relative overflow-hidden">
            
            <div class="absolute -top-24 -left-24 w-48 h-48 bg-indigo-500/20 rounded-full blur-3xl"></div>
            
            <div class="relative">
                <div class="text-center mb-10">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-tr from-indigo-600 to-purple-500 rounded-2xl shadow-lg mb-4 rotate-3 transform transition hover:rotate-0">
                        <i class="fas fa-shield-halved text-white text-2xl"></i>
                    </div>
                    <h2 class="text-3xl font-extrabold text-white tracking-tight">Sistem Autentikasi</h2>
                    <p class="text-indigo-200/60 text-sm mt-2 font-medium tracking-wide uppercase">PHP Native Version</p>
                </div>

                <?php if ($flash): ?>
                    <div class="mb-6 p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-sm flex items-center">
                        <i class="fas fa-check-circle mr-3"></i>
                        <?= $flash['message'] ?>
                    </div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div class="mb-6 p-4 rounded-2xl bg-rose-500/10 border border-rose-500/20 text-rose-400 text-sm flex items-center">
                        <i class="fas fa-circle-exclamation mr-3"></i>
                        <?= $error ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="" class="space-y-6">
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-indigo-200/50 uppercase tracking-widest ml-1">Username</label>
                        <div class="relative group">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-indigo-300/40 group-focus-within:text-indigo-400 transition-colors">
                                <i class="fas fa-user text-sm"></i>
                            </span>
                            <input type="text" name="username" required autofocus 
                                value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>"
                                class="w-full pl-11 pr-4 py-4 bg-white/5 border border-white/10 rounded-2xl text-white placeholder-indigo-300/20 focus:outline-none focus:ring-2 focus:ring-indigo-500/50 focus:border-transparent transition-all"
                                placeholder="Masukkan username">
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-xs font-bold text-indigo-200/50 uppercase tracking-widest ml-1">Password</label>
                        <div class="relative group">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-indigo-300/40 group-focus-within:text-indigo-400 transition-colors">
                                <i class="fas fa-lock text-sm"></i>
                            </span>
                            <input type="password" name="password" required 
                                class="w-full pl-11 pr-4 py-4 bg-white/5 border border-white/10 rounded-2xl text-white placeholder-indigo-300/20 focus:outline-none focus:ring-2 focus:ring-indigo-500/50 focus:border-transparent transition-all"
                                placeholder="••••••••">
                        </div>
                    </div>

                    <button type="submit" 
                        class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-4 rounded-2xl shadow-xl shadow-indigo-600/20 transition-all duration-300 transform hover:-translate-y-1 active:scale-95 flex items-center justify-center space-x-2">
                        <span>MASUK SEKARANG</span>
                        <i class="fas fa-arrow-right-long text-xs opacity-50"></i>
                    </button>
                </form>

                <div class="mt-10 pt-8 border-t border-white/5 flex justify-between items-center text-[10px] text-white/20 font-bold uppercase tracking-widest">
                    <span>Secure Auth 2.0</span>
                    <div class="flex space-x-3">
                        <i class="fab fa-php text-lg"></i>
                        <i class="fas fa-database text-xs"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <p class="text-center mt-8 text-white/20 text-[10px] font-medium tracking-widest uppercase">
            &copy; 2025 Assignment System &bull; Semester 3 Project
        </p>
    </div>

        <?php if ($flash): ?>
            <div class="alert alert-<?= $flash['type'] ?>">
                <?= $flash['message'] ?>
            </div>

        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

</body>
</html>


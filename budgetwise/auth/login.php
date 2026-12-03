<?php
session_start();
// PERBAIKAN 1: Tambahkan '../' untuk naik ke folder utama dulu
require '../config/db.php';

// Redirect jika sudah login (naik ke dashboard di luar)
if (isset($_SESSION['user_id'])) {
    header("Location: ../dashboard.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Email dan Password wajib diisi!";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            
            // PERBAIKAN 2: Redirect ke dashboard (pakai ../)
            header("Location: ../dashboard.php");
            exit;
        } else {
            $error = "Email atau Password salah!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - BudgetWise</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-[#f0f9ff] flex items-center justify-center h-screen px-4">

    <div class="w-full max-w-md bg-white p-8 rounded-2xl shadow-xl border border-slate-100">
        <div class="flex flex-col items-center mb-8">
            <div class="text-[#0ea5e9] mb-2">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-12 h-12">
                    <path d="M2.25 2.25a.75.75 0 00-.75.75v5.5c0 .414.336.75.75.75h2.5a.75.75 0 00.75-.75v-5.5a.75.75 0 00-.75-.75h-2.5zM2.25 15a.75.75 0 00-.75.75v5.5c0 .414.336.75.75.75h2.5a.75.75 0 00.75-.75v-5.5a.75.75 0 00-.75-.75h-2.5zM11.25 2.25a.75.75 0 00-.75.75v5.5c0 .414.336.75.75.75h2.5a.75.75 0 00.75-.75v-5.5a.75.75 0 00-.75-.75h-2.5zM15 6.75a.75.75 0 01.75-.75h5.5a.75.75 0 01.75.75v5.5a.75.75 0 01-.75.75h-5.5a.75.75 0 01-.75-.75v-5.5z" />
                    <path fill-rule="evenodd" d="M1.5 9.75A2.25 2.25 0 013.75 7.5h16.5A2.25 2.25 0 0122.5 9.75v9A2.25 2.25 0 0120.25 21H3.75A2.25 2.25 0 011.5 18.75v-9zM3.75 9a.75.75 0 00-.75.75v.75c0 .414.336.75.75.75h16.5a.75.75 0 00.75-.75v-.75a.75.75 0 00-.75-.75H3.75z" clip-rule="evenodd" />
                    <path d="M5.25 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z" />
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-slate-900">Selamat Datang</h2>
            <p class="text-slate-500 text-sm">Masuk untuk melanjutkan aktivitas Anda.</p>
        </div>

        <?php if($error): ?>
            <div class="bg-red-50 text-red-600 p-3 rounded-lg text-sm mb-4 text-center border border-red-100 animate-pulse">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-5">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                <input type="email" name="email" required class="w-full rounded-lg border border-slate-300 px-4 py-2.5 focus:border-[#0ea5e9] focus:ring-2 focus:ring-[#0ea5e9]/20 outline-none transition" placeholder="nama@email.com">
            </div>

            <div>
                <div class="flex justify-between items-center mb-1">
                    <label class="block text-sm font-medium text-slate-700">Password</label>
                </div>
                <input type="password" name="password" required class="w-full rounded-lg border border-slate-300 px-4 py-2.5 focus:border-[#0ea5e9] focus:ring-2 focus:ring-[#0ea5e9]/20 outline-none transition" placeholder="••••••••">
            </div>

            <button type="submit" class="w-full bg-[#0ea5e9] hover:bg-[#0284c7] text-white font-bold py-3 rounded-lg transition shadow-lg shadow-sky-200">
                Masuk
            </button>
        </form>

        <p class="mt-8 text-center text-sm text-slate-600">
            Belum punya akun? 
            <a href="register.php" class="text-[#0ea5e9] font-semibold hover:underline">Daftar di sini</a>
        </p>
    </div>
</body>
</html>
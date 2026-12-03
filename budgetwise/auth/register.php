<?php
session_start();
// PERBAIKAN: Tambahkan '../'
require '../config/db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($name) || empty($email) || empty($password)) {
        $error = "Semua kolom wajib diisi!";
    } else {
        try {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            
            if ($stmt->rowCount() > 0) {
                $error = "Email sudah terdaftar, silakan login.";
            } else {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $sql = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$name, $email, $hashedPassword]);
                
                $success = "Pendaftaran berhasil! Silakan login.";
            }
        } catch (PDOException $e) {
            $error = "Terjadi kesalahan sistem.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - BudgetWise</title>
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
            <h2 class="text-2xl font-bold text-slate-900">Buat Akun Baru</h2>
            <p class="text-slate-500 text-sm">Mulai kelola keuangan Anda dengan cerdas.</p>
        </div>

        <?php if($error): ?>
            <div class="bg-red-50 text-red-600 p-3 rounded-lg text-sm mb-4 text-center border border-red-100">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <?php if($success): ?>
            <div class="bg-green-50 text-green-600 p-3 rounded-lg text-sm mb-4 text-center border border-green-100">
                <?php echo $success; ?> <a href="login.php" class="font-bold underline">Masuk sekarang</a>.
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap</label>
                <input type="text" name="name" required class="w-full rounded-lg border border-slate-300 px-4 py-2.5 focus:border-[#0ea5e9] focus:ring-2 focus:ring-[#0ea5e9]/20 outline-none transition" placeholder="Contoh: John Doe">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                <input type="email" name="email" required class="w-full rounded-lg border border-slate-300 px-4 py-2.5 focus:border-[#0ea5e9] focus:ring-2 focus:ring-[#0ea5e9]/20 outline-none transition" placeholder="nama@email.com">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                <input type="password" name="password" required class="w-full rounded-lg border border-slate-300 px-4 py-2.5 focus:border-[#0ea5e9] focus:ring-2 focus:ring-[#0ea5e9]/20 outline-none transition" placeholder="••••••••">
            </div>

            <button type="submit" class="w-full bg-[#0ea5e9] hover:bg-[#0284c7] text-white font-bold py-3 rounded-lg transition shadow-lg shadow-sky-200">
                Daftar Sekarang
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-slate-600">
            Sudah punya akun? 
            <a href="login.php" class="text-[#0ea5e9] font-semibold hover:underline">Masuk di sini</a>
        </p>
    </div>
</body>
</html>
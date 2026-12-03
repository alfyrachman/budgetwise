<?php
session_start();
require '../config/db.php';

// Jika admin sudah login
if (isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if ($email == '' || $password == '') {
        $error = "Email dan Password wajib diisi!";
    } 
    else {
        $stmt = $pdo->prepare("SELECT * FROM admins WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$admin) {
            $error = "Admin tidak ditemukan!";
        } 
        elseif ($admin['status'] != 'active') {
            $error = "Akun admin dinonaktifkan!";
        } 
        elseif (!password_verify($password, $admin['password'])) {
            $error = "Password salah!";
        } 
        else {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['name'];

            header("Location: index.php");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login - BudgetWise</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>body { font-family: 'Inter', sans-serif; }</style>
</head>

<body class="bg-[#f0f9ff] flex items-center justify-center h-screen px-4">

<div class="w-full max-w-md bg-white p-8 rounded-2xl shadow-xl border border-slate-100">

    <div class="flex flex-col items-center mb-8">
        <div class="text-[#0ea5e9] mb-2">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-12 h-12">
                <path d="M2.25 2.25a.75.75 0 00-.75.75v5.5c0 .414.336.75.75.75h2.5a.75.75 0 00.75-.75v-5.5a.75.75 0 00-.75-.75h-2.5zM2.25 15a.75.75 0 00-.75.75v5.5c0 .414.336.75.75.75h2.5a.75.75 0 00.75-.75v-5.5a.75.75 0 00-.75-.75h-2.5zM11.25 2.25a.75.75 0 00-.75.75v5.5c0 .414.336.75.75.75h2.5a.75.75 0 00.75-.75v-5.5a.75.75 0 00-.75-.75h-2.5zM15 6.75a.75.75 0 01.75-.75h5.5a.75.75 0 01.75.75v5.5a.75.75 0 01-.75.75h-5.5a.75.75 0 01-.75-.75v-5.5z"/>
            </svg>
        </div>
        <h2 class="text-2xl font-bold text-slate-900">Admin Panel</h2>
        <p class="text-slate-500 text-sm">Masuk sebagai administrator.</p>
    </div>

    <?php if($error): ?>
        <div class="bg-red-50 text-red-600 p-3 rounded-lg text-sm mb-4 text-center border border-red-100">
            <?= $error; ?>
        </div>
    <?php endif; ?>

    <form method="POST" class="space-y-5">
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
            <input type="email" name="email" required 
                class="w-full rounded-lg border border-slate-300 px-4 py-2.5 focus:border-[#0ea5e9] focus:ring-2 focus:ring-[#0ea5e9]/20 outline-none transition"
                placeholder="admin@email.com">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Password</label>
            <input type="password" name="password" required 
                class="w-full rounded-lg border border-slate-300 px-4 py-2.5 focus:border-[#0ea5e9] focus:ring-2 focus:ring-[#0ea5e9]/20 outline-none transition"
                placeholder="••••••••">
        </div>

        <button type="submit"
            class="w-full bg-[#0ea5e9] hover:bg-[#0284c7] text-white font-bold py-3 rounded-lg transition shadow-lg shadow-sky-200">
            Masuk Admin
        </button>

    </form>

</div>
</body>
</html>

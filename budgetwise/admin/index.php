<?php
require '../config/db.php';
require 'includes/auth.php';
require 'includes/header.php';
require 'includes/sidebar.php';
require 'includes/topbar.php';

// Hitung Statistik
$totalUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();

$totalIncome = $pdo->query("SELECT SUM(amount) FROM transactions WHERE type='pemasukan'")
                 ->fetchColumn() ?: 0;

$totalExpense = $pdo->query("SELECT SUM(amount) FROM transactions WHERE type='pengeluaran'")
                 ->fetchColumn() ?: 0;

$totalTransactions = $pdo->query("SELECT COUNT(*) FROM transactions")->fetchColumn();
?>

<main class="md:ml-64 w-full min-h-screen bg-sky-100 dark:bg-slate-900 p-6 md:p-10">

<h1 class="text-3xl font-bold text-slate-900 dark:text-white mb-8">
    Dashboard Admin 👑
</h1>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

    <div class="p-6 bg-white dark:bg-slate-800 rounded-xl shadow border dark:border-slate-700">
        <p class="text-slate-500 dark:text-slate-400 text-sm">Total User</p>
        <h2 class="text-4xl font-bold text-sky-500 mt-2"><?= $totalUsers ?></h2>
    </div>

    <div class="p-6 bg-white dark:bg-slate-800 rounded-xl shadow border dark:border-slate-700">
        <p class="text-slate-500 dark:text-slate-400 text-sm">Total Transaksi</p>
        <h2 class="text-4xl font-bold text-indigo-500 mt-2"><?= $totalTransactions ?></h2>
    </div>

    <div class="p-6 bg-white dark:bg-slate-800 rounded-xl shadow border dark:border-slate-700">
        <p class="text-slate-500 dark:text-slate-400 text-sm">Total Pemasukan</p>
        <h2 class="text-3xl font-bold text-green-500 mt-2">
            <?= formatRupiah($totalIncome) ?>
        </h2>
    </div>

    <div class="p-6 bg-white dark:bg-slate-800 rounded-xl shadow border dark:border-slate-700">
        <p class="text-slate-500 dark:text-slate-400 text-sm">Total Pengeluaran</p>
        <h2 class="text-3xl font-bold text-red-500 mt-2">
            <?= formatRupiah($totalExpense) ?>
        </h2>
    </div>

</div>

</main>
</body>
</html>

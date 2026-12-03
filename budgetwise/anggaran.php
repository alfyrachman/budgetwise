<?php
session_start();
require 'config/db.php';

// Cek login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$currentMonth = date('m');
$currentYear = date('Y');

// ===============================
// PROSES TAMBAH / UPDATE ANGGARAN
// ===============================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_budget'])) {

    $category = $_POST['category'];
    $amount = str_replace('.', '', $_POST['amount']);

    // ==== VALIDASI NOMINAL WAJIB >= 1 ====
    if ($amount < 1) {
        die("Nominal anggaran minimal 1!");
    }

    // ==== VALIDASI KATEGORI YANG SAH ====
    $allowedCategories = [
        "Makan & Minum",
        "Transportasi",
        "Belanja",
        "Hiburan",
        "Tagihan",
        "Investasi",
        "Gaji",
        "Lainnya"
    ];

    if (!in_array($category, $allowedCategories)) {
        die("Kategori anggaran tidak valid!");
    }

    // Cek apakah sudah ada anggaran bulan ini
    $check = $pdo->prepare("
        SELECT id 
        FROM budgets 
        WHERE user_id = ? AND category = ? AND month = ? AND year = ?
    ");
    $check->execute([$user_id, $category, $currentMonth, $currentYear]);

    if ($check->rowCount() > 0) {
        $sql = "UPDATE budgets 
                SET amount = ? 
                WHERE user_id = ? AND category = ? AND month = ? AND year = ?";
    } else {
        $sql = "INSERT INTO budgets (amount, user_id, category, month, year) 
                VALUES (?, ?, ?, ?, ?)";
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$amount, $user_id, $category, $currentMonth, $currentYear]);

    header("Location: anggaran.php");
    exit;
}

// ===============================
// AMBIL DATA ANGGARAN BULAN INI
// ===============================
$stmt = $pdo->prepare("
    SELECT * 
    FROM budgets 
    WHERE user_id = ? AND month = ? AND year = ?
    ORDER BY amount DESC
");
$stmt->execute([$user_id, $currentMonth, $currentYear]);
$budgets = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Layout includes
require 'includes/header.php';
require 'includes/sidebar.php';
?>

<!-- MAIN CONTENT WRAPPER -->
<main class="md:ml-64 ml-0 w-full min-h-screen bg-sky-100 dark:bg-slate-900 transition-all">

    <?php require 'includes/topbar.php'; ?>

    <div class="px-5 md:px-8 pb-10 mt-20">

        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
            <div>
                <h2 class="text-3xl font-bold text-slate-900 dark:text-white tracking-tight">
                    Anggaran Bulanan
                </h2>
                <p class="text-slate-500 dark:text-slate-400 mt-1">
                    Kelola batas pengeluaran Anda agar keuangan tetap sehat.
                </p>
            </div>

            <button onclick="document.getElementById('modalBudget').classList.remove('hidden')"
                class="bg-[#0ea5e9] hover:bg-[#0284c7] text-white px-5 py-2.5 rounded-lg font-semibold shadow-md transition flex items-center gap-2 text-sm">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                    stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Atur Anggaran
            </button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php if (count($budgets) > 0): ?>
                <?php foreach ($budgets as $b):

                    // Hitung total pengeluaran kategori ini bulan & tahun ini
                    $stmtTrans = $pdo->prepare("
                        SELECT SUM(amount) 
                        FROM transactions
                        WHERE user_id = ? 
                        AND category = ?
                        AND type = 'pengeluaran'
                        AND MONTH(date) = ?
                        AND YEAR(date) = ?
                    ");
                    $stmtTrans->execute([$user_id, $b['category'], $currentMonth, $currentYear]);
                    $spent = $stmtTrans->fetchColumn() ?: 0;

                    $percentage = $b['amount'] > 0 ? ($spent / $b['amount']) * 100 : 0;
                    $remaining = $b['amount'] - $spent;

                    if ($percentage >= 100) {
                        $colorClass = 'bg-red-500';
                        $textClass = 'text-red-600 dark:text-red-400';
                        $statusText = 'Over Budget';
                    } elseif ($percentage >= 75) {
                        $colorClass = 'bg-yellow-400';
                        $textClass = 'text-yellow-600 dark:text-yellow-400';
                        $statusText = 'Hampir Habis';
                    } else {
                        $colorClass = 'bg-green-500';
                        $textClass = 'text-slate-500 dark:text-slate-400';
                        $statusText = 'Aman';
                    }
                ?>
                <div class="bg-white dark:bg-slate-800 p-6 rounded-xl border border-slate-100 dark:border-slate-700 shadow-lg flex flex-col justify-between h-full transition hover:border-sky-200 dark:hover:border-slate-600">

                    <div class="flex justify-between items-start mb-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-slate-50 dark:bg-slate-700 border border-slate-100 dark:border-slate-600 flex items-center justify-center font-bold text-slate-500 dark:text-slate-300">
                                <?= substr($b['category'], 0, 1) ?>
                            </div>
                            <div>
                                <h3 class="font-bold text-slate-900 dark:text-white"><?= $b['category'] ?></h3>
                                <span class="text-xs font-medium px-2 py-0.5 rounded-full bg-slate-100 dark:bg-slate-700 text-slate-500 dark:text-slate-300">
                                    <?= $statusText ?>
                                </span>
                            </div>
                        </div>

                        <span class="text-lg font-bold <?= $percentage >= 100 ? 'text-red-500' : 'text-slate-700 dark:text-slate-200' ?>">
                            <?= number_format($percentage, 0) ?>%
                        </span>
                    </div>

                    <div class="mb-4 text-sm">
                        <div class="flex justify-between mb-1">
                            <span class="text-slate-500 dark:text-slate-400">Terpakai</span>
                            <span class="font-semibold text-slate-900 dark:text-white"><?= formatRupiah($spent) ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500 dark:text-slate-400">Dari Total</span>
                            <span class="font-semibold text-slate-900 dark:text-white"><?= formatRupiah($b['amount']) ?></span>
                        </div>
                    </div>

                    <div class="w-full bg-slate-200 dark:bg-slate-700 rounded-full h-2.5 overflow-hidden mb-2">
                        <div class="<?= $colorClass ?> h-2.5 rounded-full" style="width: <?= min($percentage, 100) ?>%">
                        </div>
                    </div>

                    <p class="text-xs <?= $textClass ?> text-right font-medium">
                        <?= $remaining < 0 ? "Berlebih " . formatRupiah(abs($remaining)) : "Sisa " . formatRupiah($remaining) ?>
                    </p>
                </div>
                <?php endforeach; ?>
            <?php else: ?>

                <div class="col-span-1 sm:col-span-2 lg:col-span-3 flex flex-col items-center justify-center py-16 bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 border-dashed">
                    <div class="w-16 h-16 rounded-full bg-slate-100 dark:bg-slate-700 flex items-center justify-center mb-4">
                        <svg class="w-8 h-8 text-slate-400 dark:text-slate-500" fill="none"
                            stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="font-semibold text-slate-900 dark:text-white">Belum ada anggaran</h3>
                    <p class="text-slate-500 dark:text-slate-400 text-sm mb-3">Buat anggaran baru agar keuangan lebih teratur.</p>
                    <button onclick="document.getElementById('modalBudget').classList.remove('hidden')"
                        class="text-[#0ea5e9] hover:underline text-sm font-medium">+ Tambah Anggaran</button>
                </div>

            <?php endif; ?>
        </div>
    </div>

    <?php require 'includes/modal.php'; ?>
</main>
</body>
</html>

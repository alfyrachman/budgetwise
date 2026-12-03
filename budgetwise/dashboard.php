<?php
session_start();
require 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

/* ============================
   FILTER BULAN & TAHUN
============================ */
$selectedMonth = $_GET['month'] ?? date('m');
$selectedYear  = $_GET['year'] ?? date('Y');

/* ============================
   RINGKASAN PER BULAN
============================ */
$stmtIn = $pdo->prepare("
    SELECT SUM(amount) FROM transactions 
    WHERE user_id = ? 
    AND type = 'pemasukan' 
    AND MONTH(date) = ?
    AND YEAR(date) = ?
");
$stmtIn->execute([$user_id, $selectedMonth, $selectedYear]);
$totalIncome = $stmtIn->fetchColumn() ?: 0;

$stmtOut = $pdo->prepare("
    SELECT SUM(amount) FROM transactions 
    WHERE user_id = ? 
    AND type = 'pengeluaran'
    AND MONTH(date) = ?
    AND YEAR(date) = ?
");
$stmtOut->execute([$user_id, $selectedMonth, $selectedYear]);
$totalExpense = $stmtOut->fetchColumn() ?: 0;

$saldo = $totalIncome - $totalExpense;

/* ============================
   DATA CHART PER BULAN
============================ */
$stmtChart = $pdo->prepare("
    SELECT category, SUM(amount) as total 
    FROM transactions 
    WHERE user_id = ? 
    AND type = 'pengeluaran' 
    AND MONTH(date) = ?
    AND YEAR(date) = ?
    GROUP BY category 
    ORDER BY total DESC
");
$stmtChart->execute([$user_id, $selectedMonth, $selectedYear]);
$categories = $stmtChart->fetchAll(PDO::FETCH_ASSOC);

$labels = [];
$data = [];
foreach ($categories as $cat) {
    $labels[] = $cat['category'];
    $data[] = $cat['total'];
}

/* ============================
   REKAP 6 BULAN TERAKHIR
============================ */
$stmt6Month = $pdo->prepare("
    SELECT DATE_FORMAT(date, '%M %Y') as month_name,
           SUM(CASE WHEN type='pemasukan' THEN amount ELSE 0 END) AS pemasukan,
           SUM(CASE WHEN type='pengeluaran' THEN amount ELSE 0 END) AS pengeluaran
    FROM transactions
    WHERE user_id = ?
    GROUP BY YEAR(date), MONTH(date)
    ORDER BY date DESC
    LIMIT 6
");
$stmt6Month->execute([$user_id]);
$rekapBulan = $stmt6Month->fetchAll(PDO::FETCH_ASSOC);

/* ============================
   REKAP TAHUNAN
============================ */
$stmtYear = $pdo->prepare("
    SELECT YEAR(date) AS tahun,
           SUM(CASE WHEN type='pemasukan' THEN amount ELSE 0 END) AS pemasukan,
           SUM(CASE WHEN type='pengeluaran' THEN amount ELSE 0 END) AS pengeluaran
    FROM transactions
    WHERE user_id = ?
    GROUP BY YEAR(date)
    ORDER BY tahun DESC
");
$stmtYear->execute([$user_id]);
$rekapTahun = $stmtYear->fetchAll(PDO::FETCH_ASSOC);

require 'includes/header.php';
require 'includes/sidebar.php';
?>

<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<main class="w-full h-full bg-sky-100 dark:bg-slate-900 overflow-y-auto font-inter ml-0 md:ml-64 transition-all">

<?php require 'includes/topbar.php'; ?>

<div class="px-4 md:px-8 pb-8">

<h2 class="text-3xl font-bold text-slate-900 dark:text-white mb-4">Dashboard</h2>

<!-- FILTER -->
<form method="GET" class="flex gap-3 mb-6">

    <select name="month" class="px-4 py-2 rounded-lg border">
        <?php for($m=1;$m<=12;$m++): 
            $mValue = str_pad($m,2,'0',STR_PAD_LEFT); ?>
            <option value="<?= $mValue; ?>" <?= $selectedMonth == $mValue ? 'selected':''; ?>>
                <?= date("F", mktime(0,0,0,$m,1)); ?>
            </option>
        <?php endfor; ?>
    </select>

    <select name="year" class="px-4 py-2 rounded-lg border">
        <?php for($y=date('Y');$y>=2020;$y--): ?>
            <option value="<?= $y; ?>" <?= $selectedYear==$y?'selected':''; ?>>
                <?= $y; ?>
            </option>
        <?php endfor; ?>
    </select>

    <button class="px-4 py-2 bg-sky-600 text-white rounded-lg">Terapkan</button>
</form>

<!-- CARD RINGKASAN -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

    <div class="bg-white dark:bg-slate-800 p-6 rounded-xl border shadow">
        <p class="text-sm text-slate-500">Total Pemasukan</p>
        <h3 class="text-2xl font-bold text-green-500"><?= formatRupiah($totalIncome); ?></h3>
        <p class="text-xs text-slate-400">Periode dipilih</p>
    </div>

    <div class="bg-white dark:bg-slate-800 p-6 rounded-xl border shadow">
        <p class="text-sm text-slate-500">Total Pengeluaran</p>
        <h3 class="text-2xl font-bold text-red-500"><?= formatRupiah($totalExpense); ?></h3>
        <p class="text-xs text-slate-400">Periode dipilih</p>
    </div>

    <div class="bg-white dark:bg-slate-800 p-6 rounded-xl border shadow">
        <p class="text-sm text-slate-500">Saldo</p>
        <h3 class="text-2xl font-bold text-sky-500"><?= formatRupiah($saldo); ?></h3>
        <p class="text-xs text-slate-400">Periode dipilih</p>
    </div>
</div>

<!-- CHART -->
<div class="bg-white dark:bg-slate-800 p-6 rounded-xl border shadow mb-8">
    <h3 class="text-lg font-bold text-slate-900 dark:text-white">Analisis Pengeluaran</h3>
    <p class="text-sm text-slate-500">Statistik periode dipilih</p>

    <div class="mt-4 flex justify-center">
        <?php if ($totalExpense > 0): ?>
            <canvas id="dashboardChart" style="max-height:350px"></canvas>
        <?php else: ?>
            <p class="text-slate-400 mt-6">Belum ada pengeluaran.</p>
        <?php endif; ?>
    </div>
</div>

<!-- REKAP 6 BULAN -->
<div class="bg-white dark:bg-slate-800 p-6 rounded-xl border shadow mb-8">
    <h3 class="text-lg font-bold mb-3 text-slate-900 dark:text-white">Rekap 6 Bulan Terakhir</h3>

    <?php if ($rekapBulan): ?>
        <table class="w-full text-sm">
            <tr class="text-slate-500">
                <th>Bulan</th>
                <th>Pemasukan</th>
                <th>Pengeluaran</th>
            </tr>
            <?php foreach($rekapBulan as $r): ?>
            <tr>
                <td><?= $r['month_name']; ?></td>
                <td class="text-green-500"><?= formatRupiah($r['pemasukan']); ?></td>
                <td class="text-red-500"><?= formatRupiah($r['pengeluaran']); ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p class="text-slate-400">Belum ada data.</p>
    <?php endif; ?>
</div>

<!-- REKAP TAHUN -->
<div class="bg-white dark:bg-slate-800 p-6 rounded-xl border shadow">
    <h3 class="text-lg font-bold mb-3 text-slate-900 dark:text-white">Rekap Tahunan</h3>

    <?php if ($rekapTahun): ?>
        <table class="w-full text-sm">
            <tr class="text-slate-500">
                <th>Tahun</th>
                <th>Pemasukan</th>
                <th>Pengeluaran</th>
            </tr>
            <?php foreach($rekapTahun as $y): ?>
            <tr>
                <td><?= $y['tahun']; ?></td>
                <td class="text-green-500"><?= formatRupiah($y['pemasukan']); ?></td>
                <td class="text-red-500"><?= formatRupiah($y['pengeluaran']); ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p class="text-slate-400">Belum ada data.</p>
    <?php endif; ?>
</div>

</div>
</main>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const labels = <?= json_encode($labels) ?>;
const values = <?= json_encode($data) ?>;

if(values.length > 0){
    new Chart(document.getElementById('dashboardChart'), {
        type: 'doughnut',
        data: {
            labels,
            datasets: [{
                data: values,
                backgroundColor: [
                    '#0ea5e9','#22c55e','#eab308','#f97316',
                    '#ef4444','#8b5cf6','#64748b'
                ]
            }]
        },
        options: {cutout:'65%'}
    });
}
</script>

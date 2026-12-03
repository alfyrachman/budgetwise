<?php
session_start();
require 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit;
}
$user_id = $_SESSION['user_id'];

/* ---------------- FILTER LOGIC (TIDAK DIUBAH) ---------------- */

$isFiltered = isset($_GET['period']) || (isset($_GET['day']) && $_GET['day'] != 'all');
$periodInput = $_GET['period'] ?? '';
$dayInput = $_GET['day'] ?? 'all';

$calcPeriod = empty($periodInput) ? date('Y-m') : $periodInput;

$parts = explode('-', $calcPeriod);
if (count($parts) !== 2) {
    $calcPeriod = date('Y-m');
    $parts = explode('-', $calcPeriod);
}
list($year, $month) = $parts;

$indoMonths = [
    '01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April','05'=>'Mei','06'=>'Juni',
    '07'=>'Juli','08'=>'Agustus','09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'
];
$displayMonthName = $indoMonths[$month] ?? '';

$sqlBase = "WHERE user_id = ? AND MONTH(date) = ? AND YEAR(date) = ?";
$params = [$user_id, $month, $year];

if ($dayInput != 'all') {
    $sqlBase .= " AND DAY(date) = ?";
    $params[] = $dayInput;
}

// summary
$sqlSummary = "SELECT 
    SUM(CASE WHEN type='pemasukan' THEN amount ELSE 0 END) total_income,
    SUM(CASE WHEN type='pengeluaran' THEN amount ELSE 0 END) total_expense
    FROM transactions $sqlBase";
$stmtSum = $pdo->prepare($sqlSummary);
$stmtSum->execute($params);
$summary = $stmtSum->fetch();

$income = $summary['total_income'] ?? 0;
$expense = $summary['total_expense'] ?? 0;
$balance = $income - $expense;

// chart data
$sqlChart = "SELECT category, SUM(amount) total 
             FROM transactions 
             $sqlBase AND type='pengeluaran'
             GROUP BY category ORDER BY total DESC";
$stmtChart = $pdo->prepare($sqlChart);
$stmtChart->execute($params);
$categories = $stmtChart->fetchAll(PDO::FETCH_ASSOC);

$labels = [];
$data = [];
foreach ($categories as $c) {
    $labels[] = $c['category'];
    $data[] = $c['total'];
}

require 'includes/header.php';
require 'includes/sidebar.php';
?>

<main class="md:ml-64 w-full min-h-screen bg-sky-100 dark:bg-slate-900 overflow-y-auto font-inter">

    <?php require 'includes/topbar.php'; ?>

    <div class="px-6 md:px-10 pb-10">

        <!-- TITLE + FILTER -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">

            <div>
                <h2 class="text-3xl font-bold text-slate-900 dark:text-white">Laporan Keuangan</h2>

                <?php if ($isFiltered): ?>
                    <p class="text-slate-600 dark:text-slate-400 mt-1">
                        Periode:
                        <span class="font-semibold">
                            <?= ($dayInput!='all' ? 'Tgl '.$dayInput.' ' : '') . $displayMonthName . ' ' . $year ?>
                        </span>
                    </p>
                <?php else: ?>
                    <p class="text-slate-600 dark:text-slate-400 mt-1">
                        Ringkasan aktivitas keuangan Anda.
                    </p>
                <?php endif; ?>
            </div>

            <!-- FILTER FORM -->
            <form method="GET" class="flex flex-wrap gap-3">

                <!-- MONTH INPUT -->
                <input type="month" 
                    name="period" 
                    value="<?= $periodInput; ?>" 
                    onchange="this.form.submit()"
                    class="bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-700 px-4 py-2.5 rounded-lg text-sm text-slate-700 dark:text-white shadow-sm">

                <!-- DAY SELECT -->
                <div class="relative">
                    <select name="day"
                        onchange="this.form.submit()"
                        class="bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-700 px-4 py-2.5 rounded-lg text-sm text-slate-700 dark:text-white shadow-sm pr-10">

                        <option value="all">Tanggal</option>
                        <?php for ($d = 1; $d <= 31; $d++): ?>
                            <option value="<?= $d; ?>" <?= $dayInput==$d ? 'selected' : ''; ?>>
                                <?= $d; ?>
                            </option>
                        <?php endfor; ?>

                    </select>
                    <div class="absolute inset-y-0 right-3 flex items-center text-slate-500">
                        ▼
                    </div>
                </div>
            </form>

        </div>

        <!-- SUMMARY CARDS -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
            <div class="bg-white dark:bg-slate-800 rounded-xl p-6 shadow border border-slate-200 dark:border-slate-700">
                <p class="text-sm text-slate-500 dark:text-slate-400 mb-1">Pemasukan</p>
                <h3 class="text-2xl font-bold text-green-600 dark:text-green-400"><?= formatRupiah($income); ?></h3>
            </div>

            <div class="bg-white dark:bg-slate-800 rounded-xl p-6 shadow border border-slate-200 dark:border-slate-700">
                <p class="text-sm text-slate-500 dark:text-slate-400 mb-1">Pengeluaran</p>
                <h3 class="text-2xl font-bold text-red-600 dark:text-red-400"><?= formatRupiah($expense); ?></h3>
            </div>

            <div class="bg-white dark:bg-slate-800 rounded-xl p-6 shadow border border-slate-200 dark:border-slate-700">
                <p class="text-sm text-slate-500 dark:text-slate-400 mb-1">Sisa Uang</p>
                <h3 class="text-2xl font-bold text-sky-500"><?= formatRupiah($balance); ?></h3>
            </div>
        </div>

        <!-- GRID WRAPPER -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- CHART -->
            <div class="bg-white dark:bg-slate-800 rounded-xl p-6 shadow border border-slate-200 dark:border-slate-700 min-h-[360px] flex flex-col items-center">
                <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-4 self-start">Persentase Pengeluaran</h3>

                <?php if ($expense > 0): ?>
                    <div class="relative w-60 h-60 md:w-72 md:h-72">
                        <canvas id="expenseChart"></canvas>
                        <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                            <span class="text-xs text-slate-400">Total</span>
                            <span class="text-sm font-bold text-slate-700 dark:text-white">
                                <?= formatRupiah($expense); ?>
                            </span>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="flex flex-col items-center justify-center h-60 text-slate-400">
                        <p class="text-sm">Belum ada data pengeluaran.</p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- CATEGORY LIST -->
            <div class="bg-white dark:bg-slate-800 rounded-xl p-6 shadow border border-slate-200 dark:border-slate-700 lg:col-span-2">
                <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-6">Rincian Kategori</h3>

                <?php if (count($categories) > 0): ?>
                    <div class="space-y-5">

                        <?php foreach ($categories as $cat): 
                            $percentage = ($cat['total'] / $expense) * 100;
                        ?>
                        <div>
                            <div class="flex justify-between items-center mb-1">
                                <span class="text-sm font-semibold text-slate-800 dark:text-white">
                                    <?= $cat['category']; ?>
                                </span>
                                <span class="text-sm font-bold text-slate-900 dark:text-white">
                                    <?= formatRupiah($cat['total']); ?>
                                </span>
                            </div>

                            <div class="w-full bg-slate-200 dark:bg-slate-700 h-2 rounded-full overflow-hidden">
                                <div class="h-2 bg-sky-500 rounded-full" style="width: <?= $percentage ?>%"></div>
                            </div>

                            <p class="text-xs text-right text-slate-500 dark:text-slate-400 mt-1">
                                <?= number_format($percentage, 1); ?>%
                            </p>
                        </div>
                        <?php endforeach; ?>

                    </div>
                <?php else: ?>
                    <p class="text-center py-8 text-slate-400">Tidak ada data untuk ditampilkan.</p>
                <?php endif; ?>
            </div>

        </div>

    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const labels = <?= json_encode($labels); ?>;
const values = <?= json_encode($data); ?>;

if (values.length > 0) {
    new Chart(document.getElementById('expenseChart'), {
        type: 'doughnut',
        data: {
            labels,
            datasets: [{
                data: values,
                backgroundColor: [
                    '#0ea5e9','#22c55e','#eab308','#f97316','#ef4444',
                    '#8b5cf6','#ec4899','#64748b'
                ],
                borderWidth: 0,
            }]
        },
        options: {
            cutout: '70%',
            plugins: { legend: { display:false } }
        }
    });
}
</script>

<?php require 'includes/modal.php'; ?>
</body>
</html>

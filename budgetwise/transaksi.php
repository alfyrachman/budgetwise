<?php
session_start();
require 'config/db.php';

// Cek login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$user_id = $_SESSION['user_id'];

// ===============================
// LOGIKA TAMBAH TRANSAKSI
// ===============================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_transaction'])) {

    $amount = str_replace('.', '', $_POST['amount']);
    $type = $_POST['type'];
    $category = $_POST['category'];
    $date = $_POST['date'];
    $description = $_POST['description'];

    // === HITUNG SALDO SEKARANG ===
    $stmtBalance = $pdo->prepare("
    SELECT 
        COALESCE(SUM(CASE WHEN type='pemasukan' THEN amount END), 0) -
        COALESCE(SUM(CASE WHEN type='pengeluaran' THEN amount END), 0)
    AS balance
    FROM transactions
    WHERE user_id = ?
");
$stmtBalance->execute([$user_id]);
$balance = $stmtBalance->fetchColumn();


    // === JIKA PENGELUARAN LEBIH BESAR DARI SALDO, TOLAK ===
    if ($type == 'pengeluaran' && $amount > $balance) {
        echo "<script>
            alert('Pengeluaran tidak boleh lebih besar dari saldo! \\nSaldo kamu sekarang: ".number_format($balance,0,',','.')."');
            window.location.href = 'transaksi.php';
        </script>";
        exit;
    }

    // === LANJUT SIMPAN ===
    $sql = "INSERT INTO transactions (user_id, type, amount, category, date, description) 
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$user_id, $type, $amount, $category, $date, $description]);

    header("Location: transaksi.php");
    exit;
}


// ===============================
// FILTER & LOAD DATA
// ===============================
$search = $_GET['search'] ?? '';
$filter_type = $_GET['filter_type'] ?? '';

$sql = "SELECT * FROM transactions WHERE user_id = ?";
$params = [$user_id];

if ($search) {
    $sql .= " AND (description LIKE ? OR category LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($filter_type && $filter_type != 'all') {
    $sql .= " AND type = ?";
    $params[] = $filter_type;
}

$sql .= " ORDER BY date DESC, id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$transactions = $stmt->fetchAll();

require 'includes/header.php';
require 'includes/sidebar.php';
?>

<style>
@media (max-width: 768px) {
    main {
        margin-left: 0 !important;
        width: 100% !important;
    }
}
</style>

<main class="lg:ml-64 w-full h-full bg-sky-100 dark:bg-slate-900 overflow-y-auto font-inter transition-all duration-300">

    <?php require 'includes/topbar.php'; ?>

    <div class="px-4 md:px-8 pb-8">
        
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-3xl font-bold text-slate-900 dark:text-white tracking-tight">
                Transaksi
            </h2>

            <button
                onclick="document.getElementById('modalTransaction').classList.remove('hidden');"
                class="bg-[#0ea5e9] hover:bg-[#0284c7] text-white px-5 py-2.5 rounded-lg shadow font-semibold flex items-center gap-2 text-sm transition">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                    stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Transaksi
            </button>
        </div>

        <div class="bg-white dark:bg-slate-800 rounded-xl shadow border border-slate-200 dark:border-slate-700 overflow-hidden">

            <div class="p-6 border-b border-slate-200 dark:border-slate-700 flex flex-col md:flex-row justify-between gap-4">
                <form method="GET" class="flex flex-col md:flex-row gap-3 w-full">
                    
                    <div class="relative flex-1">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    d="M21 21l-5.2-5.2m-4.3 1.7a7.5 7.5 0 110-15 7.5 7.5 0 010 15z" />
                            </svg>
                        </span>

                        <input type="text" name="search"
                            value="<?= htmlspecialchars($search); ?>"
                            placeholder="Cari transaksi..."
                            class="pl-10 pr-4 py-2 w-full bg-slate-50 dark:bg-slate-700 border border-slate-300 dark:border-slate-600 rounded-lg text-sm dark:text-white focus:ring-2 focus:ring-sky-500">
                    </div>

                    <select name="filter_type" onchange="this.form.submit()"
                        class="px-4 py-2 bg-slate-50 dark:bg-slate-700 border border-slate-300 dark:border-slate-600 rounded-lg text-sm cursor-pointer dark:text-slate-300 focus:ring-2 focus:ring-sky-500">
                        <option value="all">Semua Tipe</option>
                        <option value="pemasukan" <?= $filter_type=='pemasukan'?'selected':''; ?>>Pemasukan</option>
                        <option value="pengeluaran" <?= $filter_type=='pengeluaran'?'selected':''; ?>>Pengeluaran</option>
                    </select>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-slate-50 dark:bg-slate-700 text-slate-500 dark:text-slate-400 text-sm border-b border-slate-200 dark:border-slate-700">
                            <th class="px-6 py-4 font-semibold">Deskripsi</th>
                            <th class="px-6 py-4 font-semibold">Kategori</th>
                            <th class="px-6 py-4 font-semibold">Tanggal</th>
                            <th class="px-6 py-4 font-semibold text-right">Jumlah</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                    <?php if ($transactions): ?>
                        <?php foreach ($transactions as $t): ?>
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-700 transition">
                            <td class="px-6 py-4 text-slate-900 dark:text-white">
                                <?= htmlspecialchars($t['description']); ?>
                            </td>

                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-xs bg-slate-100 dark:bg-slate-700 dark:text-slate-300 border border-slate-300 dark:border-slate-600">
                                    <?= htmlspecialchars($t['category']); ?>
                                </span>
                            </td>

                            <td class="px-6 py-4 text-slate-500 dark:text-slate-400 text-sm">
                                <?= date('d F Y', strtotime($t['date'])); ?>
                            </td>

                            <td class="px-6 py-4 text-right font-bold 
                                <?= $t['type']=='pemasukan'?'text-green-600 dark:text-green-400':'text-red-600 dark:text-red-400'; ?>">
                                <?= $t['type']=='pemasukan'? '+':'-' ?>
                                <?= formatRupiah($t['amount']); ?>
                            </td>

                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="px-6 py-10 text-center text-slate-400 dark:text-slate-500">
                                Belum ada transaksi ditemukan.
                            </td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-slate-200 dark:border-slate-700 text-sm text-slate-500 dark:text-slate-400 flex justify-between">
                <span>Menampilkan <?= count($transactions); ?> transaksi</span>

                <div class="flex gap-2">
                    <button class="px-3 py-1 border border-slate-300 dark:border-slate-600 rounded opacity-50" disabled>
                        Sebelumnya
                    </button>
                    <button class="px-3 py-1 border border-slate-300 dark:border-slate-600 rounded opacity-50" disabled>
                        Selanjutnya
                    </button>
                </div>
            </div>

        </div>
    </div>
</main>

<?php require 'includes/modal.php'; ?>

<script>
function closeModal(id){
    document.getElementById(id).classList.add('hidden');
}
</script>

</body>
</html>

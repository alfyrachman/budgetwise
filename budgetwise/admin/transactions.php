<?php
require '../config/db.php';
require 'includes/auth.php';
require 'includes/header.php';
require 'includes/sidebar.php';
require 'includes/topbar.php';

$month = $_GET['month'] ?? date("m");
$year  = $_GET['year'] ?? date("Y");

$stmt = $pdo->prepare("
SELECT t.*, u.name 
FROM transactions t 
JOIN users u ON u.id = t.user_id
WHERE MONTH(date)=? AND YEAR(date)=?
ORDER BY date DESC
");
$stmt->execute([$month,$year]);
$data = $stmt->fetchAll();
?>

<main class="md:ml-64 w-full min-h-screen bg-sky-100 dark:bg-slate-900 p-8">

<h1 class="text-2xl font-bold mb-6 dark:text-white">
Transaksi Semua User 💸
</h1>

<form method="GET" class="mb-5 flex gap-3">
<select name="month" class="p-2 rounded">
<?php for($m=1;$m<=12;$m++): ?>
<option value="<?= $m ?>" <?= $m==$month?'selected':'' ?>>
<?= date("F", mktime(0,0,0,$m,1)) ?>
</option>
<?php endfor; ?>
</select>

<select name="year" class="p-2 rounded">
<?php for($y=2023;$y<=date("Y");$y++): ?>
<option value="<?= $y ?>" <?= $y==$year?'selected':'' ?>><?= $y ?></option>
<?php endfor; ?>
</select>

<button class="px-4 bg-sky-600 text-white rounded">Filter</button>
</form>

<div class="bg-white dark:bg-slate-800 p-6 rounded-xl shadow">

<table class="w-full text-sm">
<tr class="border-b">
<th>User</th><th>Tipe</th><th>Kategori</th><th>Nominal</th><th>Tanggal</th>
</tr>

<?php foreach($data as $t): ?>
<tr class="border-b">
<td><?= htmlspecialchars($t['name']) ?></td>

<td class="<?= $t['type']=='pemasukan'?'text-green-500':'text-red-500' ?>">
<?= $t['type'] ?>
</td>

<td><?= $t['category'] ?></td>
<td><?= formatRupiah($t['amount']) ?></td>
<td><?= $t['date'] ?></td>
</tr>
<?php endforeach; ?>
</table>

</div>

</main>
</body>
</html>

<?php
require '../config/db.php';
require 'includes/auth.php';
require 'includes/header.php';
require 'includes/sidebar.php';
require 'includes/topbar.php';

$logs = $pdo->query("
SELECT l.*, a.name 
FROM activity_log l
LEFT JOIN admins a ON a.id = l.admin_id
ORDER BY l.id DESC
")->fetchAll();
?>

<main class="md:ml-64 w-full min-h-screen bg-sky-100 dark:bg-slate-900 p-8">

<h1 class="text-2xl font-bold mb-6 dark:text-white">
Activity Log 📝
</h1>

<div class="bg-white dark:bg-slate-800 p-6 rounded-xl shadow">

<table class="w-full text-sm">
<tr class="border-b">
<th>Admin</th><th>Aksi</th><th>Detail</th><th>Waktu</th>
</tr>

<?php foreach($logs as $l): ?>
<tr class="border-b">
<td><?= $l['name'] ?? 'System' ?></td>
<td><?= $l['action'] ?></td>
<td><?= $l['details'] ?></td>
<td><?= $l['created_at'] ?></td>
</tr>
<?php endforeach; ?>
</table>

</div>

</main>
</body>
</html>

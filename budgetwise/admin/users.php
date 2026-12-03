<?php
require '../config/db.php';
require 'includes/auth.php';
require 'includes/header.php';
require 'includes/sidebar.php';
require 'includes/topbar.php';

// =======================
// TOGGLE STATUS USER
// =======================
if (isset($_GET['toggle'])) {
    $id = (int) $_GET['toggle'];

    $user = $pdo->prepare("SELECT status FROM users WHERE id=?");
    $user->execute([$id]);
    $u = $user->fetch();

    if($u){
        $newStatus = ($u['status'] == 'active') ? 'inactive' : 'active';

        $pdo->prepare("UPDATE users SET status=? WHERE id=?")
            ->execute([$newStatus, $id]);

        $pdo->prepare("INSERT INTO activity_log(admin_id,action,details) VALUES(?,?,?)")
            ->execute([
                $_SESSION['admin_id'],
                "Update User Status",
                "User ID $id -> $newStatus"
            ]);
    }

    header("Location: users.php");
    exit;
}

// =======================
// HAPUS USER
// =======================
if(isset($_GET['delete'])){
    $id = (int) $_GET['delete'];

    $pdo->prepare("DELETE FROM users WHERE id=?")->execute([$id]);

    $pdo->prepare("INSERT INTO activity_log(admin_id,action,details) VALUES(?,?,?)")
        ->execute([
            $_SESSION['admin_id'],
            "Delete User",
            "User ID $id dihapus"
        ]);

    header("Location: users.php");
    exit;
}

// =======================
// LOAD USERS
// =======================
$users = $pdo->query("SELECT * FROM users ORDER BY id DESC")->fetchAll();
?>

<main class="md:ml-64 w-full min-h-screen bg-sky-100 dark:bg-slate-900 p-8">

<h1 class="text-2xl font-bold mb-6 dark:text-white">
    Kelola User 👥
</h1>

<div class="bg-white dark:bg-slate-800 p-6 rounded-xl shadow">

<table class="w-full text-sm">
<thead>
<tr class="border-b">
<th>ID</th>
<th>Nama</th>
<th>Email</th>
<th>Status</th>
<th class="text-center">Aksi</th>
</tr>
</thead>

<tbody>
<?php foreach($users as $u): ?>
<tr class="border-b">
<td><?= $u['id'] ?></td>
<td><?= htmlspecialchars($u['name']) ?></td>
<td><?= htmlspecialchars($u['email']) ?></td>

<td>
<span class="px-3 py-1 rounded-lg text-white 
<?= $u['status']=='active' ? 'bg-green-500' : 'bg-red-500' ?>">
<?= $u['status'] ?>
</span>
</td>

<td class="space-x-2 text-center">

<a href="users.php?toggle=<?= $u['id'] ?>"
class="px-3 py-1 bg-sky-500 text-white rounded">
Aktif / Nonaktif
</a>

<a onclick="return confirm('Yakin hapus user?')"
href="users.php?delete=<?= $u['id'] ?>"
class="px-3 py-1 bg-red-500 text-white rounded">
Hapus
</a>

</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>

</div>

</main>

</body>
</html>

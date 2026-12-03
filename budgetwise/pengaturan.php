<?php
session_start();
require 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit;
}
$user_id = $_SESSION['user_id'];

// User Data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Settings
$stmtSet = $pdo->prepare("SELECT * FROM settings WHERE user_id = ?");
$stmtSet->execute([$user_id]);
$setting = $stmtSet->fetch();
$notif = $setting['notifications'] ?? 1;

// SAVE LOGIC
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $notifications = isset($_POST['notifications']) ? 1 : 0;
    $new_password = $_POST['new_password'];

    // Update Name + Email
    $sqlUser = "UPDATE users SET name = ?, email = ? WHERE id = ?";
    $stmtUpdate = $pdo->prepare($sqlUser);
    $stmtUpdate->execute([$name, $email, $user_id]);

    // Update Password (optional)
    if (!empty($new_password)) {
        $hashed = password_hash($new_password, PASSWORD_DEFAULT);
        $stmtPass = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmtPass->execute([$hashed, $user_id]);
    }

    // Update Notification
    if ($setting) {
        $sqlSet = "UPDATE settings SET notifications = ? WHERE user_id = ?";
    } else {
        $sqlSet = "INSERT INTO settings (notifications, user_id) VALUES (?, ?)";
    }
    $stmtUpdateSet = $pdo->prepare($sqlSet);
    $stmtUpdateSet->execute([$notifications, $user_id]);

    header("Location: pengaturan.php?success=1");
    exit;
}

require 'includes/header.php';
require 'includes/sidebar.php';
?>

<main class="md:ml-64 w-full min-h-screen bg-sky-100 dark:bg-slate-900 overflow-y-auto font-inter">

    <?php require 'includes/topbar.php'; ?>

    <div class="px-6 md:px-10 pb-10">

        <!-- TITLE + SUCCESS ALERT -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
            <div>
                <h2 class="text-3xl font-bold text-slate-900 dark:text-white">Pengaturan</h2>
                <p class="text-slate-600 dark:text-slate-400 mt-1">
                    Kelola informasi akun dan preferensi aplikasi Anda.
                </p>
            </div>

            <?php if (isset($_GET['success'])): ?>
            <div class="bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 px-4 py-2 rounded-lg text-sm font-medium flex items-center gap-2 shadow animate-pulse">
                <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="w-4 h-4">
                    <path fill-rule="evenodd" d="M2.25 12a9.75 9.75 0 1119.5 0 9.75 9.75 0 01-19.5 0zm13.36-1.814a.75.75 0 00-1.22-.872l-3.236 4.53L9.53 12.22a.75.75 0 10-1.06 1.06l2.25 2.25a.75.75 0 001.14-.094l3.75-5.25z"/>
                </svg>
                Perubahan berhasil disimpan!
            </div>
            <?php endif; ?>
        </div>

        <form method="POST" class="max-w-3xl mx-auto space-y-10">

            <!-- PROFILE -->
            <div class="bg-white dark:bg-slate-800 p-8 rounded-xl shadow border border-slate-200 dark:border-slate-700">
                <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-1">Profil Saya</h3>
                <p class="text-slate-500 dark:text-slate-400 text-sm mb-6">Informasi pribadi akun Anda.</p>

                <div class="flex flex-col sm:flex-row items-start gap-8">

                    <div class="flex flex-col items-center">
                        <div class="w-24 h-24 rounded-full bg-sky-500 text-white border-4 border-white dark:border-slate-600 shadow flex items-center justify-center text-4xl font-bold">
                            <?= strtoupper(substr($user['name'], 0, 1)); ?>
                        </div>
                    </div>

                    <div class="flex-1 space-y-4">

                        <div>
                            <label class="text-sm text-slate-700 dark:text-slate-300">Nama Lengkap</label>
                            <input type="text" name="name"
                                   value="<?= htmlspecialchars($user['name']); ?>"
                                   class="w-full rounded-lg border border-slate-300 dark:border-slate-600 py-2.5 px-3 bg-slate-50 dark:bg-slate-700 focus:border-sky-500 focus:ring-sky-500 text-slate-900 dark:text-white">
                        </div>

                        <div>
                            <label class="text-sm text-slate-700 dark:text-slate-300">Email</label>
                            <input type="email" name="email"
                                   value="<?= htmlspecialchars($user['email']); ?>"
                                   class="w-full rounded-lg border border-slate-300 dark:border-slate-600 py-2.5 px-3 bg-slate-50 dark:bg-slate-700 focus:border-sky-500 focus:ring-sky-500 text-slate-900 dark:text-white">
                        </div>

                        <div>
                            <label class="text-sm text-slate-700 dark:text-slate-300">Bergabung Sejak</label>
                            <div class="w-full rounded-lg border border-slate-200 dark:border-slate-700 py-2.5 px-3 bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 text-sm">
                                <?= date('d F Y', strtotime($user['created_at'])); ?>
                            </div>
                        </div>

                    </div>

                </div>
            </div>

            <!-- SECURITY -->
            <div class="bg-white dark:bg-slate-800 p-8 rounded-xl shadow border border-slate-200 dark:border-slate-700">
                <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-1">Keamanan</h3>
                <p class="text-slate-500 dark:text-slate-400 text-sm mb-6">Ganti password akun Anda jika diperlukan.</p>

                <div>
                    <label class="text-sm text-slate-700 dark:text-slate-300 mb-2">Password Baru</label>
                    <input type="password" name="new_password"
                           placeholder="Biarkan kosong jika tidak ingin mengganti"
                           class="w-full rounded-lg border border-slate-300 dark:border-slate-600 py-2.5 px-3 bg-slate-50 dark:bg-slate-700 focus:border-sky-500 focus:ring-sky-500 text-slate-900 dark:text-white placeholder:text-slate-400">
                </div>
            </div>

            <!-- APP PREFERENCES -->
            <div class="bg-white dark:bg-slate-800 p-8 rounded-xl shadow border border-slate-200 dark:border-slate-700">
                <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-1">Preferensi Aplikasi</h3>
                <p class="text-slate-500 dark:text-slate-400 text-sm mb-6">Pengaturan notifikasi.</p>

                <div class="flex items-center justify-between p-4 border border-slate-200 dark:border-slate-700 rounded-lg bg-slate-50 dark:bg-slate-700/50">

                    <div>
                        <p class="text-sm font-semibold text-slate-900 dark:text-white">Notifikasi</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Terima pengingat anggaran dan aktivitas.</p>
                    </div>

                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="notifications" class="sr-only peer" <?= $notif ? 'checked' : ''; ?>>
                        <div class="w-11 h-6 bg-slate-300 dark:bg-slate-600 peer-focus:outline-none rounded-full peer
                                    peer-checked:bg-sky-500
                                    after:content-[''] after:absolute after:top-[2px] after:left-[2px]
                                    after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all
                                    peer-checked:after:translate-x-full"></div>
                    </label>

                </div>
            </div>

            <!-- SAVE BUTTON -->
            <div class="flex justify-end">
                <button type="submit"
                        class="bg-sky-500 hover:bg-sky-600 text-white px-8 py-3 rounded-lg font-bold shadow-md shadow-sky-200 dark:shadow-none active:scale-95 transition">
                    Simpan Perubahan
                </button>
            </div>

        </form>

    </div>

</main>

<?php require 'includes/modal.php'; ?>
</body>
</html>

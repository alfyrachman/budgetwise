<header class="sticky top-0 z-30 md:ml-64 bg-white dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700 p-4 flex justify-between items-center">

    <button onclick="document.body.classList.toggle('dark')"
        class="px-3 py-2 rounded-lg border dark:border-slate-600">
        🌙 / ☀️
    </button>

    <div class="flex items-center gap-3">
        <?php
        $adminName = $_SESSION['admin_name'] ?? "Admin";
        $initial = strtoupper(substr($adminName,0,1));
        ?>
        <div class="w-10 h-10 rounded-full bg-sky-500 text-white flex items-center justify-center font-bold">
            <?= $initial ?>
        </div>
        <span class="font-semibold text-slate-700 dark:text-white">
            <?= $adminName ?>
        </span>
    </div>

</header>

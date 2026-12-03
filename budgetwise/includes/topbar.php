<header class="bg-[#f0f9ff] dark:bg-slate-900 px-4 md:px-8 py-6 flex justify-between items-center gap-5 sticky top-0 z-10">

    <!-- Tombol Sidebar HP -->
    <button onclick="toggleSidebar()" class="md:hidden text-slate-700 dark:text-white text-2xl">
        ☰
    </button>

    <div class="flex items-center gap-5 ml-auto">

        <?php 
        // Cek halaman aktif
        $current_page = basename($_SERVER['PHP_SELF']); 
        ?>

       

        <button id="theme-toggle" class="p-2 text-slate-500 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white transition-colors bg-white dark:bg-slate-800 rounded-full shadow-sm border border-slate-100 dark:border-slate-700">
            <svg id="theme-toggle-light-icon" class="hidden w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h1a1 1 0 100 2h-1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 100 2h1z"></path></svg>
            <svg id="theme-toggle-dark-icon" class="hidden w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path></svg>
        </button>

        <?php
        if(isset($_SESSION['user_id'])) {
            if(!isset($pdo)) { require 'config/db.php'; }
            
            $stmtTop = $pdo->prepare("SELECT name, email, avatar FROM users WHERE id = ?");
            $stmtTop->execute([$_SESSION['user_id']]);
            $userTop = $stmtTop->fetch();
            
            $initial = strtoupper(substr($userTop['name'] ?? 'U', 0, 1));
            $email = $userTop['email'] ?? 'user@example.com';
            $avatarPath = 'uploads/' . ($userTop['avatar'] ?? 'default.png');
        }
        ?>

        <div class="relative">
            <button id="profile-menu-btn" onclick="document.getElementById('profile-dropdown').classList.toggle('hidden')" 
                class="w-10 h-10 rounded-full bg-slate-200 flex items-center justify-center text-slate-600 font-bold cursor-pointer overflow-hidden border-2 border-white shadow-sm hover:ring-2 hover:ring-sky-200 transition focus:outline-none">

                <?php if (!empty($userTop['avatar']) && file_exists($avatarPath) && $userTop['avatar'] != 'default.png'): ?>
                    <img src="<?php echo $avatarPath; ?>" class="w-full h-full object-cover">
                <?php else: ?>
                    <?php echo $initial; ?>
                <?php endif; ?>

            </button>

            <div id="profile-dropdown" class="hidden absolute right-0 mt-3 w-64 bg-white dark:bg-slate-800 rounded-xl shadow-xl border border-slate-100 dark:border-slate-700 py-2 z-50 origin-top-right transform transition">
                <div class="px-4 py-3 border-b border-slate-100 dark:border-slate-700">
                    <p class="text-sm font-bold text-slate-900 dark:text-white truncate">
                        <?php echo htmlspecialchars($email); ?>
                    </p>
                </div>
                <div class="py-1">
                    <a href="pengaturan.php" class="block px-4 py-2 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 hover:text-[#0ea5e9] transition">Pengaturan</a>
                    <div class="border-t border-slate-100 dark:border-slate-700 my-1"></div>
                    <a href="logout.php" class="block px-4 py-2 text-sm text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 transition">Keluar</a>
                </div>
            </div>
        </div>

    </div>
</header>

<script>
    var themeToggleDarkIcon = document.getElementById('theme-toggle-dark-icon');
    var themeToggleLightIcon = document.getElementById('theme-toggle-light-icon');
    if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        themeToggleLightIcon.classList.remove('hidden');
    } else {
        themeToggleDarkIcon.classList.remove('hidden');
    }

    var themeToggleBtn = document.getElementById('theme-toggle');
    themeToggleBtn.addEventListener('click', function() {
        themeToggleDarkIcon.classList.toggle('hidden');
        themeToggleLightIcon.classList.toggle('hidden');
        if (localStorage.getItem('color-theme')) {
            if (localStorage.getItem('color-theme') === 'light') {
                document.documentElement.classList.add('dark');
                localStorage.setItem('color-theme', 'dark');
            } else {
                document.documentElement.classList.remove('dark');
                localStorage.setItem('color-theme', 'light');
            }
        } else {
            if (document.documentElement.classList.contains('dark')) {
                document.documentElement.classList.remove('dark');
                localStorage.setItem('color-theme', 'light');
            } else {
                document.documentElement.classList.add('dark');
                localStorage.setItem('color-theme', 'dark');
            }
        }
    });

    window.addEventListener('click', function(e) {
        var dropdown = document.getElementById('profile-dropdown');
        var btn = document.getElementById('profile-menu-btn');
        if (!dropdown.contains(e.target) && !btn.contains(e.target)) {
            dropdown.classList.add('hidden');
        }
    });
</script>

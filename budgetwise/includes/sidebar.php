<!-- SIDEBAR -->
<aside id="sidebar"
    class="fixed top-0 left-0 w-64 h-full bg-white dark:bg-slate-800 shadow-lg z-50
           transform -translate-x-full md:translate-x-0 transition-transform duration-300">

    <div class="p-4 border-b border-slate-200 dark:border-slate-700 flex justify-between items-center md:hidden">
        <h2 class="text-lg font-semibold text-slate-800 dark:text-white">Menu</h2>

        <!-- Tombol Close Sidebar -->
        <button onclick="toggleSidebar()" class="text-slate-600 dark:text-slate-300">
            ✕
        </button>
    </div>

    <div class="p-4 space-y-3">

        <!-- Dashboard -->
        <a href="dashboard.php"
            class="block px-4 py-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700 
                   text-slate-700 dark:text-slate-200">
            Dashboard
        </a>

        <!-- Transaksi -->
        <a href="transaksi.php"
            class="block px-4 py-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700 
                   text-slate-700 dark:text-slate-200">
            Transaksi
        </a>

        <!-- Anggaran -->
        <a href="anggaran.php"
            class="block px-4 py-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700 
                   text-slate-700 dark:text-slate-200">
            Anggaran
        </a>

        <!-- Laporan -->
        <a href="laporan.php"
            class="block px-4 py-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700 
                   text-slate-700 dark:text-slate-200">
            Laporan
        </a>

        <!-- Pengaturan -->
        <a href="pengaturan.php"
            class="block px-4 py-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700 
                   text-slate-700 dark:text-slate-200">
            Pengaturan
        </a>

        <!-- Logout -->
        <a href="logout.php"
            class="block px-4 py-2 rounded-lg hover:bg-red-100 dark:hover:bg-red-700 
                   text-red-600 dark:text-red-300">
            Logout
        </a>

    </div>
</aside>

<!-- OVERLAY MOBILE -->
<div id="sidebarOverlay"
     class="fixed inset-0 bg-black bg-opacity-40 z-40 hidden md:hidden"
     onclick="toggleSidebar()">
</div>

<script>
function toggleSidebar() {
    const sb = document.getElementById('sidebar');
    const ov = document.getElementById('sidebarOverlay');

    const isOpen = sb.classList.contains("translate-x-0");

    if (isOpen) {
        sb.classList.add("-translate-x-full");
        sb.classList.remove("translate-x-0");
        ov.classList.add("hidden");
    } else {
        sb.classList.remove("-translate-x-full");
        sb.classList.add("translate-x-0");
        ov.classList.remove("hidden");
    }
}
</script>

<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<!-- ============================= -->
<!-- MODAL TAMBAH TRANSAKSI       -->
<!-- ============================= -->
<?php if ($currentPage == 'transaksi.php') : ?>
<div id="modalTransaction" class="fixed inset-0 z-50 hidden">
    <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm" onclick="closeTransactionModal()"></div>

    <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
        <div class="flex min-h-full items-end justify-center p-4 sm:items-center sm:p-0">

            <div class="relative bg-white dark:bg-slate-800 rounded-xl shadow-xl w-full sm:max-w-lg p-6">

                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold dark:text-white">Tambah Transaksi</h3>
                    <button onclick="closeTransactionModal()" class="text-slate-400 hover:text-slate-600">✕</button>
                </div>

                <form method="POST" action="transaksi.php" id="formTransaction">
                    <input type="hidden" name="add_transaction" value="1">

                    <label class="block mb-2 text-sm font-medium">Tipe Transaksi</label>
                    <select name="type" id="transactionType"
                        class="w-full mb-4 rounded-lg border border-slate-300 dark:border-slate-600 p-2 bg-slate-50 dark:bg-slate-700">
                        <option value="pemasukan">Pemasukan</option>
                        <option value="pengeluaran">Pengeluaran</option>
                    </select>

                    <label class="block mb-2 text-sm font-medium">Kategori</label>
                    <select name="category" id="transactionCategory"
                        class="w-full mb-4 rounded-lg border border-slate-300 dark:border-slate-600 p-2 bg-slate-50 dark:bg-slate-700">
                    </select>

                    <label class="block mb-2 text-sm font-medium">Nominal</label>
                    <input id="amountInput" type="number" name="amount" required min="1"
                        class="w-full rounded-lg border border-slate-300 dark:border-slate-600 p-2 bg-slate-50 dark:bg-slate-700">
                    <span id="amountWarning" class="text-red-500 text-xs hidden">
                        Nominal tidak boleh 0 atau kosong
                    </span>

                    <label class="block mt-4 mb-2 text-sm font-medium">Tanggal</label>
                    <input type="date" name="date" required
                        class="w-full mb-4 rounded-lg border border-slate-300 dark:border-slate-600 p-2 bg-slate-50 dark:bg-slate-700">

                    <label class="block mb-2 text-sm font-medium">Deskripsi</label>
                    <input type="text" name="description"
                        class="w-full mb-4 rounded-lg border border-slate-300 dark:border-slate-600 p-2 bg-slate-50 dark:bg-slate-700">
                </form>

                <div class="flex justify-end gap-2">
                    <button onclick="closeTransactionModal()" class="px-4 py-2 bg-slate-200 rounded-lg">Batal</button>

                    <button id="saveTransactionBtn" type="submit" form="formTransaction"
                        class="px-4 py-2 bg-sky-600 text-white rounded-lg hover:bg-sky-700">
                        Simpan
                    </button>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
function openTransactionModal() {
    document.getElementById('modalTransaction').classList.remove('hidden');
}
function closeTransactionModal() {
    document.getElementById('modalTransaction').classList.add('hidden');
}

/* ============================
   VALIDASI NOMINAL LIVE
============================ */
const amountInput = document.getElementById("amountInput");
const warning = document.getElementById("amountWarning");
const submitBtn = document.getElementById("saveTransactionBtn");

amountInput.addEventListener("input", function () {
    if (this.value === "" || this.value <= 0) {
        warning.classList.remove("hidden");
        submitBtn.disabled = true;
        submitBtn.classList.add("opacity-50","cursor-not-allowed");
    } else {
        warning.classList.add("hidden");
        submitBtn.disabled = false;
        submitBtn.classList.remove("opacity-50","cursor-not-allowed");
    }
});

/* ============================
   KATEGORI OTOMATIS SESUAI TIPE
============================ */
const typeSelect = document.getElementById("transactionType");
const categorySelect = document.getElementById("transactionCategory");

const incomeCategories = [
    "Gaji",
    "Uang Bulanan",
    "Lainnya"
];

const expenseCategories = [
    "Makan & Minum",
    "Tagihan",
    "Hiburan",
    "Transportasi",
    "Belanja",
    "Investasi",
    "Lainnya"
];

function loadCategories() {
    categorySelect.innerHTML = "";

    let list = typeSelect.value === "pemasukan" ? incomeCategories : expenseCategories;

    list.forEach(c => {
        let opt = document.createElement("option");
        opt.value = c;
        opt.textContent = c;
        categorySelect.appendChild(opt);
    });
}

typeSelect.addEventListener("change", loadCategories);
loadCategories();
</script>
<?php endif; ?>



<!-- ============================= -->
<!-- MODAL ANGGARAN               -->
<!-- ============================= -->
<?php if ($currentPage == 'anggaran.php' || $currentPage == 'dashboard.php') : ?>
<div id="modalBudget" class="fixed inset-0 z-50 hidden">

    <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm" onclick="closeBudgetModal()"></div>

    <div class="fixed inset-0 overflow-y-auto flex items-center justify-center p-4">
        <div class="bg-white dark:bg-slate-800 rounded-xl shadow-xl w-full sm:max-w-lg p-6">

            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold dark:text-white">Atur Anggaran Bulanan</h3>
                <button onclick="closeBudgetModal()" class="text-slate-400 hover:text-slate-600">✕</button>
            </div>

            <form action="anggaran.php" method="POST" id="formBudgetGlobal">
                <input type="hidden" name="add_budget" value="1">

                <label class="block mb-2 text-sm font-medium">Kategori</label>
                <select name="category" class="w-full mb-4 rounded-lg border p-2 dark:bg-slate-700">
                    <option value="Makan & Minum">Makan & Minum</option>
                    <option value="Transportasi">Transportasi</option>
                    <option value="Belanja">Belanja</option>
                    <option value="Hiburan">Hiburan</option>
                    <option value="Tagihan">Tagihan</option>
                    <option value="Investasi">Investasi</option>
                    <option value="Lainnya">Lainnya</option>
                </select>

                <label class="block mb-2 text-sm font-medium">Nominal Anggaran</label>
                <input id="budgetAmount" type="number" name="amount" min="1"
                       class="w-full rounded-lg border p-2 dark:bg-slate-700">
                <span id="budgetWarning" class="text-red-500 text-xs hidden">
                    Nominal tidak boleh 0 atau kosong
                </span>
            </form>

            <div class="flex justify-end gap-2">
                <button onclick="closeBudgetModal()" class="px-4 py-2 bg-slate-200 rounded-lg">Batal</button>
                <button id="saveBudgetBtn" type="submit" form="formBudgetGlobal"
                        class="px-4 py-2 bg-sky-600 text-white rounded-lg">
                    Simpan
                </button>
            </div>

        </div>
    </div>
</div>

<script>
function openBudgetModal() {
    document.getElementById('modalBudget').classList.remove('hidden');
}
function closeBudgetModal() {
    document.getElementById('modalBudget').classList.add('hidden');
}

/* VALIDASI AMOUNT ANGGARAN */
const budgetInput = document.getElementById("budgetAmount");
const budgetWarn = document.getElementById("budgetWarning");
const budgetBtn = document.getElementById("saveBudgetBtn");

budgetInput.addEventListener("input", function () {
    if (this.value === "" || this.value <= 0) {
        budgetWarn.classList.remove("hidden");
        budgetBtn.disabled = true;
        budgetBtn.classList.add("opacity-50","cursor-not-allowed");
    } else {
        budgetWarn.classList.add("hidden");
        budgetBtn.disabled = false;
        budgetBtn.classList.remove("opacity-50","cursor-not-allowed");
    }
});
</script>
<?php endif; ?>

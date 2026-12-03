<?php
$host = 'localhost';
$db   = 'budgetwise';
$user = 'root';
$pass = ''; 

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Koneksi Error: " . $e->getMessage());
}

// PERBAIKAN: Kita namakan kembali fungsinya menjadi "formatRupiah"
// Agar cocok dengan file dashboard.php dan laporan.php yang sudah ada
function formatRupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}
?>
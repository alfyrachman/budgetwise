# BudgetWise

Aplikasi web pencatat keuangan pribadi untuk **mahasiswa**, dibangun dengan **PHP** dan **MySQL**. Aplikasi ini membantu mencatat pemasukan dan pengeluaran, mengatur anggaran per kategori, serta melihat laporan keuangan — lengkap dengan **panel admin** untuk mengelola pengguna dan memantau aktivitas.

## Fitur

**Pengguna**
- Registrasi dan login akun.
- Dashboard ringkasan saldo, total pemasukan, dan total pengeluaran.
- Grafik dan analisis pengeluaran per kategori (Chart.js).
- Catat transaksi pemasukan/pengeluaran dengan kategori dan tanggal.
- Anggaran per kategori per bulan, dengan status pemakaian anggaran.
- Laporan keuangan dengan rincian per kategori serta ringkasan bulanan dan tahunan.
- Pengaturan mata uang dan notifikasi.

**Admin**
- Login admin terpisah.
- Dashboard panel admin.
- Manajemen pengguna (daftar, status aktif/suspend, hapus).
- Monitoring seluruh transaksi pengguna.
- Log aktivitas admin.

## Teknologi

- PHP (native, tanpa framework)
- MySQL / MariaDB dengan PDO
- Tailwind CSS (CDN)
- Chart.js
- JavaScript

## Cara Menjalankan

### Prasyarat

- PHP 8.x
- MySQL/MariaDB (paket XAMPP sudah mencakup keduanya)
- Web server Apache (via XAMPP) atau server bawaan PHP

### Langkah

1. **Siapkan database**

   Buat database bernama `budgetwise`, lalu impor file dump:

   ```bash
   mysql -u root -e "CREATE DATABASE IF NOT EXISTS budgetwise"
   mysql -u root budgetwise < database/budgetwise.sql
   ```

2. **Sesuaikan koneksi database**

   Edit `budgetwise/config/db.php` bila kredensial database lokal berbeda (default: host `localhost`, user `root`, tanpa kata sandi).

3. **Jalankan aplikasi**

   Salin folder proyek ke `htdocs` (XAMPP), nyalakan Apache dan MySQL, lalu buka:

   ```text
   http://localhost/budgetwise/budgetwise/
   ```

   Atau gunakan server bawaan PHP dari dalam folder `budgetwise/`:

   ```bash
   php -S localhost:8000
   ```

4. **Daftar akun baru** melalui halaman registrasi, lalu login untuk mulai mencatat transaksi.

## Struktur Singkat

```text
budgetwise/             Kode aplikasi (folder web root)
  auth/                 Login dan registrasi pengguna
  admin/                Panel admin (pengguna, transaksi, log)
  config/db.php         Koneksi database (PDO) dan helper format Rupiah
  includes/             Header, sidebar, topbar, dan modal bersama
  dashboard.php         Dashboard dan grafik pengeluaran
  transaksi.php         CRUD transaksi
  anggaran.php          Anggaran per kategori
  laporan.php           Laporan keuangan
  pengaturan.php        Pengaturan pengguna
database/
  budgetwise.sql        Dump struktur dan data awal database
```

Tabel utama: `users`, `admins`, `transactions`, `budgets`, `settings`, dan tabel log aktivitas admin.

## Lisensi

Proyek ini dibuat untuk keperluan pembelajaran.

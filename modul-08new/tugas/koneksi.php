<?php
// Pengaturan bawaan XAMPP: user root, tanpa password
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $conn = mysqli_connect("localhost", "root", "");
    // Database dan tabel dibuat otomatis jika belum ada
    foreach (explode(";", file_get_contents(__DIR__ . "/database.sql")) as $q) {
        if (trim($q) !== "") mysqli_query($conn, $q);
    }
} catch (mysqli_sql_exception $e) {
    die("Database bermasalah: " . htmlspecialchars($e->getMessage()));
}

// Daftar tabel dan kolom, dipakai oleh simpan.php dan tampil.php
$daftar = [
    "perpustakaan"  => ["nama", "alamat", "telepon", "judul_buku", "tanggal_pinjam"],
    "servis_motor"  => ["nama", "telepon", "merk_motor", "tipe_motor", "plat_nomor", "keluhan", "tanggal_service"],
    "klinik"        => ["nama", "tanggal_lahir", "jenis_kelamin", "alamat", "telepon", "keluhan"],
];

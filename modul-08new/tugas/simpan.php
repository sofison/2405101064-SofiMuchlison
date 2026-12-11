<?php
include "koneksi.php";

$tabel = $_POST["tabel"] ?? "";
if (!isset($daftar[$tabel])) {
    die("Formulir tidak dikenal.");
}

$kolom = $daftar[$tabel];
$nilai = [];
foreach ($kolom as $k) {
    $isi = trim($_POST[$k] ?? "");
    if ($isi === "") {
        die("Semua isian wajib diisi. Silakan kembali ke formulir.");
    }
    $nilai[] = $isi;
}

$tanda = implode(",", array_fill(0, count($kolom), "?"));
$sql = "INSERT INTO $tabel (" . implode(",", $kolom) . ") VALUES ($tanda)";
try {
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, str_repeat("s", count($kolom)), ...$nilai);
    mysqli_stmt_execute($stmt);
} catch (mysqli_sql_exception $e) {
    die("Gagal menyimpan: " . htmlspecialchars($e->getMessage()));
}

header("Location: tampil.php?tabel=$tabel");
exit;

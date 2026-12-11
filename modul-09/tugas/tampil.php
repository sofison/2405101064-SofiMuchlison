<?php
include "koneksi.php";

// Judul besar, subjudul, keterangan, judul tabel
$info = [
    "perpustakaan" => ["Perpustakaan Kota Madiun", "Data Anggota dan Peminjaman", "Pelayanan Peminjaman Buku", "Daftar Data Peminjaman"],
    "servis_motor" => ["Motorcycle Service Center", "Data Pelanggan dan Servis", "Pelayanan Servis Sepeda Motor", "Daftar Data Servis Motor"],
    "klinik"       => ["Klinik Sehat", "Data Pasien", "Pelayanan Kesehatan", "Daftar Data Pasien"],
];
$label = ["nama" => "Nama", "telepon" => "No. HP", "plat_nomor" => "Nomor Polisi", "tanggal_service" => "Tanggal Servis"];

$tabel = $_GET["tabel"] ?? "servis_motor";
if (!isset($daftar[$tabel])) die("Data tidak ditemukan.");
$kolom = $daftar[$tabel];
$hasil = mysqli_query($conn, "SELECT * FROM $tabel ORDER BY id");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $info[$tabel][0] ?></title>
<style>
body { margin: 0; font-family: Arial, sans-serif; background: #fff; color: #000; }
header { text-align: center; padding: 20px 16px; border-bottom: 2px solid #000; }
header h1 { margin: 0 0 8px; }
header p { margin: 4px 0; }
main { max-width: 1110px; margin: auto; padding: 16px; }
nav a { color: #000; margin-right: 16px; }
.gulir { overflow-x: auto; }
table { width: 100%; border-collapse: collapse; font-size: 14px; }
th, td { padding: 8px; text-align: left; border: 1px solid #000; }
</style>
</head>
<body>
<header>
  <h1><?= $info[$tabel][0] ?></h1>
  <p><?= $info[$tabel][1] ?></p>
  <p><small><?= $info[$tabel][2] ?></small></p>
</header>
<main>
  <h2><?= $info[$tabel][3] ?></h2>
  <div class="gulir">
  <table>
    <tr>
      <th>ID</th>
      <?php foreach ($kolom as $k): ?><th><?= $label[$k] ?? ucwords(str_replace("_", " ", $k)) ?></th><?php endforeach; ?>
    </tr>
    <?php while ($baris = mysqli_fetch_assoc($hasil)): ?>
    <tr>
      <td><?= $baris["id"] ?></td>
      <?php foreach ($kolom as $k): ?><td><?= htmlspecialchars($baris[$k]) ?></td><?php endforeach; ?>
    </tr>
    <?php endwhile; ?>
  </table>
  </div>
  <nav>
    <p>
      <a href="index.html">Menu</a>
      <a href="tampil.php?tabel=perpustakaan">Data Perpustakaan</a>
      <a href="tampil.php?tabel=servis_motor">Data Servis</a>
      <a href="tampil.php?tabel=klinik">Data Klinik</a>
    </p>
  </nav>
</main>
</body>
</html>

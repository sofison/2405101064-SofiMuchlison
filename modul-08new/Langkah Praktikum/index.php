<?php
// Memanggil file koneksi
require_once 'koneksi.php';

// Query untuk mengambil semua data dari tabel mahasiswa
$query  = "SELECT * FROM mahasiswa";
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa UNIPMA</title>
</head>
<body>

    <h2>Daftar Mahasiswa UNIPMA</h2>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>NPM</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Kelas</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            // Cek apakah ada data di dalam tabel
            if (mysqli_num_rows($result) > 0) {
                // Looping untuk menampilkan setiap baris data
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>" . $no++ . "</td>";
                    echo "<td>" . htmlspecialchars($row['npm']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['nama']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['alamat']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['kelas']) . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5'>Data mahasiswa belum tersedia.</td></tr>";
            }
            ?>
        </tbody>
    </table>

</body>
</html>
<?php
$host     = "127.0.0.1";
$username = "root";
$password = "";
$database = "unipma";

$koneksi = mysqli_connect($host, $username, $password, $database);

if (!$koneksi) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
?>
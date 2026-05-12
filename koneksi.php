<?php
$host     = "localhost";
$user     = "root";
$password = ""; // Kosongkan jika pakai standar Laragon
$database = "praktikum4a";

$koneksi = mysqli_connect($host, $user, $password, $database);

if (!$koneksi) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
?>
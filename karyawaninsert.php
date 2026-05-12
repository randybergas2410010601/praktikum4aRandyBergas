<?php
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $tempat_lahir = $_POST['tempat_lahir'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $jenis_kelamin = $_POST['jenis_kelamin'];

    $query = "INSERT INTO karyawan (nama, alamat, tempat_lahir, tanggal_lahir, jenis_kelamin) 
              VALUES ('$nama', '$alamat', '$tempat_lahir', '$tanggal_lahir', '$jenis_kelamin')";

    if (mysqli_query($koneksi, $query)) {
        header("Location: karyawan.php"); // Balik ke halaman tabel kalau berhasil
    } else {
        echo "Gagal simpan data: " . mysqli_error($koneksi);
    }
}
?>
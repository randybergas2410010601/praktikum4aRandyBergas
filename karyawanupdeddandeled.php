// Isi karyawanupdate.php
<?php
include 'koneksi.php';
if(isset($_POST['ubah'])){
    $id = $_POST['id']; $nama = $_POST['nama']; $alamat = $_POST['alamat'];
    mysqli_query($koneksi, "UPDATE karyawan SET nama='$nama', alamat='$alamat' WHERE id='$id'");
    header("location:karyawan.php");
}
?>

// Isi karyawandelete.php
<?php
include 'koneksi.php';
if(isset($_POST['hapus'])){
    $id = $_POST['hapus'];
    mysqli_query($koneksi, "DELETE FROM karyawan WHERE id='$id'");
    header("location:karyawan.php");
}
?>
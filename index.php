<?php
include 'koneksi.php';
$result = mysqli_query($koneksi, "SELECT * FROM karyawan");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tampil Data Karyawan</title>
</head>
<body>
    <h2>Data dari Database praktikum4a</h2>
    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Tempat Lahir</th>
            <th>Jenis Kelamin</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($result)) : ?>
        <tr>
            <td><?= $row['id']; ?></td>
            <td><?= $row['nama']; ?></td>
            <td><?= $row['alamat']; ?></td>
            <td><?= $row['tempat_lahir']; ?></td>
            <td><?= $row['jenis_kelamin']; ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
<?php
include 'koneksi.php';

// Fungsi dari gambar kedua: Format Tanggal Indo
function indonesiaTgl($tanggal) {
    try {
        $date = new DateTime($tanggal);
        return $date->format('d-m-Y');
    } catch (Exception $e) {
        return "-";
    }
}

// Ambil data dari database
$resultKaryawan = mysqli_query($koneksi, "SELECT * FROM karyawan");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Data Karyawan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <div class="card mt-2">
            <div class="card-header">
                <h1>Data Karyawan</h1>
                <hr>
                <a href="karyawantambah.php" class="btn btn-primary">Tambah data</a>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Alamat</th>
                            <th>Umur</th>
                            <th>Jenis Kelamin</th>
                            <th>Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        foreach($resultKaryawan as $data) : 
                            // Logika hitung umur dari gambar ketiga
                            $lahir = new DateTime($data['tanggal_lahir']);
                            $harini = new DateTime();
                            $selisih = date_diff($lahir, $harini);
                            $umur = $selisih->y;
                        ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $data['nama']; ?></td>
                            <td><?= $data['alamat']; ?></td>
                            <td><?= $umur; ?> tahun</td>
                            <td><?= $data['jenis_kelamin']; ?></td>
                            <td>
                                <a href="#" class="btn btn-warning btn-sm">Edit</a>
                                <a href="#" class="btn btn-danger btn-sm">Hapus</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
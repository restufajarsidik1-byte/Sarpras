<?php
include 'koneksi.php';

$query = mysqli_query($koneksi, "SELECT * FROM ruangan");
$no = 1;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Ruangan</title>
    <style>
        table {
            border-collapse: collapse;
            text-align: center;
            width: 80%;
            margin: auto;
        }

        th {
            background-color: orange;
        }
    </style>
</head>

<body>
    <h1 style="text-align: center;">Data Tabel Ruangan</h1>
    <h3><a href="index.php?page=tambahRoom">Tambah</a></h3>
    <table border="1" cellpadding="10" class="table table-stripped;">
        <tr>
            <th>No</th>
            <th>Nama Ruangan</th>
            <th>Kode Ruangan</th>
            <th>Jenis Ruangan</th>
            <th>Lokasi</th>
            <th>Kapasitas</th>
            <th>Kondisi</th>
            <th>Aksi</th>
        </tr>
        <?php while ($data = mysqli_fetch_array($query)) : ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $data['nama_ruangan']; ?></td>
                <td><?= $data['kode_ruangan']; ?></td>
                <td><?= $data['jenis_ruangan']; ?></td>
                <td><?= $data['lokasi']; ?></td>
                <td><?= $data['kapasitas']; ?></td>
                <td><?= $data['kondisi']; ?></td>
                <td>
                    |
                    <a href="index.php?page=editRoom&id_ruangan=<?= $data['id_ruangan']; ?>">✏️Update</a>
                    |
                    <a href="index.php?page=hapusRoom&id_ruangan=<?= $data['id_ruangan']; ?>" onclick="return confirm('Yakin Akan Di Hapus?')">🗑️Hapusd</a>
                    |
                </td>
            </tr>
        <?php endwhile ?>
    </table>
</body>

</html>
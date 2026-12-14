<?php
include 'koneksi.php';
$query = mysqli_query($koneksi, "SELECT * FROM barang WHERE id_barang");
$no = 1;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabel Data Barang</title>
    <style>
        table {
            border-collapse: collapse;
            width: 80%;
            margin: auto;
            text-align: center;
        }

        th {
            background-color: orange;
        }

        tr:hover {
            background-color: gray;
        }
    </style>
</head>

<body>
    <h1 style="text-align: center;">Tabel Data Barang</h1>
    <h3><a href="index.php?page=tambahBrg">Tambah</a></h3>
    <table border='1' cellpadding='10'>
        <tr>
            <th>No</th>
            <th>Nama Barang</th>
            <th>Kode Barang</th>
            <th>Stok</th>
            <th>Kategori</th>
            <th>Kondisi</th>
            <th>Aksi</th>
        </tr>
        <?php while ($data = mysqli_fetch_array($query)) : ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $data['nama_barang']; ?></td>
                <td><?= $data['kode_barang']; ?></td>
                <td><?= $data['stok'] ?></td>
                <td><?= $data['id_kategori'] ?></td>
                <td><?= $data['kondisi'] ?></td>
                <td>
                    <a href="index.php?page=editBrg&id_barang=<?= $data['id_barang']; ?>">Update</a>
                    <a href="index.php?page=hapusBrg&id_barang=<?= $data['id_barang']; ?>" onclick="return confirm('Apakah Anda Yakin??')">Hapus</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</body>

</html>
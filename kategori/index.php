<?php
include 'koneksi.php';
$query = mysqli_query($koneksi, "SELECT * FROM kategori");
$no = 1;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabel Data kategori</title>
    <style>
        table {
            border-collapse: collapse;
            text-align: center;
            margin: auto;
            width: 80%;
            text-decoration: none;
        }

        tr:hover {
            color: gray;
        }

        th {
            background-color: orange;
        }

        .btn {
            padding: 6px 12px;
            text-align: center;
        }

        .btn-success {
            background-color: green;
        }

        .btn-danger {
            background-color: red;
        }
    </style>
</head>

<body>
    <h3><a href="index.php?page=tambahCat" class="tambah">Tambah Kategori</a></h3>
    <table border="1" cellpadding="10" class="table table-stripped">
        <tr>
            <th>NO</th>
            <th>Nama Kategori</th>
            <th>Deskripsi</th>
            <th>Aksi</th>
        </tr>
        <?php while ($data = mysqli_fetch_array($query)) : ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $data['nama_kategori'] ?></td>
                <td><?= $data['deskripsi'] ?></td>
                <td>
                    <a href="index.php?page=editCat&id_kategori=<?= $data['id_kategori'] ?>" class="btn btn-success">✏️Update</a>
                    <a href="index.php?page=hapusCat&id_kategori=<?= $data['id_kategori'] ?>" onclick="return confirm('Apakah Anda Yakin??')" class="btn btn-danger">🗑️Hapus</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</body>

</html>
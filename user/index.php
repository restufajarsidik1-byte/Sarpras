<?php
include 'koneksi.php';

$query = mysqli_query($koneksi, "SELECT * FROM user WHERE id_user");
$no = 1;

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabel Data User</title>
    <style>
        table {
            border-collapse: collapse;
            margin: auto;
            width: 80%;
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
    <h1 style="text-align: center;">Data Tabel User</h1>
    <h3><a href="index.php?page=tambah">Tambah</a></h3>
    <table class="table table-stripped" border="1" cellpadding="10" cellspacing="">
        <tr>
            <th>No</th>
            <th>Nama Lengkap</th>
            <th>Username</th>
            <th>Email</th>
            <th>Password</th>
            <th>No Telepon</th>
            <th>Aksi</th>
        </tr>
        <?php while ($data = mysqli_fetch_array($query)) : ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $data['nama_lengkap'] ?></td>
                <td><?= $data['username'] ?></td>
                <td><?= $data['email'] ?></td>
                <td><?= $data['password'] ?></td>
                <td><?= $data['no_telepon'] ?></td>
                <td>
                    <a href="index.php?page=edit&id_user=<?= $data['id_user'] ?>">✏️Update</a>
                    <a href="index.php?page=hapus&id_user=<?= $data['id_user'] ?>" onclick="return confirm('Apakah Anda Yakin data ini akan dihapus?')">🗑️Hapus</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</body>

</html>
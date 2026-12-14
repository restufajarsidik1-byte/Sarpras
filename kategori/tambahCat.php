<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id_kategori'];
    $nama = $_POST['nama_kategori'];
    $desc = $_POST['deskripsi'];

    $query = mysqli_query($koneksi, "INSERT INTO kategori(nama_kategori,deskripsi) VALUES('$nama','$desc');");
    if ($query) {
        echo "<script>alert('Data Berhasil Di tambahkan');window.location='index.php?page=kategori';</script>";
    } else {
        echo "<script>alert('Data Gagal Di tambahkan');window.location='index.php?page=kategori';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Kategori</title>
</head>

<body>
    <form method="post">
        <label for="nama_kategori">Nama Kategori: </label>
        <input type="text" name="nama_kategori" id="nama_kategori" required>
        <br>
        <label for="deskripsi">Deskripsi: </label>
        <input type="text" name="deskripsi" id="deskripsi" required>
        <br>
        <input type="submit" value="submit">
    </form>
</body>

</html>
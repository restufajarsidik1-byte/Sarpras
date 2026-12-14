<?php
include 'koneksi.php';

$id = isset($_GET['id_kategori']) ? $_GET['id_kategori'] : null;
$data = null;

if ($id) {
    $query = mysqli_query($koneksi, "SELECT * FROM kategori WHERE id_kategori='$id'");
    $data = mysqli_fetch_array($query); 
    if (!$data) {
        echo "<script>alert('Data Kategori Tidak Ditemukan');window.location='index.php?page=kategori';</script>";
        exit();
    }
} else {
    echo "<script>alert('ID kategori tidak ditemukan');window.location='index.php?page=kategori';</script>";
    exit();
}

if (isset($_POST['update'])) {
    $id = $_POST['id_kategori'];
    $nama = $_POST['nama_kategori'];
    $desc = $_POST['deskripsi'];

    $query = mysqli_query($koneksi, "UPDATE kategori SET nama_kategori='$nama', deskripsi='$desc' WHERE id_kategori='$id'");
    if ($query) {
        echo "<script>alert('Data Berhasil Diupdate');window.location='index.php?page=kategori';</script>";
    } else {
        echo "<script>alert('Data Gagal Diupdate');window.location='index.php?page=kategori';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Data Tabel Kategori</title>
</head>

<body>
    <h2>Update Kategori</h2>
    <form method="post">
        <!-- Hidden field to store the ID -->
        <input type="hidden" name="id_kategori" value="<?= $data['id_kategori'] ?>">

        <label for="nama_kategori">Nama Kategori: </label>
        <input type="text" name="nama_kategori" id="nama_kategori" value="<?= $data['nama_kategori'] ?>" required>
        <br>

        <label for="deskripsi">Deskripsi: </label>
        <input type="text" name="deskripsi" id="deskripsi" value="<?= $data['deskripsi'] ?>" required>
        <br>

        <input type="submit" name="update" value="Update">
    </form>
</body>

</html>
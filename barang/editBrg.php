<?php
include 'koneksi.php';

$id = isset($_GET['id_barang']) ? $_GET['id_barang'] : null;
$data = null;

if ($id) {
    $query = mysqli_query($koneksi, "SELECT * FROM barang WHERE id_barang='$id'");
    $data = mysqli_fetch_array($query);
    if (!$data) {
        echo "<script>alert('Data Kategori Tidak Ditemukan');window.location='index.php?page=barang';</script>";
        exit();
    }
} else {
    echo "<script>alert('ID kategori tidak ditemukan');window.location='index.php?page=barang';</script>";
    exit();
}

if (isset($_POST['update'])) {
    $id = $_POST['id_barang'];
    $nama = $_POST['nama_barang'];
    $kode = $_POST['kode_barang'];
    $stok = $_POST['stok'];
    $id2 = $_POST['id_kategori'];
    $kondisi = $_POST['kondisi'];

    $query = mysqli_query($koneksi, "UPDATE `barang` SET nama_barang='$nama', kode_barang = '$kode', stok='$stok', id_kategori='$id2', kondisi= '$kondisi' WHERE id_barang='$id'");
    if ($query) {
        echo "<script>alert('Data Berhasil Diupdate');window.location='index.php?page=barang';</script>";
    } else {
        echo "<script>alert('Data Gagal Diupdate');window.location='index.php?page=barang';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Data Barang</title>
</head>

<body>
    <form method="post">
        <input type="hidden" name="id_barang" value="<?= $data['id_barang'] ?>">

        <label for="nama_barang">Nama Barang: </label>
        <input type="text" name="nama_barang" value="<?= $data['nama_barang'] ?>" required>
        <br>
        <label for="kode_barang">Kode Barang: </label>
        <input type="text" name="kode_barang" value="<?= $data['kode_barang'] ?>" required>
        <br>
        <label for="stok">Stok: </label>
        <input type="number" name="stok" value="<?= $data['stok'] ?>" required>
        <br>
        <label for="id_kategori">Kategori</label>
        <input type="number" name="id_kategori" value="<?= $data['id_kategori']; ?>">
        <br>
        <label for="kondisi">Kondisi:</label>
        <select name="kondisi" required>
            <option value="">-- Pilih Kondisi --</option>
            <option value="Baik" <?= ($data['kondisi'] == 'Baik') ?>>Baik</option>
            <option value="Rusak Ringan" <?= ($data['kondisi'] == 'Rusak Ringan') ?>>Rusak Ringan</option>
            <option value="Rusak Berat" <?= ($data['kondisi'] == 'Rusak Berat') ?>>Rusak Berat</option>
        </select>
        <br>
        <input type="submit" name="update" value="update">
    </form>
</body>

</html>
<?php
include 'koneksi.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama_barang'];
    $kode = $_POST['kode_barang'];
    $stok = $_POST['stok'];
    $id2 = $_POST['id_kategori'];
    $kondisi = $_POST['kondisi'];

    $query = mysqli_query($koneksi, "INSERT INTO barang(nama_barang,kode_barang,stok,id_kategori,kondisi) VALUES('$nama','$kode','$stok','$id2','$kondisi');");
    if ($query) {
        echo "<script>alert('Data Berhasil Di Ditambahkan');window.location='index.php?page=barang'</script>";
    } else {
        echo "<script>alert('Data Gagal Di Ditambahkan');window.location='index.php?page=barang'</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Barang</title>
</head>

<body>
    <form method="post">
        <label for="nama_barang">Nama Barang: </label>
        <input type="text" name="nama_barang" required>
        <br>
        <label for="kode_barang">Kode Barang</label>
        <input type="text" name="kode_barang" required>
        <br>
        <label for="stok">STOK: </label>
        <input type="number" name="stok" required>
        <br>
        <label for="id_kategori">Kategori</label>
        <input type="number" name="id_kategori">
        <br>
        <label for="kondisi">Kondisi</label>
        <select name="kondisi" id="kondisi" required>
            <option value="baik">Baik</option>
            <option value="Rusak Ringan">Rusak Ringan</option>
            <option value="Rusak Berat">Baik</option>
        </select>
        <br>
        <input type="submit" value="Kirim">
    </form>
</body>

</html>
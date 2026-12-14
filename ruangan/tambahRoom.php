<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama_ruangan'];
    $kode = $_POST['kode_ruangan'];
    $jenis = $_POST['jenis_ruangan'];
    $lokasi = $_POST['lokasi'];
    $kapasitas = $_POST['kapasitas'];
    $kondisi = $_POST['kondisi'];

    $query = mysqli_query($koneksi, "INSERT INTO ruangan(nama_ruangan,kode_ruangan,jenis_ruangan,lokasi,kapasitas,kondisi) VALUES('$nama','$kode','$jenis','$lokasi','$kapasitas','$kondisi');");
    if ($query) {
        echo "<script>alert('Data Berhasil Di Tambah');window.location='index.php?page=ruangan';</script>";
    } else {
        echo "<script>alert('Data Gagal Di Tambah');window.location='index.php?page=ruangan';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Ruangan</title>
</head>

<body>
    <form method="post">
        <label for="nama_ruangan">Nama Ruangan: </label>
        <input type="text" name="nama_ruangan" required>
        <br>
        <label for="kode_ruangan">Kode Ruangan: </label>
        <input type="number" name="kode_ruangan" required>
        <br>
        <label for="jenis_ruangan">Jenis Ruangan:</label>
        <select name="jenis_ruangan" id="jenis_ruangan" required>
            <option value="">-- Pilih Jenis Ruangan --</option>
            <option value="Kelas">Kelas</option>
            <option value="Lab">Lab</option>
            <option value="kantor">Kantor</option>
            <option value="aula">aula</option>
            <option value="Perpustakaan">Perpustakaan</option>
        </select>
        <br>
        <label for="lokasi">Lokasi: </label>
        <input type="text" name="lokasi" required>
        <br>
        <label for="Kapasitas">Kapasitas</label>
        <input type="number" name="kapasitas" required>
        <br>
        <label for="kondisi"></label>
        <select name="kondisi" id="kondisi" required>
            <option value="">-- Plih Kondisi --</option>
            <option value="Baik">Baik</option>
            <option value="Rusak ringan">Rusak Ringan</option>
            <option value="Rusak berat">Rusak Berat</option>
        </select>
        <input type="submit" value="Submit">
    </form>
</body>

</html>
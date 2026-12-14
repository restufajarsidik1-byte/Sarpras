<?php
    // Memanggil koneksi
    include "koneksi.php";

    // Cek apakah form sudah di submit
    if(isset($_POST['submit'])) {
        // Terima data dari form
        $kode_ruangan  = $_POST('kode_ruangan');
        $nama_ruangan  = $_POST('nama_ruangan');
        $jenis_ruangan = $_POST('jenis_ruangan');
        $lokasi        = $_POST('lokasi');
        $kapasitas     = $_POST('kapasitas');
        $kondisi       = $_POST('kondisi');
        
        // Menambah data ke database
        $query=mysqli_query($koneksi, "INSERT INTO ruangan (kode_ruangan, nama_ruangan, jenis_ruangan, lokasi, kapasitas, kondisi ) VALUES ('$kode_ruangan', '$nama_ruangan', '$jenis_ruangan', '$lokasi', '$kapasitas', '$kondisi' )");

        if($query) {
        echo "<script>alert('Data berhasil di tambahkan'); window.Location='index.php';</script>";
    } else {
        echo "<script>alert('Data gagal di tambahkan');</script>";
    }
    }
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah data</title>
</head>
<body>
    <h2>Tambah Data</h2>

    <form method="POST">
        <table>
            <tr>
                <td>Kode ruangan</td>
                <td>:</td>
                <td><input type="kode_ruangan" name="kode_ruangan" required></td>
            </tr>
            <tr>
                <td>Nama ruangan</td>
                <td>:</td>
                <td><input type="nama_ruangan" name="nama_ruangan" required></td>
            </tr>
            <tr>
                <td>Jenis ruangan</td>
                <td>:</td>
                <td><input type="jenis_ruangan" name="jenis_ruangan" required></td>
            </tr>
            <tr>
                <td>Lokasi</td>
                <td>:</td>
                <td><input type="lokasi" name="lokasi" required></td>
            </tr>
            <tr>
                <td>Kapasitas</td>
                <td>:</td>
                <td><input type="kapasitas" name="kapasitas" required></td>
            </tr>
            <tr>
                <td>Kondisi</td>
                <td>:</td>
                <td><input type="kondisi" name="kondisi" required></td>
            </tr>
            <tr>
                <td><input type="submit" name="submit" value="Tambah"></td>
            </tr>
        </table>
    </form>
</body>
</html> 
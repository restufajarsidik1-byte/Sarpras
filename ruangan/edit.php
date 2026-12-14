<?php
    // Memanggil koneksi
    include "koneksi.php";

    // Terima data ruangan
    $id_ruangan =$_GET['id_ruangan'];

    // Ambil data dari ruangan berdasarkan id
    $query =mysqli_query($koneksi, "SELECT * FROM ruangan WHERE id_ruangan=$id_ruangan");
    $data =mysqli_fetch_array($query);
    
    // Cek apakah form sudah di submit
    if(isset($_POST['update'])) {
        $kode_ruangan  = $_POST['kode_ruangan'];
        $nama_ruangan  = $_POST['nama_ruangan'];
        $jenis_ruangan = $_POST['jenis_ruangan'];
        $lokasi        = $_POST['lokasi'];
        $kapasitas     = $_POST['kapasitas'];
        $kondisi       = $_POST['kondisi'];

        // Update data dari database
        $query =mysqli_query($koneksi,"UPDATE ruangan SET kode_ruangan='$kode_ruangan', nama_ruangan='$nama_ruangan', jenis_ruangan='$jenis_ruangan', lokasi='$lokasi', kapasitas='$kapasitas', kondisi='$kondisi' WHERE id_ruangan=$id_ruangan");

        if ($query) {
        echo "<script>alert('Data berhasil di update');window.location='index.php';</script>";
    } else {
        echo "<script>alert('Data gagal di update')</script>";
    }
    }
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit data ruangan</title>
</head>
<body>
    <h2>Edit data ruangan</h2>

    <form method="POST">
        <table>
            <tr>
                <td>Kode ruangan</td>
                <td>:</td>
                <td><input type="kode_ruangan" name="kode_ruangan" value="<?php echo $data['kode_ruangan'];?>" required></td>
            </tr>
            <tr>
                <td>Nama ruangan</td>
                <td>:</td>
                <td><input type="nama_ruangan" name="nama_ruangan" value="<?php echo $data['nama_ruangan'];?>" required></td>
            </tr>
            <tr>
                <td>Jenis ruangan</td>
                <td>:</td>
                <td><input type="jenis_ruangan" name="jenis_ruangan" value="<?php echo $data['jenis_ruangan'];?>" required></td>
            </tr>
            <tr>
                <td>Lokasi</td>
                <td>:</td>
                <td><input type="lokasi" name="lokasi" value="<?php echo $data['lokasi'];?>" required></td>
            </tr>
            <tr>
                <td>Kapasitas</td>
                <td>:</td>
                <td><input type="kapasitas" name="kapasitas" value="<?php echo $data['kapasitas'];?>" required></td>
            </tr>
            <tr>
                <td>Kondisi</td>
                <td>:</td>
                <td><input type="kondisi" name="kondisi" value="<?php echo $data['kondisi'];?>" required></td>
            </tr>
            <tr>
                <td><input type="submit" name="update" value="Update">
                <a href="index.php">Kembali</a>
            </td>
            </tr>
        </table>
    </form>
</body>
</html> 
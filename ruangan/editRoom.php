<?php
include 'koneksi.php';

$id_ruangan = isset($_GET['id_ruangan']) ? $_GET['id_ruangan'] : null;
$data = null;

if ($id_ruangan) {
    $query = mysqli_query($koneksi, "SELECT * FROM ruangan WHERE id_ruangan='$id_ruangan'");
    $data = mysqli_fetch_array($query);

    if (!$data) {
        echo "<script>alert('Data ruangan tidak ditemukan'); window.location='index.php?page=ruangan';</script>";
        exit;
    }
} else {
    echo "<script>alert('ID ruangan tidak ditemukan'); window.location='index.php?page=ruangan';</script>";
    exit;
}

// Handle form submission
if (isset($_POST['Update'])) {
    $id_ruangan = $_POST['id_ruangan'];
    $nama = $_POST['nama_ruangan'];
    $kode = $_POST['kode_ruangan'];
    $jenis = $_POST['jenis_ruangan'];
    $lokasi = $_POST['lokasi'];
    $kapasitas = $_POST['kapasitas'];
    $kondisi = $_POST['kondisi'];

    $query = mysqli_query($koneksi, "UPDATE ruangan SET 
        nama_ruangan='$nama',
        kode_ruangan='$kode',
        jenis_ruangan='$jenis',
        lokasi='$lokasi',
        kapasitas='$kapasitas',
        kondisi='$kondisi'
        WHERE id_ruangan='$id_ruangan'");

    if ($query) {
        echo "<script>alert('Data berhasil diupdate'); window.location='index.php?page=ruangan';</script>";
        exit;
    } else {
        echo "<script>alert('Update gagal: " . mysqli_error($koneksi) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Data Ruangan</title>
</head>

<body>
    <h2>Edit Data Ruangan</h2>
    <form method="post">
        <!-- Hidden input for ID -->
        <input type="hidden" name="id_ruangan" value="<?= $data['id_ruangan'] ?>">

        <label for="nama_ruangan">Nama Ruangan:</label>
        <input type="text" name="nama_ruangan" value="<?= htmlspecialchars($data['nama_ruangan']) ?>" required>
        <br>

        <label for="kode_ruangan">Kode Ruangan:</label>
        <input type="text" name="kode_ruangan" value="<?= htmlspecialchars($data['kode_ruangan']) ?>" required>
        <br>

        <label for="jenis_ruangan">Jenis Ruangan:</label>
        <select name="jenis_ruangan" required>
            <option value="">-- Pilih Jenis Ruangan --</option>
            <option value="Kelas" <?= ($data['jenis_ruangan'] == 'Kelas') ?>>Kelas</option>
            <option value="Lab" <?= ($data['jenis_ruangan'] == 'Lab') ?>>Lab</option>
            <option value="Kantor" <?= ($data['jenis_ruangan'] == 'Kantor') ?>>Kantor</option>
            <option value="Aula" <?= ($data['jenis_ruangan'] == 'Aula') ?>>Aula</option>
            <option value="Perpustakaan" <?= ($data['jenis_ruangan'] == 'Perpustakaan') ?>>Perpustakaan</option>
        </select>
        <br>

        <label for="lokasi">Lokasi:</label>
        <input type="text" name="lokasi" value="<?= htmlspecialchars($data['lokasi']) ?>" required>
        <br>

        <label for="kapasitas">Kapasitas:</label>
        <input type="number" name="kapasitas" value="<?= htmlspecialchars($data['kapasitas']) ?>" required>
        <br>

        <label for="kondisi">Kondisi:</label>
        <select name="kondisi" required>
            <option value="">-- Pilih Kondisi --</option>
            <option value="Baik" <?= ($data['kondisi'] == 'Baik') ?>>Baik</option>
            <option value="Rusak ringan" <?= ($data['kondisi'] == 'Rusak ringan') ?>>Rusak Ringan</option>
            <option value="Rusak berat" <?= ($data['kondisi'] == 'Rusak berat') ?>>Rusak Berat</option>
        </select>
        <br><br>

        <input type="submit" name="Update" value="Update">
    </form>
</body>

</html>
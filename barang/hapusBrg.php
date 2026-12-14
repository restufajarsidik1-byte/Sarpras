<?php
include 'koneksi.php';
$id = $_GET['id_barang'];
$query = mysqli_query($koneksi, "DELETE FROM barang WHERE id_barang='$id'");
if ($query) {
    echo "<script>alert('Data Sudah Di hapus');window.location='index.php?page=barang';</script>";
} else {
    echo "<script>alert('Data Gagal Di Hapus');window.location='index.php?page=barang'</script>";
}
?>
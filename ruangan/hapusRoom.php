<?php
include '../koneksi.php';
$id_ruangan = $_GET['id_ruangan'];
$query = mysqli_query($koneksi, "DELETE FROM ruangan WHERE id_ruangan='$id_ruangan'");
if ($query) {
    echo "<script>alert('Berhasil Dihapus');window.location='index.php?page=ruangan'</script>";
} else {
    echo "<script>alert('Gagal Dihapus');window.location='index.php?page=ruangan'</script>";
}

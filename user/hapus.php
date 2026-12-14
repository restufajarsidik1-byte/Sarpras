<?php
include '../koneksi.php';
$id_user = $_GET['id_user'];
$query = mysqli_query($koneksi, "DELETE FROM user WHERE id_user='$id_user'");
if ($query) {
    echo "<script>alert('Berhasil Dihapus');window.location='index.php?page=user'</script>";
} else {
    echo "<script>alert('Gagal Dihapus');window.location='index.php?page=user'</script>";
}

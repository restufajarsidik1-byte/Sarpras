<?php
include 'koneksi.php';
$id = $_GET['id_kategori'];
$query = mysqli_query($koneksi, "DELETE FROM kategori WHERE id_kategori='$id'");
if ($query) {
    echo "<script>alert('Data Berhasil Di Hapus');window.location='index.php?page=kategori';</script>";
} else {
    echo "<script>alert('Data Gagal Di Hapus');window.location='index.php?page=kategori';</script>";
}


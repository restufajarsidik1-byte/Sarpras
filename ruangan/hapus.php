<?php
    // Memanggil koneksi
    include "koneksi.php";

    // Terima data dari id ruangan
    $id_ruangan = $_GET["id_ruangan"];

    // Menghapus data dari database
    $query = mysqli_query($koneksi, "DELETE FROM ruangan WHERE id_ruangan=$id_ruangan");

    // Mengarahkan ke index lagi
    echo "<script>alert('Data sudah terhapus');window.location='index.php';</script>;";
<?php
    date_default_timezone_set("Asia/Jakarta");

    // Insialisasi variabel
    $host = "localhost";
    $username = "root";
    $password = "";
    $nama_db = "db_sarpras";

    // Koneksi PHP dan MYSQL
    $koneksi = mysqli_connect($host, $username, $password, $nama_db);
?>
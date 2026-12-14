<?php

$koneksi = mysqli_connect('localhost', 'root', '', 'db_sarprasrpl2');

if (!$koneksi) {
    echo "Koneksi Gagal";
}

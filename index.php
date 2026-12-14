<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit();
}

$allowed_pages = [
    'home' => 'home.php',
    'user' => 'user/index.php',
    'tambah' => 'user/tambah.php',
    'edit' => 'user/edit.php',
    'hapus' => 'user/hapus.php',
    'ruangan' => 'ruangan/index.php',
    'tambahRoom' => 'ruangan/tambahRoom.php',
    'editRoom' => 'ruangan/editRoom.php',
    'hapusRoom' => 'ruangan/hapusRoom.php',
    'kategori' => 'kategori/index.php',
    'tambahCat' => 'kategori/tambahCat.php',
    'editCat' => 'kategori/editCat.php',
    'hapusCat' => 'kategori/hapusCat.php',
    'barang' => 'barang/index.php',
    'tambahBrg' => 'barang/tambahBrg.php',
    'editBrg' => 'barang/editBrg.php',
    'hapusBrg' => 'barang/hapusBrg.php'
];

$page = isset($_GET['page']) ? $_GET['page'] : 'home';

if (!array_key_exists($page, $allowed_pages)) {
    $page = 'home';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        .navbar a:visited {
            color: blue;
        }

        .navbar a:hover {
            color: blue;
        }

        h2 {
            font-weight: normal;
        }
    </style>
</head>

<body>
    <h2>Selamat Datang <u><?php echo $_SESSION['nama_lengkap']; ?></u></h2>

    <p class="navbar">
        | <a href="index.php?page=home">Home</a> |
        <a href="index.php?page=user">User</a> |
        <a href="index.php?page=ruangan">Ruangan</a> |
        <a href="index.php?page=kategori">Kategori</a> |
        <a href="index.php?page=barang">Barang</a> |
        <a href="logout.php">Logout</a> |
    </p>
    <hr>
    <?php include $allowed_pages[$page]; ?>

</body>

</html>
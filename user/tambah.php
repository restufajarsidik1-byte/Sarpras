<?php
include 'koneksi.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_lengkap = $_POST['nama_lengkap'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $no_telepon = $_POST['no_telepon'];

    $query = mysqli_query($koneksi, "INSERT INTO user(nama_lengkap,username,email,password,no_telepon) VALUES('$nama_lengkap','$username','$email','$password','$no_telepon');");
    if ($query) {
        echo "<script>alert('Data Berhasil Di Tambahkan✅');window.location='index.php?page=user';</script>";
    } else {
        echo "<script>alert('Data Berhasil Di Tambahkan❌');window.location='index.php?page=user';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data User</title>
</head>

<body>
    <form method="post">
        <label for="nama_lengkap">Nama Lengkap: </label>
        <input type="text" name="nama_lengkap" required>
        <br>
        <label for="username">Username: </label>
        <input type="text" name="username" required>
        <br>
        <label for="email">Email: </label>
        <input type="email" name="email" required>
        <br>
        <label for="password">Password: </label>
        <input type="password" name="password" required>
        <br>
        <label for="no_telepon">NO Telepon: </label>
        <input type="number" name="no_telepon" required>
        <br>
        <input type="submit" value="submit">
        <br>
    </form>
</body>

</html>
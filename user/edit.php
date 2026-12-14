<?php
include 'koneksi.php';

$id_user = isset($_GET['id_user']) ? $_GET['id_user'] : null;
$data = null;

if ($id_user) {
    $query = mysqli_query($koneksi, "SELECT * FROM user WHERE id_user='$id_user'");
    $data = mysqli_fetch_array($query);

    if (!$data) {
        echo "<script>alert('User tidak ditemukan');window.location='../index.php'</script>";
        exit;
    }
} else {
    echo "<script>alert('ID User tidak ditemukan');window.location='../index.php'</script>";
    exit;
}

if (isset($_POST['Update'])) {
    $id_user = $_POST['id_pelanggan'];
    $nama_lengkap = $_POST['nama_lengkap'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $no_telepon = $_POST['no_telepon'];

    $query = mysqli_query($koneksi, "UPDATE `user` SET 
        `nama_lengkap`='$nama_lengkap',
        `username`='$username',
        `email`='$email',
        `password`='$password',
        `no_telepon`='$no_telepon' 
        WHERE id_user='$id_user'");

    if ($query) {
        echo "<script>alert('Data berhasil diupdate');window.location='index.php?page=user'</script>";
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
    <title>Update data User</title>
</head>

<body>
    <form method="post">
        <!-- Hidden input to pass ID -->
        <input type="hidden" name="id_pelanggan" value="<?= $data['id_user'] ?>">

        <label for="nama_lengkap">Nama Lengkap:</label>
        <input type="text" name="nama_lengkap" value="<?= $data['nama_lengkap'] ?>" required>
        <br>

        <label for="username">Username:</label>
        <input type="text" name="username" value="<?= $data['username'] ?>" required>
        <br>

        <label for="email">Email:</label>
        <input type="email" name="email" value="<?= $data['email'] ?>" required>
        <br>

        <label for="password">Password:</label>
        <input type="password" name="password" value="<?= $data['password'] ?>" required>
        <br>

        <label for="no_telepon">No Telepon:</label>
        <input type="number" name="no_telepon" value="<?= $data['no_telepon'] ?>" required>
        <br>

        <input type="submit" name="Update" value="Submit">
    </form>
</body>

</html>
<?php
session_start();
include 'koneksi.php';

if (isset($_SESSION['id_user'])) {
    header("Location: dashboard.php");
}
if (isset($_POST['submit'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = mysqli_query($koneksi, "SELECT * FROM user WHERE email='$email' AND password='$password'");

    if (mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_array($query);
        $_SESSION['id_user'] = $data['id_user'];
        $_SESSION['email'] = $data['email'];
        $_SESSION['nama_lengkap'] = $data['nama_lengkap'];

        header("Location:index.php");
        exit();
    } else {
        echo "<script>alert('Anda gagal login, Harap Coba Lagi');</script>";
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>

<body>
    <form method="post">
        <label for="email">Email: </label>
        <input type="email" name="email" placeholder="Silahkan Masukkan Email Anda" required>
        <br>
        <label for="password">Password: </label>
        <input type="password" name="password" id="password" placeholder="Masukkan Password Anda" required>
        <br>
        <input type="submit" name="submit" value="Submit">
    </form>
</body>

</html>
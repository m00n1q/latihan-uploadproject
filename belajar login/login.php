<?php
session_start();
include 'koneksi.php';
//loginmu slh kabeh -_-
if (isset($_POST['login'])) {
    $Username = $_POST['Username'];
    $Password = $_POST['Password'];

    $query = "SELECT * FROM user WHERE username='$Username'";
    $result = mysqli_query($koneksi, $query);

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        if (password_verify($Password, $row['password'])) {
            $_SESSION['Username'] = $row['username'];
            header("Location: home.php"); // <-- change this to your actual page
            exit();
        } else {
            echo "Password salah.";
        }
    } else {
        echo "Username tidak ditemukan.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link rel="stylesheet" href="logen.css">
</head>
<body class="container">
    <form action="" method="post">
    <div class="container">
        <label for="Username"><b>Username</b></label>
        <input type="text" placeholder="Enter Username" name="Username" required>
        <label for="Password"><b>Password</b></label>
        <input type="password" placeholder="Enter Password" name="Password" required>
        <label for="nama_lengkap"><b>Masukkan nama lengkap</b></label>
        <input type="text" placeholder="Enter Nama lengkap" name="NAMA_LENGKAP  " id="nama_lengkap" required>
        <button type="submit" name="login">Login</button>
    </div>
    <div class="container" style="background-color:white">
        <span>Haven't Register? <a href="registrasi.php">Register Here</a></span>
    </div>
    </form>
</body>
</html>
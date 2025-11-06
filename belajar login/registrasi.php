<?php
//area php/logic(backend)
include 'koneksi.php';
// cek apakah form telah disubmit

if(isset($_POST['Registrasi'])){ //postnya diisi nama button
    // ambil data dari form
    $username = $_POST['username'];
    $nama = $_POST['nama_lengkap'];
    $Password = password_hash($_POST['password'], PASSWORD_DEFAULT);//enkripsi password

    //simpan data ke database
    $query = "INSERT INTO user (username,password, nama_lengkap) VALUES('$username', '$Password', '$nama')";
    //eksekusi query
    $result = mysqli_query($koneksi, $query);

    //cek apakah query berhasil
    if($result){
        //redirect ke halaman login setelah registrasi berhasil
        echo "<script>alert('registrasi berhaasil silahkan login');
        window.location.href='login.php';</script>";
    } else{
        //tampilkan pesan error jika registrasi gagal
        echo "Registrasi gagal. Silahkan coba lagi.";}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="logen.css">
</head>
<body>
    <form action="" method="post">
        <div class="container">
            <h1>registrasi</h1>
            <p>Please fill in this form to create an account.</p>
            <hr>

            <label for="username"><b>Username</b></label>
            <input type="text" placeholder="Enter Username" name="username" id="username" required>
            <br>
            <label for="password"><b>Password</b></label>
            <input type="Password" placeholder="Enter Password" name="password" id="password" required>
            <br>
            <label for="nama_lengkap"><b>Nama lengkap</b></label>
            <input type="text" placeholder="Enter Nama lengkap" name="nama_lengkap" id="nama_lengkap" required>
            <button type="submit" name="Registrasi">Registrasi</button>
        </div>
        <div>
            <p>Already have an account? <a href="login.php">Log in</a>.</p>
        </div>
    </form>
</body>
</html>
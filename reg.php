<?php
include 'koneksi.php';

if (isset($_POST['register'])) {
  $nama = $_POST['nama'];
  $email = $_POST['email'];
  $username = $_POST['username'];
  $password = $_POST['password'];

  $query = mysqli_query($koneksi, "INSERT INTO user VALUES (NULL,'$nama', '$email', '$username', '$password')");

  header("location: log.php");
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <title>Registrasi</title>
  <link rel="stylesheet" href="style.css" />
</head>

<body>
  <div class="wrapper">
    <form method="post">
      <h1>Registrasi</h1>

      <div class="input-box">
        <input type="text" name="nama" placeholder="Nama Lengkap" />
      </div>

      <div class="input-box">
        <input type="email" name="email" placeholder="Email" />
      </div>

      <div class="input-box">
        <input type="text" name="username" placeholder="Username" />
      </div>

      <div class="input-box">
        <input type="password" name="password" placeholder="Password" />
      </div>

      <button class="btn" name="register">Daftar</button>

      <div class="login-link">
        <p>Sudah punya akun? <a href="log.php">Masuk</a></p>
      </div>
    </form>
  </div>
</body>

</html>
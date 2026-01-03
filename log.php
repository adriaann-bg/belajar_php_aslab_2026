<?php
session_start();
include "koneksi.php";

if (isset($_POST['login'])) {
  $username = $_POST['username'];
  $password = $_POST['password'];

  $query = mysqli_query($koneksi, "SELECT * FROM user WHERE username= '$username' AND password= '$password'");

  if (mysqli_num_rows($query) > 0) {
    $user = mysqli_fetch_assoc($query);

    $_SESSION['login'] = true;

    header("location: beranda.php");
  } else {
    echo "Username atau password salah!";
  }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <title>Login</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <div class="wrapper">
    <form method="POST">
      <h1>Login</h1>

      <div class="input-box">
        <input type="text" name="username" placeholder="Username" />
      </div>

      <div class="input-box">
        <input type="password" name="password" placeholder="Password" />
      </div>

      <button class="btn" name="login">Masuk</button>

      <div class="register-link">
        <p>Belum punya akun? <a href="reg.php">Daftar</a></p>
      </div>
    </form>
  </div>
</body>

</html>
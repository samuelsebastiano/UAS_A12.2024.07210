<?php
include "config.php";

if(isset($_POST['register'])){
  $u = mysqli_real_escape_string($conn, $_POST['username']);
  $p = password_hash($_POST['password'], PASSWORD_DEFAULT);

  $cek = mysqli_query($conn, "SELECT * FROM users WHERE username='$u'");
  if(mysqli_num_rows($cek) > 0){
    $error = "Username sudah dipakai";
  }else{
    mysqli_query($conn,"
      INSERT INTO users (username,password,role)
      VALUES ('$u','$p','user')
    ");
    header("Location: login.php?register=success");
    exit;
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Register</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="card antrian-card">
  <h2>Register</h2>

  <form method="post">
    <input name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button name="register">Daftar</button>
  </form>

  <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

  <p class="small">
    Sudah punya akun?
    <a href="login.php">Login</a>
  </p>
</div>

</body>
</html>

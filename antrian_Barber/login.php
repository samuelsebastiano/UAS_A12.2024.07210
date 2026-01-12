<?php
include "config.php";

if(isset($_POST['login'])){
  $u = mysqli_real_escape_string($conn, $_POST['username']);
  $p = $_POST['password'];

  $q = mysqli_query($conn,"SELECT * FROM users WHERE username='$u'");
  $d = mysqli_fetch_assoc($q);

  if($d && password_verify($p,$d['password'])){
    $_SESSION['login'] = true;
    $_SESSION['role']  = $d['role'];
    $_SESSION['user_id'] = $d['id'];

    if($d['role']=='admin'){
      header("Location: ../admin/dashboard.php");
    }else{
      header("Location: ../user/antrian.php");
    }
    exit;
  }else{
    $error = "Username atau password salah";
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Login</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="card antrian-card">
  <img src="https://tse3.mm.bing.net/th/id/OIP.4EiFCBhqDed4SGXXdquR6AHaHa?rs=1&pid=ImgDetMain&o=7&rm=3" class="logo">

  <h2>Login Barber</h2>

  <form method="post">
    <input name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button name="login">Login</button>
  </form>

  <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

  <p class="small">
    Belum punya akun?
    <a href="register.php">Daftar</a>
  </p>
</div>

</body>
</html>

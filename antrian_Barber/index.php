<?php
session_start();
if(isset($_SESSION['login'])){
  if($_SESSION['role']=='admin'){
    header("Location: admin/dashboard.php");
  }else{
    header("Location: user/antrian.php");
  }
  exit;
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Beats Barbershop</title>
  <link rel="stylesheet" href="../style.css">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
  <div class="nav-left">
    <img src="https://tse3.mm.bing.net/th/id/OIP.4EiFCBhqDed4SGXXdquR6AHaHa?rs=1&pid=ImgDetMain&o=7&rm=3" class="nav-logo">
    <span>Beats Barbershop</span>
  </div>
  <div class="nav-right">
    <a href="register.php" class="nav-btn outline">Daftar</a>
  </div>
</nav>

<!-- HERO -->
<section class="hero">
  <div class="hero-text">
    <h1>Antrian Barber<br>Tanpa Ribet ✂️</h1>
    <p>
  Ambil nomor antrian barber secara online.<br>
  Nggak perlu nunggu lama, tinggal datang saat dipanggil.
</p>

    <div class="hero-btn">
      <a href="login.php" class="btn primary">Ambil Antrian</a>
      <a href="#info" class="btn secondary">Lihat Cara Kerja</a>
    </div>
  </div>

  <div class="hero-img">
    <img src="https://tse3.mm.bing.net/th/id/OIP.4EiFCBhqDed4SGXXdquR6AHaHa?rs=1&pid=ImgDetMain&o=7&rm=3">
  </div>
</section>

<!-- INFO -->
<section class="info" id="info">
  <h2>Kenapa Beats Barbershop?</h2>

  <div class="info-grid">
   <div class="info-box">
  <h3>🌐 Online</h3>
  <p>Bisa diakses kapan saja melalui website</p>
</div>
    <div class="info-box">
      <h3>⚡ Cepat</h3>
      <p>Ambil nomor antrian cuma 1 klik</p>
    </div>
    <div class="info-box">
      <h3>🔔 Real-time</h3>
      <p>Status antrian selalu update</p>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer class="footer">
  <p>© <?= date('Y') ?> BeatsBarbershop </p>
</footer>

</body>
</html>

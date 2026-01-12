<?php
session_start();
include "../antrian_barber/config.php";

if(!isset($_SESSION['login']) || $_SESSION['role']!='user'){
  die("Akses ditolak");
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Ambil Antrian</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="card antrian-card">
  <img src="https://tse3.mm.bing.net/th/id/OIP.4EiFCBhqDed4SGXXdquR6AHaHa?rs=1&pid=ImgDetMain&o=7&rm=3" class="logo">
  <h2>Ambil Antrian</h2>

  <form method="post" action="ambil.php">
    <input name="nama" placeholder="Nama Anda" required>
    <button>Ambil Antrian</button>
  </form>

  <!-- LIVE STATUS -->
  <div id="liveStatus"></div>
</div>

<script src="script.js"></script>
</body>
</html>

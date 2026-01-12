<?php
session_start();
include "../antrian_barber/config.php";

if(!isset($_SESSION['login']) || $_SESSION['role']!='admin'){
  die("Akses ditolak");
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Dashboard Admin</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="card wide">
  <h2>Dashboard Antrian Barber</h2>
  <a href="../antrian_barber/logout.php" class="logout">Logout</a>

  <table class="table">
    <thead>
      <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Status</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody id="data">
      <!-- DATA DARI data.php -->
    </tbody>
  </table>
</div>

<script>
function loadData(){
  fetch("data.php")
  .then(res => res.text())
  .then(html => {
    document.getElementById("data").innerHTML = html;
  });
}

setInterval(loadData, 3000);
loadData();
</script>

</body>
</html>

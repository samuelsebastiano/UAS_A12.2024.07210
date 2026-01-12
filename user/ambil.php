<?php
session_start();
include "../antrian_barber/config.php";

if(!isset($_SESSION['login']) || $_SESSION['role']!='user'){
  header("Location: ../login.php");
  exit;
}

$q = mysqli_query($conn,"SELECT MAX(nomor) AS max FROM antrian WHERE tanggal=CURDATE()");
$d = mysqli_fetch_assoc($q);
$no = $d['max'] ? $d['max']+1 : 1;

mysqli_query($conn,"
INSERT INTO antrian (nama,nomor,status,tanggal)
VALUES (
 '{$_POST['nama']}',
 '$no',
 'Menunggu',
 CURDATE()
)
");

$_SESSION['antrian_id'] = mysqli_insert_id($conn);
?>
<!DOCTYPE html>
<html>
<head>
  <title>Antrian Kamu</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="card wide">

  <!-- LIST ANTRIAN -->
  <div class="card wide" style="margin-bottom:20px">
    <h3>📋 Antrian Saat Ini</h3>
    <div id="listAntrian">Loading...</div>

    <p style="margin-top:10px;color:#ffc400">
      ⚠️ Harap menunggu di sekitar barber agar tidak terlewat panggilan
    </p>
  </div>

  <!-- INFO USER -->
  <img src="https://tse3.mm.bing.net/th/id/OIP.4EiFCBhqDed4SGXXdquR6AHaHa?rs=1" class="logo">

  <h2>Antrian Berhasil</h2>
  <p>Nomor Kamu</p>
  <h1><?= $no ?></h1>

  <span class="status menunggu">Menunggu</span>

  <br><br>

  <form action="batal.php" method="post" onsubmit="return confirm('Yakin batal potong?');">
    <button class="btn btn-delete">❌ Batal Potong</button>
  </form>

  <a href="../antrian_barber/logout.php" class="btn logout">Selesai & Keluar</a>

</div>

<div id="notif"></div>

<script>
// ===== NOTIF STATUS =====
let sudahNotif = false;

setInterval(() => {
  fetch("status.php")
    .then(res => res.text())
    .then(status => {
      if(status === "dipanggil" && !sudahNotif){
        sudahNotif = true;
        alert("🚨 ANTRIAN KAMU DIPANGGIL!");
      }
    });
}, 3000);

// ===== LOAD LIST ANTRIAN =====
function loadAntrian(){
  fetch("list_antrian.php")
    .then(res => res.text())
    .then(data => {
      document.getElementById("listAntrian").innerHTML = data;
    });
}

loadAntrian();
setInterval(loadAntrian, 3000);
</script>

</body>
</html>

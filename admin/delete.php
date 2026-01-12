<?php
session_start();
include "../antrian_barber/config.php";

if(!isset($_SESSION['login']) || $_SESSION['role']!='admin'){
  die("Akses ditolak");
}

mysqli_query($conn,"DELETE FROM antrian WHERE id='$_GET[id]'");
header("location: dashboard.php");
?>
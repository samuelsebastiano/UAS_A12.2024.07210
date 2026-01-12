<<?php
session_start();
include "../antrian_barber/config.php";

if(!isset($_SESSION['login']) || $_SESSION['role'] != 'admin'){
  die("Akses ditolak");
}

mysqli_query($conn,"UPDATE antrian SET status='$_GET[s]' WHERE id='$_GET[id]'");
header("Location: dashboard.php");

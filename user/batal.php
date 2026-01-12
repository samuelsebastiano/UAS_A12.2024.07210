<?php
session_start();
include "../antrian_barber/config.php";

$id = $_SESSION['antrian_id'] ?? 0;

if($id){
  mysqli_query($conn,"DELETE FROM antrian WHERE id='$id'");
}

unset($_SESSION['antrian_id']);
header("Location: ../login.php");
exit;

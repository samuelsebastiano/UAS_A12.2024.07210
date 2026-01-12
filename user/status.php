<?php
session_start();
include "../antrian_barber/config.php";

$id = $_SESSION['antrian_id'] ?? 0;

$q = mysqli_query($conn,"SELECT status FROM antrian WHERE id='$id'");
$d = mysqli_fetch_assoc($q);

echo $d['status'] ?? '';

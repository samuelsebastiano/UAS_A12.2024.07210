<?php
include "../antrian_barber/config.php";

if(!isset($_SESSION['login']) || $_SESSION['role']!='admin'){
  exit;
}

$q = mysqli_query($conn,"
  SELECT * FROM antrian 
  WHERE tanggal = CURDATE()
  ORDER BY nomor ASC
");

while($a = mysqli_fetch_assoc($q)){
  $class = 'menunggu';
  if($a['status']=='Dipanggil') $class='dipanggil';
  if($a['status']=='Selesai') $class='selesai';

  echo "
  <tr>
    <td>{$a['nomor']}</td>
    <td>{$a['nama']}</td>
    <td><span class='status $class'>{$a['status']}</span></td>
    <td>
      <a href='update.php?id={$a['id']}&s=Dipanggil' class='btn blue'>Panggil</a>
      <a href='update.php?id={$a['id']}&s=Selesai' class='btn green'>Selesai</a>
      <a href='delete.php?id={$a['id']}' class='btn red'>Hapus</a>
    </td>
  </tr>";
}

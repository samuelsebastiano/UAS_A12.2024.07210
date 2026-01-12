<?php
include "../antrian_barber/config.php";

$q = mysqli_query($conn,"
SELECT nomor, nama, status
FROM antrian
WHERE tanggal = CURDATE()
ORDER BY nomor ASC
");

echo "<table class='table'>";
echo "<tr><th>No</th><th>Nama</th><th>Status</th></tr>";

while($d = mysqli_fetch_assoc($q)){
  $class = strtolower($d['status']);
  echo "
    <tr>
      <td>{$d['nomor']}</td>
      <td>{$d['nama']}</td>
      <td><span class='status $class'>{$d['status']}</span></td>
    </tr>
  ";
}

echo "</table>";

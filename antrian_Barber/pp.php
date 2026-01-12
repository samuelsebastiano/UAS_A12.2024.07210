<?php
include "config.php";

$pass = password_hash("admin123", PASSWORD_DEFAULT);
mysqli_query($conn,"
INSERT INTO users (username,password,role)
VALUES ('admin','$pass','admin')
");

echo "Admin dibuat: admin / admin123";
?>
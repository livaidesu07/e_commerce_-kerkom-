<?php

require_once '../config/koneksi.php';

echo "Koneksi database berhasil!";
echo "<br>";

$result = mysqli_query($conn, "SELECT * FROM villa");

echo "Jumlah data villa: " . mysqli_num_rows($result);

?>
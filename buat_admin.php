<?php

$koneksi = new mysqli(
    "localhost",
    "root",
    "",
    "db_omah_noto"
);

if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

$koneksi->set_charset("utf8mb4");

// DATA ADMIN
$nama = "Admin Omah Noto";
$username = "rega_omahnoto";
$password = "OmahNoto2026!";

// HASH PASSWORD
$hash = password_hash($password, PASSWORD_DEFAULT);

// SIMPAN ATAU PERBARUI DATA ADMIN
$sql = "INSERT INTO admin (username, password, nama_admin)
        VALUES (?, ?, ?)
        ON DUPLICATE KEY UPDATE
        password = VALUES(password),
        nama_admin = VALUES(nama_admin)";

$stmt = $koneksi->prepare($sql);

if (!$stmt) {
    die("Query gagal: " . $koneksi->error);
}

$stmt->bind_param("sss", $username, $hash, $nama);

if ($stmt->execute()) {

    echo "BERHASIL!<br>";
    echo "Akun Admin sudah tersimpan di database.";

} else {

    echo "GAGAL: " . $stmt->error;

}

$stmt->close();
$koneksi->close();

?>
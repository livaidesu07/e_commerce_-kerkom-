<?php
session_start();

if (!isset($_SESSION["id_admin"])) {
    header("Location: login.php");
    exit;
}

require_once "../config/koneksi.php";

// Menghitung total booking
$queryBooking = mysqli_query($conn, "SELECT COUNT(*) AS total FROM booking");
$totalBooking = mysqli_fetch_assoc($queryBooking)["total"];

// Menghitung booking menunggu
$queryMenunggu = mysqli_query($conn, "SELECT COUNT(*) AS total FROM booking WHERE status = 'Menunggu'");
$totalMenunggu = mysqli_fetch_assoc($queryMenunggu)["total"];

// Menghitung booking dikonfirmasi
$queryKonfirmasi = mysqli_query($conn, "SELECT COUNT(*) AS total FROM booking WHERE status = 'Dikonfirmasi'");
$totalKonfirmasi = mysqli_fetch_assoc($queryKonfirmasi)["total"];

// Menghitung total tamu
$queryTamu = mysqli_query($conn, "SELECT COUNT(*) AS total FROM tamu");
$totalTamu = mysqli_fetch_assoc($queryTamu)["total"];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - Omah Noto</title>
</head>
<body>

    <h1>Dashboard Admin</h1>

    <h3>Selamat Datang, 
        <?php echo htmlspecialchars($_SESSION["nama_admin"]); ?>!
    </h3>

    <hr>

    <h2>Ringkasan Data</h2>

    <p>Total Booking: <?php echo $totalBooking; ?></p>

    <p>Booking Menunggu: <?php echo $totalMenunggu; ?></p>

    <p>Booking Dikonfirmasi: <?php echo $totalKonfirmasi; ?></p>

    <p>Total Tamu: <?php echo $totalTamu; ?></p>

    <hr>

    <h2>Menu Admin</h2>

    <ul>
        <li><a href="booking.php">Kelola Data Booking</a></li>
        <li><a href="logout.php">Logout</a></li>
        <li><a href="../index.html">Kembali ke Website</a>
    </ul>

</body>
</html>
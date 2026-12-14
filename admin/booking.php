<?php
session_start();

if (!isset($_SESSION["id_admin"])) {
    header("Location: login.php");
    exit;
}

require_once "../config/koneksi.php";

$pesan = "";

// Proses perubahan status booking
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_booking = (int) $_POST["id_booking"];
    $status = $_POST["status"];

    $statusValid = ["Dikonfirmasi", "Ditolak"];

    if (in_array($status, $statusValid, true)) {
        $stmt = mysqli_prepare(
            $conn,
            "UPDATE booking SET status = ?, id_admin = ?
             WHERE id_booking = ? AND status = 'Menunggu'"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "sii",
            $status,
            $_SESSION["id_admin"],
            $id_booking
        );

        if (mysqli_stmt_execute($stmt)) {
            if (mysqli_stmt_affected_rows($stmt) > 0) {
                $pesan = "Status booking berhasil diperbarui!";
            } else {
                $pesan = "Booking tidak ditemukan atau sudah diproses.";
            }
        } else {
            $pesan = "Gagal memperbarui status booking.";
        }
    }
}

// Mengambil data booking
$query = mysqli_query($conn, "
    SELECT
        booking.*,
        tamu.nama_tamu,
        tamu.whatsapp,
        villa.nama_villa
    FROM booking
    JOIN tamu ON booking.id_tamu = tamu.id_tamu
    JOIN villa ON booking.id_villa = villa.id_villa
    ORDER BY booking.created_at DESC
");

if (!$query) {
    die("Gagal mengambil data booking: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Booking - Omah Noto</title>
</head>
<body>

<h1>Kelola Data Booking</h1>

<p>
    Selamat datang,
    <?php echo htmlspecialchars($_SESSION["nama_admin"]); ?>
</p>

<a href="dashboard.php">Kembali ke Dashboard</a>

<p><?php echo htmlspecialchars($pesan); ?></p>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>Kode Booking</th>
        <th>Nama Tamu</th>
        <th>WhatsApp</th>
        <th>Villa</th>
        <th>Check-in</th>
        <th>Check-out</th>
        <th>Jumlah Tamu</th>
        <th>Paket</th>
        <th>Total Harga</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>

    <?php while ($data = mysqli_fetch_assoc($query)) : ?>

    <tr>
        <td><?php echo htmlspecialchars($data["kode_booking"]); ?></td>
        <td><?php echo htmlspecialchars($data["nama_tamu"]); ?></td>
        <td><?php echo htmlspecialchars($data["whatsapp"]); ?></td>
        <td><?php echo htmlspecialchars($data["nama_villa"]); ?></td>
        <td><?php echo htmlspecialchars($data["checkin"]); ?></td>
        <td><?php echo htmlspecialchars($data["checkout"]); ?></td>
        <td><?php echo htmlspecialchars($data["jumlah_tamu"]); ?></td>
        <td><?php echo htmlspecialchars($data["jenis_paket"]); ?></td>
        <td>Rp<?php echo number_format($data["total_harga"], 0, ',', '.'); ?></td>

        <td><?php echo htmlspecialchars($data["status"]); ?></td>

        <td>
            <?php if ($data["status"] === "Menunggu") : ?>

                <form method="POST">
                    <input type="hidden" name="id_booking"
                           value="<?php echo (int) $data["id_booking"]; ?>">

                    <button type="submit" name="status"
                            value="Dikonfirmasi">
                        Konfirmasi
                    </button>

                    <button type="submit" name="status"
                            value="Ditolak">
                        Tolak
                    </button>
                </form>

            <?php else : ?>

                Sudah diproses

            <?php endif; ?>
        </td>
    </tr>

    <?php endwhile; ?>

</table>

</body>
</html>

<?php
session_start();

if (!isset($_SESSION["id_admin"])) {
    header("Location: login.php");
    exit;
}

require_once "../config/koneksi.php";

$pesan = "";
$jenisPesan = "";

// PROSES PERUBAHAN STATUS BOOKING
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_booking = (int) ($_POST["id_booking"] ?? 0);
    $status = $_POST["status"] ?? "";

    $statusValid = ["Dikonfirmasi", "Ditolak"];

    if ($id_booking > 0 && in_array($status, $statusValid, true)) {
        $stmt = mysqli_prepare(
            $conn,
            "UPDATE booking
             SET status = ?, id_admin = ?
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
                $jenisPesan = "success";
            } else {
                $pesan = "Booking tidak ditemukan atau sudah diproses.";
                $jenisPesan = "error";
            }
        } else {
            $pesan = "Gagal memperbarui status booking.";
            $jenisPesan = "error";
        }

        mysqli_stmt_close($stmt);
    } else {
        $pesan = "Permintaan tidak valid.";
        $jenisPesan = "error";
    }
}

// RINGKASAN BOOKING
$totalBooking = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM booking")
)["total"];

$totalMenunggu = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM booking WHERE status = 'Menunggu'")
)["total"];

$totalKonfirmasi = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM booking WHERE status = 'Dikonfirmasi'")
)["total"];

// DATA BOOKING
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kelola Booking | Omah Noto</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="../css/admin.css">
</head>

<body class="admin-dashboard">

<div class="admin-wrapper">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="sidebar-brand">
            <img
    src="../images/logo-omah-noto.png"
    alt="Logo Omah Noto"
    class="brand-image"
>

            <div class="brand-text">
                <h2>Omah Noto</h2>
                <span>ADMIN PANEL</span>
            </div>
        </div>

        <div class="sidebar-divider"></div>

        <p class="sidebar-label">MENU UTAMA</p>

        <nav class="sidebar-menu">

            <a href="dashboard.php" class="menu-item">
                <span class="menu-icon">⌂</span>
                Dashboard
            </a>

            <a href="booking.php" class="menu-item active">
                <span class="menu-icon">▤</span>
                Kelola Booking
            </a>

        </nav>

        <div class="sidebar-bottom">

            <a href="../index.html" class="menu-item">
                <span class="menu-icon">←</span>
                Kembali ke Website
            </a>

            <a href="logout.php" class="menu-item logout-link">
                <span class="menu-icon">↪</span>
                Logout
            </a>

        </div>

        <div class="sidebar-footer">
            <span>OMAH NOTO CIJERUK</span>
            <small>ADMINISTRATOR PANEL</small>
        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <!-- TOPBAR -->
        <header class="topbar">

            <div>
                <p class="topbar-label">ADMINISTRATION / BOOKING</p>
                <h1>Kelola Booking</h1>
            </div>

            <div class="admin-profile">
                <div class="profile-avatar">A</div>

                <div class="profile-info">
                    <strong>Administrator</strong>
                    <span>Admin Omah Noto</span>
                </div>
            </div>

        </header>

        <!-- NOTIFIKASI -->
        <?php if ($pesan !== "") : ?>
            <div class="booking-alert <?php echo $jenisPesan; ?>">
                <?php echo htmlspecialchars($pesan); ?>
            </div>
        <?php endif; ?>

        <!-- RINGKASAN -->
        <section class="statistics-section">

            <div class="section-heading">
                <div>
                    <p class="section-eyebrow">OVERVIEW</p>
                    <h2>Ringkasan Pemesanan</h2>
                </div>

                <p class="section-description">
                    Informasi reservasi Omah Noto Cijeruk
                </p>
            </div>

            <div class="statistics-grid booking-statistics-grid">

                <div class="stat-card">
                    <div class="stat-card-top">
                        Total Booking
                        <div class="stat-icon">▤</div>
                    </div>

                    <h3><?php echo $totalBooking; ?></h3>
                    <p>Seluruh pemesanan masuk</p>
                </div>

                <div class="stat-card waiting-card">
                    <div class="stat-card-top">
                        Menunggu Konfirmasi
                        <div class="stat-icon">◷</div>
                    </div>

                    <h3><?php echo $totalMenunggu; ?></h3>
                    <p>Booking belum diproses</p>
                </div>

                <div class="stat-card confirmed-card">
                    <div class="stat-card-top">
                        Booking Dikonfirmasi
                        <div class="stat-icon">✓</div>
                    </div>

                    <h3><?php echo $totalKonfirmasi; ?></h3>
                    <p>Booking telah disetujui</p>
                </div>

            </div>

        </section>

        <!-- DAFTAR BOOKING -->
        <section class="booking-section">

            <div class="section-heading">
                <div>
                    <p class="section-eyebrow">RESERVATION MANAGEMENT</p>
                    <h2>Daftar Pemesanan</h2>
                </div>

                <p class="section-description">
                    Seluruh data reservasi yang masuk
                </p>
            </div>

            <div class="table-container">

                <table class="booking-table">

                    <thead>
                        <tr>
                            <th>No.</th>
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
                    </thead>

                    <tbody>

                        <?php $no = 1; ?>

                        <?php while ($data = mysqli_fetch_assoc($query)) : ?>

                            <?php
                                $statusClass = "status-menunggu";

                                if ($data["status"] === "Dikonfirmasi") {
                                    $statusClass = "status-dikonfirmasi";
                                } elseif ($data["status"] === "Ditolak") {
                                    $statusClass = "status-ditolak";
                                }
                            ?>

                            <tr>

                                <td><?php echo $no++; ?></td>

                                <td>
                                    <strong>
                                        <?php echo htmlspecialchars($data["kode_booking"]); ?>
                                    </strong>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($data["nama_tamu"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($data["whatsapp"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($data["nama_villa"]); ?>
                                </td>

                                <td>
                                    <?php echo date("d/m/Y", strtotime($data["checkin"])); ?>
                                </td>

                                <td>
                                    <?php echo date("d/m/Y", strtotime($data["checkout"])); ?>
                                </td>

                                <td>
                                    <?php echo (int) $data["jumlah_tamu"]; ?> orang
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($data["jenis_paket"]); ?>
                                </td>

                                <td>
                                    <strong>
                                        Rp<?php echo number_format($data["total_harga"], 0, ',', '.'); ?>
                                    </strong>
                                </td>

                                <td>
                                    <span class="status-badge <?php echo $statusClass; ?>">
                                        <?php echo htmlspecialchars($data["status"]); ?>
                                    </span>
                                </td>

                                <td>

                                    <?php if ($data["status"] === "Menunggu") : ?>

                                        <div class="action-buttons">

                                            <form method="POST"
                                                  onsubmit="return confirm('Konfirmasi booking ini?')">

                                                <input type="hidden"
                                                       name="id_booking"
                                                       value="<?php echo (int) $data["id_booking"]; ?>">

                                                <button type="submit"
                                                        name="status"
                                                        value="Dikonfirmasi"
                                                        class="btn-action btn-confirm">
                                                    ✓
                                                </button>

                                            </form>

                                            <form method="POST"
                                                  onsubmit="return confirm('Yakin ingin menolak booking ini?')">

                                                <input type="hidden"
                                                       name="id_booking"
                                                       value="<?php echo (int) $data["id_booking"]; ?>">

                                                <button type="submit"
                                                        name="status"
                                                        value="Ditolak"
                                                        class="btn-action btn-reject">
                                                    ✕
                                                </button>

                                            </form>

                                        </div>

                                    <?php else : ?>

                                        <span class="processed-label">
                                            Sudah diproses
                                        </span>

                                    <?php endif; ?>

                                </td>

                            </tr>

                        <?php endwhile; ?>

                        <?php if (mysqli_num_rows($query) === 0) : ?>

                            <tr>
                                <td colspan="12" class="empty-data">
                                    Belum ada data booking.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>

        <!-- FOOTER -->
        <footer class="admin-footer">
            <span>OMAH NOTO CIJERUK</span>
            <p>Administrator Panel &copy; 2026</p>
        </footer>

    </main>

</div>

</body>
</html>

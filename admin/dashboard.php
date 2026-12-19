```php
<?php
session_start();

// ==========================================
// CEK SESSION ADMIN
// ==========================================

if (!isset($_SESSION["id_admin"])) {
    header("Location: login.php");
    exit;
}

require_once "../config/koneksi.php";

// ==========================================
// DATA STATISTIK
// ==========================================

function hitungData($conn, $sql) {
    $query = mysqli_query($conn, $sql);

    if (!$query) {
        return 0;
    }

    $data = mysqli_fetch_assoc($query);

    return (int) ($data["total"] ?? 0);
}

$totalBooking = hitungData(
    $conn,
    "SELECT COUNT(*) AS total FROM booking"
);

$totalMenunggu = hitungData(
    $conn,
    "SELECT COUNT(*) AS total FROM booking WHERE status = 'Menunggu'"
);

$totalKonfirmasi = hitungData(
    $conn,
    "SELECT COUNT(*) AS total FROM booking WHERE status = 'Dikonfirmasi'"
);

$totalTamu = hitungData(
    $conn,
    "SELECT COUNT(*) AS total FROM tamu"
);

$namaAdmin = htmlspecialchars(
    $_SESSION["nama_admin"] ?? "Administrator",
    ENT_QUOTES,
    "UTF-8"
);

$inisialAdmin = strtoupper(substr($namaAdmin, 0, 1));

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Admin | Omah Noto Cijeruk</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="dashboard.css?v=3">

</head>

<body class="admin-dashboard">

<div class="admin-wrapper">

    <!-- ==================================
         SIDEBAR
    =================================== -->

    <aside class="sidebar">

        <div class="sidebar-brand">

            <img
                src="../images/logo-omah-noto.png"
                alt="Logo Omah Noto"
                class="brand-image"
            >

            <div class="brand-text">

                <h2>Omah Noto</h2>

                <span>CIJERUK</span>

            </div>

        </div>

        <div class="sidebar-divider"></div>

        <p class="sidebar-label">MAIN MENU</p>

        <nav class="sidebar-menu">

            <a href="dashboard.php" class="menu-item active">

                <span class="menu-icon">⌂</span>

                <span>Dashboard</span>

            </a>

            <a href="booking.php" class="menu-item">

                <span class="menu-icon">▤</span>

                <span>Kelola Booking</span>

            </a>

        </nav>

        <div class="sidebar-bottom">

            <p class="sidebar-label">WEBSITE</p>

            <a href="../index.html" class="menu-item">

                <span class="menu-icon">↗</span>

                <span>Kembali ke Website</span>

            </a>

            <a href="logout.php" class="menu-item logout-link">

                <span class="menu-icon">⇥</span>

                <span>Logout</span>

            </a>

        </div>

        <div class="sidebar-footer">

            <span>OMAH NOTO CIJERUK</span>

            <small>ADMINISTRATION PANEL</small>

        </div>

    </aside>


    <!-- ==================================
         MAIN CONTENT
    =================================== -->

    <main class="main-content">


        <!-- TOPBAR -->

        <header class="topbar">

            <div>

                <p class="topbar-label">ADMINISTRATION</p>

                <h1>Dashboard</h1>

            </div>

            <div class="admin-profile">

                <div class="profile-avatar">
                    <?= $inisialAdmin; ?>
                </div>

                <div class="profile-info">

                    <strong><?= $namaAdmin; ?></strong>

                    <span>Administrator</span>

                </div>

            </div>

        </header>


        <!-- ==================================
             WELCOME SECTION
        =================================== -->

        <section class="welcome-section">

            <div class="welcome-content">

                <span class="welcome-label">
                    WELCOME BACK
                </span>

                <h2>
                    Selamat Datang,<br>
                    <span><?= $namaAdmin; ?></span>
                </h2>

                <p>
                    Kelola reservasi dan pantau aktivitas pemesanan
                    Omah Noto Cijeruk melalui dashboard ini.
                </p>

            </div>

            <div class="welcome-decoration">

                <span>OMAH</span>

                <strong>NOTO</strong>

                <small>CIJERUK</small>

            </div>

        </section>


        <!-- ==================================
             STATISTIK
        =================================== -->

        <section class="statistics-section">

            <div class="section-heading">

                <div>

                    <span class="section-eyebrow">
                        OVERVIEW
                    </span>

                    <h2>Ringkasan Data</h2>

                </div>

                <span class="section-description">
                    Statistik aktivitas reservasi villa
                </span>

            </div>


            <div class="statistics-grid">


                <!-- TOTAL BOOKING -->

                <article class="stat-card">

                    <div class="stat-card-top">

                        <span>Total Booking</span>

                        <div class="stat-icon">▤</div>

                    </div>

                    <h3><?= $totalBooking; ?></h3>

                    <p>Seluruh pemesanan</p>

                </article>


                <!-- BOOKING MENUNGGU -->

                <article class="stat-card waiting-card">

                    <div class="stat-card-top">

                        <span>Booking Menunggu</span>

                        <div class="stat-icon">◷</div>

                    </div>

                    <h3><?= $totalMenunggu; ?></h3>

                    <p>Menunggu konfirmasi admin</p>

                </article>


                <!-- BOOKING DIKONFIRMASI -->

                <article class="stat-card confirmed-card">

                    <div class="stat-card-top">

                        <span>Dikonfirmasi</span>

                        <div class="stat-icon">✓</div>

                    </div>

                    <h3><?= $totalKonfirmasi; ?></h3>

                    <p>Booking telah disetujui</p>

                </article>


                <!-- TOTAL TAMU -->

                <article class="stat-card guest-card">

                    <div class="stat-card-top">

                        <span>Total Tamu</span>

                        <div class="stat-icon">♙</div>

                    </div>

                    <h3><?= $totalTamu; ?></h3>

                    <p>Data pelanggan terdaftar</p>

                </article>


            </div>

        </section>


        <!-- ==================================
             QUICK ACCESS
        =================================== -->

        <section class="quick-section">

            <div class="section-heading">

                <div>

                    <span class="section-eyebrow">
                        QUICK ACCESS
                    </span>

                    <h2>Akses Cepat</h2>

                </div>

            </div>


            <div class="quick-card">

                <div class="quick-card-content">

                    <span class="quick-label">
                        RESERVATION MANAGEMENT
                    </span>

                    <h3>Kelola Pemesanan Villa</h3>

                    <p>
                        Periksa data reservasi, tinjau permintaan tamu,
                        dan kelola status konfirmasi booking.
                    </p>

                    <a href="booking.php" class="quick-button">

                        Buka Data Booking

                        <span>→</span>

                    </a>

                </div>

                <div class="quick-decoration">

                    <span>01</span>

                </div>

            </div>

        </section>


        <!-- ==================================
             FOOTER
        =================================== -->

        <footer class="admin-footer">

            <p>
                © <?= date("Y"); ?> Omah Noto Cijeruk.
                All Rights Reserved.
            </p>

            <span>ADMIN PANEL</span>

        </footer>


    </main>

</div>

</body>

</html>
```
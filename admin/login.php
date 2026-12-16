<?php
session_start();
require_once "../config/koneksi.php";

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = mysqli_prepare(
        $conn,
        "SELECT id_admin, nama_admin, username, password
         FROM admin
         WHERE username = ?"
    );

    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);

    $hasil = mysqli_stmt_get_result($stmt);
    $admin = mysqli_fetch_assoc($hasil);

    if ($admin && password_verify($password, $admin["password"])) {

        session_regenerate_id(true);

        $_SESSION["id_admin"] = $admin["id_admin"];
        $_SESSION["nama_admin"] = $admin["nama_admin"];
        $_SESSION["username"] = $admin["username"];

        header("Location: dashboard.php");
        exit;

    } else {
        $pesan = "Username atau password salah!";
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login Administrator | Omah Noto Cijeruk</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- CSS KHUSUS LOGIN -->
    <link rel="stylesheet" href="login.css">
</head>

<body class="login-page">

    <main class="login-wrapper">

        <section class="login-card">

            <div class="login-brand">
                <img
                    src="../images/logo-omah-noto.png"
                    alt="Logo Omah Noto"
                    class="login-logo"
                >

                <p class="login-eyebrow">OMAH NOTO CIJERUK</p>

                <h1>Administrator</h1>

                <p class="login-subtitle">
                    Welcome back to your management dashboard
                </p>
            </div>

            <div class="login-divider">
                <span></span>
                <i>✦</i>
                <span></span>
            </div>

            <div class="login-heading">
                <h2>Sign In</h2>
                <p>Silakan masuk untuk mengelola website.</p>
            </div>

            <?php if (!empty($pesan)) : ?>
                <div class="login-alert">
                    <?= htmlspecialchars($pesan); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="" class="login-form">

                <div class="form-group">
                    <label for="username">Username</label>

                    <input
                        type="text"
                        id="username"
                        name="username"
                        placeholder="Masukkan username"
                        autocomplete="username"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required
                    >
                </div>

                <button type="submit" class="login-button">
                    Masuk ke Dashboard
                    <span>→</span>
                </button>

            </form>

            <a href="../index.html" class="back-website">
                ← Kembali ke Website
            </a>

            <div class="login-footer">
                © <?= date("Y"); ?> Omah Noto Cijeruk
            </div>

        </section>

    </main>

</body>
</html>

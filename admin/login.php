<?php
session_start();
require_once "../config/koneksi.php";

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    $stmt = mysqli_prepare(
        $conn,
        "SELECT id_admin, nama_admin, username, password
         FROM admin WHERE username = ?"
    );

    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);

    $hasil = mysqli_stmt_get_result($stmt);

    if ($admin = mysqli_fetch_assoc($hasil)) {
        if (password_verify($password, $admin["password"])) {
            session_regenerate_id(true);

            $_SESSION["id_admin"] = $admin["id_admin"];
            $_SESSION["nama_admin"] = $admin["nama_admin"];
            $_SESSION["username"] = $admin["username"];

            header("Location: dashboard.php");
            exit;
        }
    }

    $pesan = "Username atau password salah!";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin - Omah Noto</title>
</head>
<body>

    <h2>Login Admin Omah Noto Cijeruk</h2>

    <p><?php echo htmlspecialchars($pesan); ?></p>

    <form method="POST">
        <label>Username</label><br>
        <input type="text" name="username" required><br><br>

        <label>Password</label><br>
        <input type="password" name="password" required><br><br>

        <button type="submit">Login</button>
    </form>

</body>
</html>
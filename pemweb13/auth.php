<?php
session_start();
require 'koneksi.php';

$pesan = "";
if (isset($_SESSION['nama'])) {
    header("Location: dashboard.php");
    exit();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $nama = trim($_POST['nama']);
    $password = $_POST['password'];

    if (empty($nama) || empty($password)) {
        $pesan = "Validasi gagal: Nama dan password wajib diisi.";
    } elseif (strlen($password) < 6) {
        $pesan = "Validasi gagal: Password minimal 6 karakter.";
    } else {
        $stmt_check = $conn->prepare("SELECT id FROM users WHERE nama = ?");
        $stmt_check->bind_param("s", $nama);
        $stmt_check->execute();
        $result_check = $stmt_check->get_result();

        if ($result_check->num_rows > 0) {
            $pesan = "Registrasi gagal: Nama pengguna sudah terdaftar.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $stmt_insert = $conn->prepare("INSERT INTO users (nama, password) VALUES (?, ?)");
            $stmt_insert->bind_param("ss", $nama, $hashed_password);

            if ($stmt_insert->execute()) {
                $pesan = "Registrasi berhasil. Silakan login.";
            } else {
                $pesan = "Kesalahan server: " . $conn->error;
            }

            $stmt_insert->close();
        }

        $stmt_check->close();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $nama = trim($_POST['nama']);
    $password = $_POST['password'];

    if (empty($nama) || empty($password)) {
        $pesan = "Validasi gagal: Nama dan password wajib diisi.";
    } else {
        $stmt = $conn->prepare("SELECT password FROM users WHERE nama = ?");
        $stmt->bind_param("s", $nama);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            $hashed_password = $user['password'];

            if (password_verify($password, $hashed_password)) {
                $_SESSION['nama'] = $nama;
                header("Location: dashboard.php");
                exit();
            } else {
                $pesan = "Login gagal: Password salah.";
            }
        } else {
            $pesan = "Login gagal: Pengguna tidak ditemukan.";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Sistem Login & Register</title>
</head>

<body>

    <h2>Sistem Login & Register</h2>

    <?php if ($pesan != ""): ?>
        <h3><?php echo htmlspecialchars($pesan); ?></h3>
    <?php endif; ?>

    <h2>Registrasi</h2>
    <form method="POST" action="">
        <input type="text" name="nama" placeholder="Nama Pengguna" required>
        <br><br>

        <input type="password" name="password" placeholder="Password (min. 6 karakter)" required>
        <br><br>

        <button type="submit" name="register">Register</button>
    </form>

    <hr>

    <h2>Login</h2>
    <form method="POST" action="">
        <input type="text" name="nama" placeholder="Nama Pengguna" required>
        <br><br>

        <input type="password" name="password" placeholder="Password" required>
        <br><br>

        <button type="submit" name="login">Login</button>
    </form>

</body>

</html>
<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['nama']) || $_SESSION['nama'] !== 'admin') {
    header("Location: dashboard.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT id, nama FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: dashboard.php");
    exit();
}

$user = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_baru = $_POST['nama'];
    $password_baru = $_POST['password'];

    if (empty($nama_baru) || empty($password_baru)) {
        $pesan = "Nama dan password baru wajib diisi.";
    } else {
        $hashed_password = password_hash($password_baru, PASSWORD_DEFAULT);

        $stmt_update = $conn->prepare("UPDATE users SET nama = ?, password = ? WHERE id = ?");
        $stmt_update->bind_param("ssi", $nama_baru, $hashed_password, $id);
        $stmt_update->execute();

        header("Location: dashboard.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Edit Data Pengguna</title>
</head>

<body>

    <h2>Edit Data Pengguna</h2>

    <?php if (isset($pesan)): ?>
        <p style="color: red;">
            <?php echo $pesan; ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="">
        <label>Nama Pengguna</label><br>
        <input type="text" name="nama" value="<?php echo htmlspecialchars($user['nama']); ?>" required>
        <br><br>

        <label>Password Baru</label><br>
        <input type="password" name="password" placeholder="Masukkan password baru" required>
        <br><br>

        <button type="submit">Update</button>
    </form>

    <br>

    <a href="dashboard.php">
        <button>Kembali</button>
    </a>

</body>

</html>
<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['nama'])) {
    header("Location: auth.php");
    exit();
}

if (isset($_GET['hapus'])) {
    if ($_SESSION['nama'] !== 'admin') {
        header("Location: dashboard.php");
        exit();
    }

    $id = $_GET['hapus'];

    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: dashboard.php");
    exit();
}

$users = [];

if ($_SESSION['nama'] === 'admin') {
    $result = $conn->query("SELECT id, nama FROM users");

    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
</head>

<body>

    <h2>Selamat Datang, <?php echo htmlspecialchars($_SESSION['nama']); ?>!</h2>

    <p>Halo, <?php echo htmlspecialchars($_SESSION['nama']); ?>. Anda berhasil login.</p>

    <?php if ($_SESSION['nama'] === 'admin'): ?>
        <h3>Manajemen Data Pengguna</h3>

        <table border="1" cellpadding="8" cellspacing="0">
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Aksi</th>
            </tr>

            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?php echo $user['id']; ?></td>
                    <td><?php echo htmlspecialchars($user['nama']); ?></td>
                    <td>
                        <a href="edit.php?id=<?php echo $user['id']; ?>">
                            <button>Edit</button>
                        </a>

                        <a href="dashboard.php?hapus=<?php echo $user['id']; ?>"
                            onclick="return confirm('Yakin ingin menghapus user ini?')">
                            <button>Hapus</button>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>

    <br>

    <a href="logout.php">
        <button>Logout</button>
    </a>

</body>

</html>
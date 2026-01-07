<?php
session_start();
// Cek login admin
if (!isset($_SESSION['login'])) {
    header("Location: login_admin.php");
    exit;
}
require_once '../config/database.php';

// Ambil semua pesan dari database
$query = mysqli_query($conn, "SELECT * FROM pesan ORDER BY tanggal DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Daftar Pesan Masuk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="dashboard_admin.php">Admin Panel</a>
            <div class="navbar-nav">
                <a class="nav-link" href="daftar_project.php">Project</a>
                <a class="nav-link active" href="#">Pesan</a>
                <a class="nav-link" href="../index.php">Lihat Web</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="card shadow">
            <div class="card-body">
                <h3 class="mb-4 text-center">Daftar Pesan Masuk</h3>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-primary">
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Pesan</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1; while($row = mysqli_fetch_assoc($query)) : ?>
                            <tr>
                                <td><?= $i++; ?></td>
                                <td><?= htmlspecialchars($row['nama']); ?></td>
                                <td><?= htmlspecialchars($row['email']); ?></td>
                                <td><?= nl2br(htmlspecialchars($row['pesan'])); ?></td>
                                <td><?= $row['tanggal']; ?></td>
                                <td>
                                    <a href="hapus_pesan.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus pesan ini?')">Hapus</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
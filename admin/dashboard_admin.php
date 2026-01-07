<?php 
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login_admin.php");
    exit;
}
require_once '../config/database.php'; 

// Hitung jumlah data untuk statistik ringkas
$jml_project = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM projects"));
$jml_pesan = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM pesan"));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="dashboard_admin.php">Admin Panel</a>
            <div class="navbar-nav">
                <a class="btn btn-danger" href="logout_admin.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="p-5 mb-4 bg-white rounded-3 shadow-sm">
            <div class="container-fluid py-5 text-center">
                <h1 class="display-5 fw-bold">Selamat Datang, Admin!</h1>
                <p class="fs-4 text-muted">Gunakan panel ini untuk mengelola konten portfolio Anda.</p>
            </div>
        </div>

        <div class="row text-center">
            <div class="col-md-6 mb-3">
                <div class="card border-0 shadow-sm bg-primary text-white">
                    <div class="card-body">
                        <i class="bi bi-folder" style="font-size: 3rem;"></i>
                        <h3><?= $jml_project; ?> Proyek</h3>
                        <a href="daftar_project.php" class="btn btn-light btn-sm mt-2">Kelola Proyek</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="card border-0 shadow-sm bg-success text-white">
                    <div class="card-body">
                        <i class="bi bi-envelope" style="font-size: 3rem;"></i>
                        <h3><?= $jml_pesan; ?> Pesan Masuk</h3>
                        <a href="daftar_pesan.php" class="btn btn-light btn-sm mt-2">Lihat Pesan</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
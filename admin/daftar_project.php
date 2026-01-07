<?php 
session_start();

// Cek apakah session login sudah ada
if (!isset($_SESSION['login'])) {
    header("Location: login_admin.php");
    exit;
}
// Memanggil koneksi database
require_once '../config/database.php'; 

// Mengambil data dari tabel projects
$query = mysqli_query($conn, "SELECT * FROM projects");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Projek</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="dashboard_admin.php">Admin Panel</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="navbar-nav ms-auto">
                  <a class="nav-link active" href="#">Project</a>
                    <a class="nav-link" href="daftar_pesan.php">Pesan</a>
                    <a class="nav-link" href="../index.php">Lihat Web</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container ">
        <div class="d-flex justify-content-between align-items-center mb-4">
            
            <a href="tambah_project.php" class="btn btn-primary">Tambah Project Baru</a>
        </div>
        
        <div class="card shadow-sm">
            <div class="card-body p-0">
              <h3 class="mb-4 text-center">Daftar Project</h3>
                <table class="table table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Gambar</th>
                            <th>Judul</th>
                            <th>Deskripsi</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($query)) : 
                        ?>
                        <tr>
                            <td class="align-middle"><?= $no++; ?></td>
                            <td class="align-middle">
                                <img src="../assets/img/Project/<?= $row['gambar']; ?>" width="100" class="img-thumbnail">
                            </td>
                            <td class="align-middle fw-bold"><?= $row['judul']; ?></td>
                            <td class="align-middle text-muted"><?= substr($row['deskripsi'], 0, 50); ?>...</td>
                            <td class="align-middle text-center">
                                <a href="edit_project.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm text-white">Edit</a>
                                <a href="hapus_project.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
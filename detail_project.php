<?php 
session_start();
require_once 'config/database.php';

if (isset($_POST['kirim_komentar'])) {
    $project_id = $_POST['project_id'];
    $user_id = $_SESSION['user_id'];
    $isi = mysqli_real_escape_string($conn, $_POST['isi_komentar']);

    $query_komen = "INSERT INTO komentar (project_id, user_id, isi_komentar) 
                    VALUES ('$project_id', '$user_id', '$isi')";
    
    if (mysqli_query($conn, $query_komen)) {
        echo "<script>alert('Komentar terkirim!'); window.location.href='detail_project.php?id=$project_id';</script>";
    }
}

// Ambil ID dari URL
$id = $_GET['id'];

// Query data project berdasarkan ID tersebut
$query = mysqli_query($conn, "SELECT * FROM projects WHERE id = $id");
$project = mysqli_fetch_assoc($query);

// Jika ID tidak ditemukan, arahkan kembali ke index
if (!$project) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Detail Project - <?= $project['judul']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-primary mb-5 shadow">
        <div class="container">
            <a class="navbar-brand" href="index.php">Home</a>
        </div>
    </nav>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm border-0">
                    <img src="assets/img/Project/<?= $project['gambar']; ?>" class="card-img-top" alt="<?= $project['judul']; ?>">
                    
                    <div class="card-body p-4">
                        <h1 class="fw-bold"><?= $project['judul']; ?></h1>
                        <hr>
                        <p class="lead" style="white-space: pre-line;">
                            <?= $project['deskripsi']; ?>
                        </p>
                    </div>
                </div>

                <div class="mt-5 p-4 bg-white rounded shadow-sm mb-5">
                    <h4>Komentar</h4>
                    <?php if (isset($_SESSION['user_login'])) : ?>
                        <form action="" method="POST">
                            <input type="hidden" name="project_id" value="<?= $id; ?>">
                            <textarea name="isi_komentar" class="form-control mb-2" placeholder="Tulis komentar..."></textarea>
                            <button name="kirim_komentar" type="submit" class="btn btn-primary">Kirim Komentar</button>
                        </form>
                    <?php else : ?>
                        <div class="alert alert-warning">
                            Silakan <a href="users/login_users.php">Login</a> untuk memberikan komentar.
                        </div>
                    <?php endif; ?>

                    <hr>

                    <h5>Daftar Komentar:</h5>
                    <?php
                    // Ambil komentar khusus untuk project ini
                    $ambil_komentar = mysqli_query($conn, "SELECT komentar.*, users.nama FROM komentar 
                                                        JOIN users ON komentar.user_id = users.id 
                                                        WHERE project_id = $id ORDER BY dibuat_pada DESC");
                    
                    while ($komen = mysqli_fetch_assoc($ambil_komentar)) :
                    ?>
                        <div class="border-bottom mb-3 pb-2">
                            <strong><?= $komen['nama']; ?></strong> <small class="text-muted"><?= $komen['dibuat_pada']; ?></small>
                            <p><?= $komen['isi_komentar']; ?></p>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
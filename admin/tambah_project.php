<?php
require_once '../config/database.php';

if (isset($_POST['submit'])) {
    $judul = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];

    // Kelola Gambar
    $namaGambar = $_FILES['gambar']['name'];
    $tmpName = $_FILES['gambar']['tmp_name'];
    
    // Pindahkan file ke folder tujuan
    move_uploaded_file($tmpName, '../assets/img/Project/' . $namaGambar);

    // Simpan ke database
    $query = "INSERT INTO projects (judul, deskripsi, gambar) 
              VALUES ('$judul', '$deskripsi', '$namaGambar')";
    
    if (mysqli_query($conn, $query)) {
        echo "<script>
                alert('Data berhasil ditambah!');
                document.location.href = 'daftar_project.php';
              </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Tambah Project</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow-sm p-4">
            <h2>Tambah Project Baru</h2>
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label">Judul Project</label>
                    <input type="text" name="judul" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3" required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Pilih Gambar</label>
                    <input type="file" name="gambar" class="form-control" required>
                </div>
                <button type="submit" name="submit" class="btn btn-primary">Simpan Project</button>
                <a href="dashboard_admin.php" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</body>
</html>
<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}
require_once '../config/database.php';
function upload() {
    $namaFile = $_FILES['gambar']['name'];
    $ukuranFile = $_FILES['gambar']['size'];
    $error = $_FILES['gambar']['error'];
    $tmpName = $_FILES['gambar']['tmp_name'];

    // 1. Cek apakah ada gambar yang diupload
    if ($error === 4) {
        return false;
    }

    // 2. Cek apakah yang diupload adalah gambar
    $ekstensiGambarValid = ['jpg', 'jpeg', 'png'];
    $ekstensiGambar = explode('.', $namaFile);
    $ekstensiGambar = strtolower(end($ekstensiGambar));

    if (!in_array($ekstensiGambar, $ekstensiGambarValid)) {
        echo "<script>alert('Yang anda upload bukan gambar!');</script>";
        return false;
    }

    // 3. Cek ukuran (maksimal 2MB)
    if ($ukuranFile > 2000000) {
        echo "<script>alert('Ukuran gambar terlalu besar!');</script>";
        return false;
    }

    // 4. Lolos pengecekan, buat nama file baru yang unik
    $namaFileBaru = uniqid();
    $namaFileBaru .= '.';
    $namaFileBaru .= $ekstensiGambar;

    // 5. Pindahkan file ke folder tujuan
    move_uploaded_file($tmpName, '../assets/img/Project/' . $namaFileBaru);

    return $namaFileBaru; // Mengembalikan nama file agar bisa disimpan di database
}
// 1. Ambil ID dari URL
$id = $_GET['id'];

// 2. Ambil data lama dari database berdasarkan ID
$result = mysqli_query($conn, "SELECT * FROM projects WHERE id = $id");
$project = mysqli_fetch_assoc($result);

// 3. Logika ketika tombol "Update" ditekan
if (isset($_POST['update'])) {
    $id = $_GET['id']; // Pastikan ID tertangkap
    $judul = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];
    $gambarLama = $_POST['gambarLama']; 

    // Cek apakah user mengunggah gambar baru
    if ($_FILES['gambar']['error'] === 4) {
        $gambar = $gambarLama; // Gunakan gambar yang sudah ada di database
    } else {
        $gambar = upload(); // Jalankan fungsi upload jika ada file baru
    }
    // Perintah SQL untuk memperbarui data
    $query = "UPDATE projects SET 
              judul = '$judul', 
              deskripsi = '$deskripsi', 
              gambar = '$gambar' 
              WHERE id = $id";
              
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Data berhasil diubah!'); window.location.href='daftar_project.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Project</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-body p-4">
                <h3>Edit Project: <?= $project['judul']; ?></h3>
                
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Judul Project</label>
                        <input type="text" name="judul" class="form-control" 
                               value="<?= $project['judul']; ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="4" required><?= $project['deskripsi']; ?></textarea>
                    </div>

                    <input type="hidden" name="gambarLama" value="<?= $project['gambar']; ?>">
                    <div class="mb-3">
                        <label class="form-label">Gambar Project</label> <br>
                        <img src="../assets/img/Project/<?= $project['gambar']; ?>" width="100" class="mb-2">
                        <input type="file" name="gambar" class="form-control">
                        <small class="text-muted">Abaikan jika tidak ingin mengganti gambar.</small>
                    </div>

                    <button type="submit" name="update" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="dashboard_admin.php" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
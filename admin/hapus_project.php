<?php
session_start();
require_once '../config/database.php';

// Cek apakah user belum login
if (!isset($_SESSION['login'])) {
    // Jika belum, arahkan paksa ke halaman login.php di luar folder admin
    header("Location: ../login.php");
    exit;
}

//  Mengambil ID dari URL
$id = $_GET['id'];

//  Menjalankan Query Hapus
$query = mysqli_query($conn, "DELETE FROM projects WHERE id = '$id'");

// Cek apakah berhasil dan arahkan kembali
if ($query) {
    echo "<script>
            alert('Data berhasil dihapus!');
            document.location.href = 'daftar_project.php';
          </script>";
} else {
    echo "Gagal menghapus data: " . mysqli_error($conn);
}
?>
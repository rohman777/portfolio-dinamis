<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login_admin.php");
    exit;
}
require_once '../config/database.php';

$id = $_GET['id'];
if (mysqli_query($conn, "DELETE FROM pesan WHERE id = $id")) {
    echo "<script>alert('Pesan dihapus!'); window.location.href='daftar_pesan.php';</script>";
}
?>
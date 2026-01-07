<?php
session_start();

// 1. Kosongkan semua variabel session
$_SESSION = [];

// 2. Hapus session dari memori server
session_unset();
session_destroy();

// 3. Arahkan kembali ke halaman login
header("Location: ../pilih_login.php");
exit;
?>
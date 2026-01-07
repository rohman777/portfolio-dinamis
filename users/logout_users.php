<?php
session_start();
// Menghapus session spesifik user
unset($_SESSION['user_login']);
unset($_SESSION['user_id']);
unset($_SESSION['user_nama']);

// Atau menghapus semua session jika ingin bersih total
session_destroy();

header("Location: ../pilih_login.php");
exit;
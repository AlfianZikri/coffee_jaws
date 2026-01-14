<?php
session_start();
// Hapus session milik user saja (Admin tetap aman jika login di browser sama)
unset($_SESSION['user_login']);
unset($_SESSION['user_id']);
unset($_SESSION['user_name']);

header("Location: index.php");
exit;
?>
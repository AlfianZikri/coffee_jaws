<?php
// ================================
// KONFIGURASI DATABASE
// ================================
$host = "localhost";
$user = "root";
$pass = "";
$db   = "coffee_jaws";

// ================================
// MEMBUAT KONEKSI
// ================================
$conn = mysqli_connect($host, $user, $pass, $db);

// ================================
// CEK KONEKSI
// ================================
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// ================================
// SET CHARSET UTF-8
// ================================
mysqli_set_charset($conn, "utf8mb4");

// ================================
// SET TIMEZONE (OPSIONAL)
// ================================
date_default_timezone_set("Asia/Jakarta");
?>

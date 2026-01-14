<?php
include 'koneksi.php';
// Membuat akun: admin / admin123
$pass = password_hash("admin123", PASSWORD_DEFAULT);
$query = "INSERT INTO admins (username, password) VALUES ('admin', '$pass')";

if(mysqli_query($conn, $query)){
    echo "Akun Admin Berhasil Dibuat. Silakan hapus file ini dan buka login.php";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
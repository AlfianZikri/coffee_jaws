<?php
session_start();
include 'koneksi.php';

// Pastikan User Login
if (!isset($_SESSION['user_login'])) {
    echo json_encode(['status' => 'error', 'message' => 'Login dulu!']);
    exit;
}

$user_id = $_SESSION['user_id'];

// --- 1. PROSES LIKE ULASAN ---
if (isset($_POST['action']) && $_POST['action'] == 'like_review') {
    $review_id = $_POST['review_id'];
    
    // Cek apakah user sudah like sebelumnya (Opsional: fitur un-like bisa dikembangkan disini)
    // Untuk sekarang kita buat simple: update tambah 1
    mysqli_query($conn, "UPDATE reviews SET likes = likes + 1 WHERE id = '$review_id'");
    
    // Ambil jumlah like terbaru
    $q = mysqli_query($conn, "SELECT likes FROM reviews WHERE id = '$review_id'");
    $d = mysqli_fetch_assoc($q);
    
    echo json_encode(['status' => 'success', 'likes' => $d['likes']]);
    exit;
}

// --- 2. PROSES RATING PRODUK ---
if (isset($_POST['action']) && $_POST['action'] == 'rate_product') {
    $product_id = $_POST['product_id'];
    $rating = (int) $_POST['rating'];

    // Cek apakah user sudah pernah rating produk ini?
    $check = mysqli_query($conn, "SELECT id FROM product_ratings WHERE user_id='$user_id' AND product_id='$product_id'");
    
    if (mysqli_num_rows($check) > 0) {
        // Update jika sudah ada
        mysqli_query($conn, "UPDATE product_ratings SET rating='$rating' WHERE user_id='$user_id' AND product_id='$product_id'");
    } else {
        // Insert jika belum
        mysqli_query($conn, "INSERT INTO product_ratings (user_id, product_id, rating) VALUES ('$user_id', '$product_id', '$rating')");
    }

    // Hitung Rata-rata Baru untuk ditampilkan
    $qAvg = mysqli_query($conn, "SELECT AVG(rating) as rata FROM product_ratings WHERE product_id='$product_id'");
    $dAvg = mysqli_fetch_assoc($qAvg);
    $newAvg = round($dAvg['rata'], 1);

    echo json_encode(['status' => 'success', 'new_rating' => $newAvg]);
    exit;
}
?>
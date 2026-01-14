<?php
session_start();
include 'koneksi.php';

// Cek sesi login
if (!isset($_SESSION['admin_login'])) {
    header("Location: login_admin.php");
    exit;
}

// =========================================================
// BAGIAN GET (Hapus, Terima Bayar)
// =========================================================
if (isset($_GET['aksi']) && isset($_GET['id'])) {
    $aksi = $_GET['aksi'];
    $id = (int)$_GET['id'];

    // 1. HAPUS TRANSAKSI
    if ($aksi == 'hapus_trans') {
        // Hapus detail dulu (child)
        mysqli_query($conn, "DELETE FROM transaction_details WHERE transaction_id='$id'");
        // Hapus parent
        if (mysqli_query($conn, "DELETE FROM transactions WHERE id='$id'")) {
            echo "<script>alert('✅ Transaksi Dihapus!'); window.location='admin.php';</script>";
        } else {
            echo "Gagal hapus transaksi: " . mysqli_error($conn);
        }
    }
    
    // 2. TERIMA PEMBAYARAN
    elseif ($aksi == 'terima_bayar') {
        mysqli_query($conn, "UPDATE transactions SET status='lunas' WHERE id='$id'");
        echo "<script>alert('✅ Pembayaran Diterima!'); window.location='admin.php';</script>";
    }
    
    // 3. HAPUS PRODUK
    elseif ($aksi == 'hapus_produk') {
        $cek = mysqli_query($conn, "SELECT * FROM transaction_details WHERE product_id='$id'");
        if (mysqli_num_rows($cek) > 0) {
            echo "<script>alert('⚠️ Menu ini ada di riwayat pesanan, tidak bisa dihapus!'); window.location='admin.php';</script>";
            exit;
        }
        $q = mysqli_query($conn, "SELECT image FROM products WHERE id='$id'");
        $d = mysqli_fetch_assoc($q);
        if ($d['image'] && file_exists($d['image'])) unlink($d['image']);
        
        if (mysqli_query($conn, "DELETE FROM products WHERE id='$id'")) {
            echo "<script>alert('✅ Menu Dihapus!'); window.location='admin.php';</script>";
        } else {
            echo "Gagal hapus produk: " . mysqli_error($conn);
        }
    }
    
    // 4. HAPUS ULASAN (PERBAIKAN DISINI)
    elseif ($aksi == 'hapus_ulasan') {
        // Debugging: Cek apakah ID valid
        if ($id <= 0) {
            echo "Error: ID Ulasan tidak valid.";
            exit;
        }

        // Eksekusi Hapus
        $query = "DELETE FROM reviews WHERE id='$id'";
        $hapus = mysqli_query($conn, $query);

        if ($hapus) {
            echo "<script>alert('✅ Ulasan berhasil dihapus!'); window.location='admin.php';</script>";
        } else {
            // JIKA GAGAL, TAMPILKAN ERROR MYSQL DI LAYAR
            echo "<h1>Gagal Menghapus!</h1>";
            echo "<p>Pesan Error MySQL: <strong>" . mysqli_error($conn) . "</strong></p>";
            echo "<p>Query yang dijalankan: <code>$query</code></p>";
            echo "<br><a href='admin.php'>Kembali</a>";
            die(); // Stop script di sini agar error terbaca
        }
    }
}

// =========================================================
// BAGIAN POST (Tambah & Edit)
// =========================================================

// 1. TAMBAH PRODUK
if (isset($_POST['add_product'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    $price = (int) $_POST['price'];
    $cat = $_POST['category'];
    $rating = (float) str_replace(',', '.', $_POST['rating']);
    
    // Upload Gambar
    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];
    $target = "";

    if ($image) {
        if (!is_dir('uploads')) mkdir('uploads', 0777, true);
        $target = "uploads/" . date('dmYHis') . '_' . str_replace(' ', '', $image);
        move_uploaded_file($tmp, $target);
    }

    $q = "INSERT INTO products (name, description, price, category, image, rating) VALUES ('$name', '$desc', '$price', '$cat', '$target', '$rating')";
    
    if (mysqli_query($conn, $q)) {
        echo "<script>alert('✅ Menu Ditambah!'); window.location='admin.php';</script>";
    } else {
        echo "Gagal tambah produk: " . mysqli_error($conn);
    }
}

// 2. EDIT PRODUK
if (isset($_POST['edit_product'])) {
    $id = (int)$_POST['id'];
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    $price = (int)$_POST['price'];
    $cat = $_POST['category'];
    $rating = (float) str_replace(',', '.', $_POST['rating']);
    
    $image = $_FILES['image']['name'];
    if ($image) {
        $target = "uploads/" . date('dmYHis') . '_' . str_replace(' ', '', $image);
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            $qLama = mysqli_query($conn, "SELECT image FROM products WHERE id='$id'");
            $dLama = mysqli_fetch_assoc($qLama);
            if($dLama['image'] && file_exists($dLama['image'])) unlink($dLama['image']);
            
            $query = "UPDATE products SET name='$name', description='$desc', price='$price', category='$cat', rating='$rating', image='$target' WHERE id='$id'";
        }
    } else {
        $query = "UPDATE products SET name='$name', description='$desc', price='$price', category='$cat', rating='$rating' WHERE id='$id'";
    }

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('✅ Menu & Rating Berhasil Diupdate!'); window.location='admin.php';</script>";
    } else {
        echo "Gagal Update: " . mysqli_error($conn);
    }
}

// 3. EDIT TRANSAKSI
if (isset($_POST['edit_transaksi'])) {
    $id = (int)$_POST['id'];
    $note = mysqli_real_escape_string($conn, $_POST['location_note']);
    $status = $_POST['status'];

    $update = mysqli_query($conn, "UPDATE transactions SET location_note='$note', status='$status' WHERE id='$id'");

    if ($update) {
        echo "<script>alert('✅ Data Pesanan Berhasil Diubah!'); window.location='admin.php';</script>";
    } else {
        echo "Gagal Update Transaksi: " . mysqli_error($conn);
    }
}
?>
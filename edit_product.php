<?php
session_start();
include 'koneksi.php';

// 1. Cek apakah ada ID di URL
if (!isset($_GET['id'])) {
    header("Location: admin.php");
    exit;
}

$id = $_GET['id'];

// 2. Ambil Data Produk Lama
$query = mysqli_query($conn, "SELECT * FROM products WHERE id = '$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "Data produk tidak ditemukan."; exit;
}

// 3. Proses Update Data saat Tombol ditekan
if (isset($_POST['update'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $category = $_POST['category'];
    $price = $_POST['price'];
    $desc = mysqli_real_escape_string($conn, $_POST['desc']);

    // LOGIKA GANTI GAMBAR
    $foto = $_FILES['image']['name'];
    
    // Jika ada foto baru yang diupload
    if ($foto != "") {
        $tmp = $_FILES['image']['tmp_name'];
        $fotobaru = date('dmYHis').$foto; // Rename
        $path = "uploads/".$fotobaru;

        // Upload foto baru
        if (move_uploaded_file($tmp, $path)) {
            // Hapus foto lama biar server gak penuh (Opsional)
            if (file_exists($data['image'])) {
                unlink($data['image']);
            }

            // Update Database DENGAN Foto
            $queryUpdate = "UPDATE products SET 
                            name = '$name', 
                            category = '$category', 
                            price = '$price', 
                            description = '$desc', 
                            image = '$path' 
                            WHERE id = '$id'";
        }
    } else {
        // Jika TIDAK ganti foto (Update Data Saja)
        $queryUpdate = "UPDATE products SET 
                        name = '$name', 
                        category = '$category', 
                        price = '$price', 
                        description = '$desc' 
                        WHERE id = '$id'";
    }

    // Jalankan Query
    if (mysqli_query($conn, $queryUpdate)) {
        echo "<script>alert('Data Berhasil Diupdate!'); window.location='admin.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Produk - Coffee Jaws</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow border-0">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0"><i class="bi bi-pencil-square"></i> Edit Menu</h5>
                </div>
                <div class="card-body p-4">
                    
                    <form method="post" enctype="multipart/form-data">
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Menu</label>
                            <input type="text" name="name" class="form-control" value="<?= $data['name'] ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Kategori</label>
                            <select name="category" class="form-select">
                                <option value="minuman" <?= ($data['category'] == 'minuman') ? 'selected' : '' ?>>Minuman</option>
                                <option value="makanan" <?= ($data['category'] == 'makanan') ? 'selected' : '' ?>>Makanan</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Harga (Rp)</label>
                            <input type="number" name="price" class="form-control" value="<?= $data['price'] ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Deskripsi</label>
                            <textarea name="desc" class="form-control" rows="3"><?= $data['description'] ?></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Foto Menu</label>
                            <div class="mb-2">
                                <img src="<?= $data['image'] ?>" width="100" class="rounded border">
                                <small class="text-muted d-block">Foto saat ini</small>
                            </div>
                            <input type="file" name="image" class="form-control">
                            <small class="text-danger">*Biarkan kosong jika tidak ingin mengganti foto</small>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="admin.php" class="btn btn-secondary">Batal</a>
                            <button type="submit" name="update" class="btn btn-primary fw-bold">Simpan Perubahan</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
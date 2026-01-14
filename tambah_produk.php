<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Tambah Menu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5 d-flex justify-content-center">
    <div class="card shadow col-md-6">
        <div class="card-header bg-success text-white">Tambah Menu Baru</div>
        <div class="card-body">
            <form action="proses_produk.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="add">
                <div class="mb-3"><label>Nama</label><input type="text" name="name" class="form-control" required></div>
                <div class="mb-3"><label>Kategori</label>
                    <select name="category" class="form-select">
                        <option value="makanan">Makanan</option><option value="minuman">Minuman</option>
                    </select>
                </div>
                <div class="mb-3"><label>Harga</label><input type="number" name="price" class="form-control" required></div>
                <div class="mb-3"><label>Deskripsi</label><textarea name="description" class="form-control"></textarea></div>
                <div class="mb-3"><label>Foto</label><input type="file" name="foto" class="form-control" required></div>
                <button type="submit" class="btn btn-success w-100">Simpan</button>
                <a href="admin.php" class="btn btn-secondary w-100 mt-2">Batal</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>
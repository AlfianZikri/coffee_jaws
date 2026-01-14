<?php
session_start();
include 'koneksi.php';

// Cek Login
if (!isset($_SESSION['admin_login'])) {
    header("Location: login_admin.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Coffee Jaws</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; }
        .img-thumb { width: 50px; height: 50px; object-fit: cover; border-radius: 5px; }
        .table-actions .btn { margin-right: 2px; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-dark mb-4 p-3 shadow">
    <div class="container">
        <span class="navbar-brand fw-bold"><i class="bi bi-cup-hot-fill"></i> Coffee Jaws Admin</span>
        <a href="logout_admin.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
</nav>

<div class="container mb-5">

    <div class="card mb-5 shadow-sm">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold"><i class="bi bi-receipt"></i> Daftar Pesanan Masuk</h5>
            <a href="admin.php" class="btn btn-light btn-sm fw-bold text-primary">Refresh</a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">ID</th>
                            <th>Pelanggan</th>
                            <th>Catatan / Lokasi</th>
                            <th>Item Dipesan</th>
                            <th>Total & Status</th>
                            <th class="text-center" width="200">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $q = mysqli_query($conn, "SELECT t.*, u.name as uname FROM transactions t JOIN users u ON t.user_id = u.id ORDER BY t.created_at DESC");
                        while($row = mysqli_fetch_assoc($q)):
                            $tid = $row['id'];
                            $qd = mysqli_query($conn, "SELECT * FROM transaction_details WHERE transaction_id='$tid'");
                            $items = [];
                            while($d = mysqli_fetch_assoc($qd)) { $items[] = $d['product_name'] . " (x" . $d['qty'] . ")"; }
                        ?>
                        <tr>
                            <td class="ps-3 fw-bold">#<?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['uname']) ?></td>
                            <td>
                                <div class="alert alert-info py-1 px-2 mb-0 d-inline-block small">
                                    <i class="bi bi-geo-alt"></i> <?= htmlspecialchars($row['location_note']) ?>
                                </div>
                            </td>
                            <td class="small text-muted"><?= implode("<br>", $items) ?></td>
                            <td>
                                <div class="fw-bold">Rp <?= number_format($row['total_price']) ?></div>
                                <?php if($row['status'] == 'lunas'): ?>
                                    <span class="badge bg-success">LUNAS</span>
                                <?php else: ?>
                                    <span class="badge bg-warning text-dark">PENDING</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center table-actions">
                                <button type="button" class="btn btn-primary btn-sm btn-edit-trans"
                                    data-bs-toggle="modal" data-bs-target="#modalEditTrans"
                                    data-id="<?= $row['id'] ?>"
                                    data-note="<?= htmlspecialchars($row['location_note']) ?>"
                                    data-status="<?= $row['status'] ?>">
                                    <i class="bi bi-pencil"></i>
                                </button>

                                <?php if($row['status'] == 'pending'): ?>
                                    <a href="proses_admin.php?aksi=terima_bayar&id=<?= $row['id'] ?>" class="btn btn-success btn-sm" onclick="return confirm('Sudah bayar?')"><i class="bi bi-check-lg"></i></a>
                                <?php endif; ?>

                                <a href="proses_admin.php?aksi=hapus_trans&id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')"><i class="bi bi-trash"></i></a>
                                <a href="nota.php?id=<?= $row['id'] ?>" target="_blank" class="btn btn-dark btn-sm"><i class="bi bi-eye"></i></a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="row mb-5">
        <div class="col-lg-4 mb-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-header bg-dark text-white fw-bold"><i class="bi bi-plus-circle"></i> Tambah Menu</div>
                <div class="card-body">
                    <form action="proses_admin.php" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="add_product" value="1">
                        <div class="mb-2">
                            <label class="small fw-bold">Nama Menu</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-2">
                            <label class="small fw-bold">Deskripsi</label>
                            <textarea name="description" class="form-control" rows="2" required></textarea>
                        </div>
                        <div class="mb-2">
                            <label class="small fw-bold">Harga</label>
                            <input type="number" name="price" class="form-control" required>
                        </div>
                        <div class="row mb-2">
                            <div class="col-6">
                                <label class="small fw-bold">Kategori</label>
                                <select name="category" class="form-select">
                                    <option value="makanan">Makanan</option>
                                    <option value="minuman">Minuman</option>
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="small fw-bold">Rating (Awal)</label>
                                <input type="text" name="rating" class="form-control" placeholder="5.0" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="small fw-bold">Foto</label>
                            <input type="file" name="image" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-success w-100 fw-bold">Simpan</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-header bg-secondary text-white fw-bold"><i class="bi bi-cup-straw"></i> Menu Tersedia</div>
                <div class="card-body p-0">
                    <div class="table-responsive" style="max-height: 600px; overflow-y: auto;">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="sticky-top bg-light">
                                <tr>
                                    <th class="text-center">Foto</th>
                                    <th>Info Menu</th>
                                    <th>Harga</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $qp = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
                                while($p = mysqli_fetch_assoc($qp)): 
                                ?>
                                <tr>
                                    <td class="text-center p-2"><img src="<?= $p['image'] ?>" class="img-thumb shadow-sm"></td>
                                    <td>
                                        <strong><?= htmlspecialchars($p['name']) ?></strong><br>
                                        <small class="text-muted"><?= ucfirst($p['category']) ?> | ⭐ <?= $p['rating'] ?></small>
                                    </td>
                                    <td class="fw-bold text-success">Rp <?= number_format($p['price']) ?></td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-warning btn-sm text-white btn-edit-product"
                                            data-bs-toggle="modal" data-bs-target="#modalEditProduct"
                                            data-id="<?= $p['id'] ?>"
                                            data-name="<?= htmlspecialchars($p['name']) ?>"
                                            data-desc="<?= htmlspecialchars($p['description']) ?>"
                                            data-price="<?= $p['price'] ?>"
                                            data-cat="<?= $p['category'] ?>"
                                            data-rating="<?= $p['rating'] ?>">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                        <a href="proses_admin.php?aksi=hapus_produk&id=<?= $p['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus menu ini?')"><i class="bi bi-trash"></i></a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0 mb-5">
        <div class="card-header bg-danger text-white fw-bold">
            <i class="bi bi-chat-left-quote"></i> Kelola Ulasan Pengunjung
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Nama User</th>
                            <th>Rating</th>
                            <th>Komentar</th>
                            <th>Tanggal</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        // Mengambil data ulasan dari database
                        $qRev = mysqli_query($conn, "SELECT * FROM reviews ORDER BY created_at DESC");
                        if(mysqli_num_rows($qRev) > 0):
                            while($r = mysqli_fetch_assoc($qRev)):
                        ?>
                        <tr>
                            <td class="ps-3 fw-bold text-primary"><?= htmlspecialchars($r['name']) ?></td>
                            <td class="text-warning">
                                <?php for($i=0; $i<$r['rating']; $i++) echo '⭐'; ?> 
                                <span class="text-dark small">(<?= $r['rating'] ?>)</span>
                            </td>
                            <td>
                                "<?= htmlspecialchars($r['content']) ?>"
                                <br><small class="text-muted"><i class="bi bi-heart-fill text-danger"></i> <?= $r['likes'] ?> Likes</small>
                            </td>
                            <td class="small text-muted"><?= $r['created_at'] ?></td>
                            <td class="text-center">
                                <a href="proses_admin.php?aksi=hapus_ulasan&id=<?= $r['id'] ?>" 
                                   class="btn btn-outline-danger btn-sm" 
                                   onclick="return confirm('Yakin ingin menghapus ulasan ini secara permanen?')">
                                    <i class="bi bi-trash-fill"></i> Hapus
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; 
                        else: ?>
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">Belum ada ulasan yang masuk.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<div class="modal fade" id="modalEditTrans" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title fw-bold">Edit Info Pesanan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form action="proses_admin.php" method="post">
        <div class="modal-body">
            <input type="hidden" name="edit_transaksi" value="1">
            <input type="hidden" name="id" id="trans_id">
            <div class="mb-3">
                <label class="form-label fw-bold">ID Transaksi</label>
                <input type="text" id="view_trans_id" class="form-control" disabled>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Catatan / Lokasi</label>
                <textarea name="location_note" id="trans_note" class="form-control" rows="3" required></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Status Pembayaran</label>
                <select name="status" id="trans_status" class="form-select">
                    <option value="pending">⏳ Pending</option>
                    <option value="lunas">✅ Lunas</option>
                </select>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="modalEditProduct" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-warning text-white">
        <h5 class="modal-title fw-bold">Edit Menu</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form action="proses_admin.php" method="post" enctype="multipart/form-data">
        <div class="modal-body">
            <input type="hidden" name="edit_product" value="1">
            <input type="hidden" name="id" id="prod_id">
            <div class="mb-2">
                <label class="fw-bold">Nama Menu</label>
                <input type="text" name="name" id="prod_name" class="form-control" required>
            </div>
            <div class="mb-2">
                <label class="fw-bold">Deskripsi</label>
                <textarea name="description" id="prod_desc" class="form-control" rows="2"></textarea>
            </div>
            <div class="row">
                <div class="col-6 mb-2">
                    <label class="fw-bold">Harga</label>
                    <input type="number" name="price" id="prod_price" class="form-control" required>
                </div>
                <div class="col-6 mb-2">
                    <label class="fw-bold">Rating</label>
                    <input type="text" name="rating" id="prod_rating" class="form-control" required>
                </div>
            </div>
            <div class="mb-2">
                <label class="fw-bold">Kategori</label>
                <select name="category" id="prod_cat" class="form-select">
                    <option value="makanan">Makanan</option>
                    <option value="minuman">Minuman</option>
                </select>
            </div>
            <div class="mb-2">
                <label class="fw-bold">Ganti Foto</label>
                <input type="file" name="image" class="form-control">
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-warning text-white fw-bold">Update</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Script Modal Transaksi
    const modalTrans = document.getElementById('modalEditTrans');
    modalTrans.addEventListener('show.bs.modal', event => {
        const btn = event.relatedTarget;
        document.getElementById('trans_id').value = btn.getAttribute('data-id');
        document.getElementById('view_trans_id').value = "#" + btn.getAttribute('data-id');
        document.getElementById('trans_note').value = btn.getAttribute('data-note');
        document.getElementById('trans_status').value = btn.getAttribute('data-status');
    });

    // Script Modal Produk
    const modalProd = document.getElementById('modalEditProduct');
    modalProd.addEventListener('show.bs.modal', event => {
        const btn = event.relatedTarget;
        document.getElementById('prod_id').value = btn.getAttribute('data-id');
        document.getElementById('prod_name').value = btn.getAttribute('data-name');
        document.getElementById('prod_desc').value = btn.getAttribute('data-desc');
        document.getElementById('prod_price').value = btn.getAttribute('data-price');
        document.getElementById('prod_cat').value = btn.getAttribute('data-cat');
        document.getElementById('prod_rating').value = btn.getAttribute('data-rating');
    });
</script>

</body>
</html>
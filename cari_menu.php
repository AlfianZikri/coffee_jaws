<?php
include 'koneksi.php';

$keyword = isset($_GET['keyword']) ? $_GET['keyword'] : '';

// Query Pencarian
$query = "SELECT * FROM products WHERE name LIKE '%$keyword%' OR description LIKE '%$keyword%'";
$result = mysqli_query($conn, $query);

// Jika kosong
if (mysqli_num_rows($result) == 0) {
    echo '
    <div class="col-12 text-center text-white py-5">
        <h3><i class="bi bi-search"></i> Tidak ditemukan.</h3>
        <p>Coba kata kunci lain.</p>
    </div>';
    exit;
}

// Loop Data
while($row = mysqli_fetch_assoc($result)): ?>
    <div class="col-md-3 col-sm-6">
        <div class="card card-product h-100 shadow">
            <div class="card-img-wrapper">
                <?php 
                    $badgeColor = ($row['category'] == 'minuman') ? 'bg-warning text-dark' : 'bg-success';
                    $icon = ($row['category'] == 'minuman') ? '☕' : '🍔';
                ?>
                <span class="badge <?= $badgeColor ?> badge-category"><?= $icon . ' ' . $row['category'] ?></span>

                <?php if(filter_var($row['image'], FILTER_VALIDATE_URL)): ?>
                    <img src="<?= $row['image'] ?>" class="card-img-top">
                <?php else: ?>
                    <img src="<?= $row['image'] ?>" class="card-img-top">
                <?php endif; ?>
            </div>
            
            <div class="card-body text-center d-flex flex-column">
                <h5 class="fw-bold"><?= $row['name'] ?></h5>
                <p class="text-muted small flex-grow-1"><?= $row['description'] ?></p>
                <h5 class="text-primary fw-bold my-2">Rp <?= number_format($row['price']) ?></h5>
                <form method="post" action="index.php">
                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                    <input type="hidden" name="name" value="<?= $row['name'] ?>">
                    <input type="hidden" name="price" value="<?= $row['price'] ?>">
                    <button type="submit" name="add" class="btn btn-custom w-100 rounded-pill">
                        <i class="bi bi-plus-lg"></i> Pesan
                    </button>
                </form>
            </div>
        </div>
    </div>
<?php endwhile; ?>
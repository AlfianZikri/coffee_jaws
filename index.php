<?php
session_start();
include 'koneksi.php';

// --- LOGIC: Tambah ke Keranjang (Tetap PHP karena perlu refresh halaman keranjang) ---
if (isset($_POST['add'])) {
    $id = $_POST['id']; $name = $_POST['name']; $price = $_POST['price'];
    $found = false;
    if(isset($_SESSION['cart'])){
        foreach($_SESSION['cart'] as $key => $val){
            if($val['id'] == $id) { $_SESSION['cart'][$key]['qty']++; $found = true; }
        }
    }
    if(!$found) $_SESSION['cart'][] = ['id'=>$id, 'name'=>$name, 'price'=>$price, 'qty'=>1];
    header("Location: index.php"); exit;
}

// --- LOGIC: Kirim Ulasan Baru (Tetap PHP biasa) ---
if (isset($_POST['send_review'])) {
    if (isset($_SESSION['user_login'])) {
        $user_id = $_SESSION['user_id'];
        $name = mysqli_real_escape_string($conn, $_SESSION['user_name']);
        $rating = (int) $_POST['rating'];
        $content = mysqli_real_escape_string($conn, $_POST['content']);
        mysqli_query($conn, "INSERT INTO reviews (user_id, name, rating, content, likes) VALUES ('$user_id', '$name', '$rating', '$content', 0)");
        header("Location: index.php#ulasan-section"); exit;
    } else {
        echo "<script>alert('Login dulu yuk!'); window.location='login_user.php';</script>";
    }
}

// Hitung Rating Cafe (Header)
$qAvg = mysqli_query($conn, "SELECT AVG(rating) as rata_rata FROM reviews");
$dAvg = mysqli_fetch_assoc($qAvg);
$cafeRating = round($dAvg['rata_rata'], 1); 
if($cafeRating == 0) $cafeRating = 5.0; 

// Ambil Data Produk + Hitung Rating Rata-rata Produk (Subquery)
$whereClause = "WHERE 1=1";
if (isset($_GET['kategori'])) {
    $cat = mysqli_real_escape_string($conn, $_GET['kategori']);
    $whereClause .= " AND category = '$cat'";
}
// Query ini menghitung rata-rata rating dari tabel product_ratings untuk setiap produk
$query = "SELECT products.*, 
          (SELECT AVG(rating) FROM product_ratings WHERE product_ratings.product_id = products.id) as avg_rating 
          FROM products $whereClause ORDER BY id DESC";
$result = mysqli_query($conn, $query);

// Ambil Ulasan
$queryReviews = "SELECT reviews.*, users.photo as user_photo 
                 FROM reviews 
                 LEFT JOIN users ON reviews.user_id = users.id 
                 ORDER BY reviews.created_at DESC LIMIT 6";
$reviews = mysqli_query($conn, $queryReviews);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Coffee Jaws - Menu & Ulasan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <style>
        body { font-family: 'Poppins', sans-serif; background: url('https://images.unsplash.com/photo-1497935586351-b67a49e012bf?q=80&w=1471&auto=format&fit=crop') no-repeat center center fixed; background-size: cover; min-height: 100vh; }
        .bg-overlay { background-color: rgba(0, 0, 0, 0.6); min-height: 100vh; }
        .navbar { background-color: rgba(0,0,0,0.85) !important; backdrop-filter: blur(5px); }
        .navbar-brand { font-family: 'Lora', serif; font-size: 1.5rem; }
        
        .hero { padding: 80px 0 40px; color: white; text-shadow: 2px 2px 4px rgba(0,0,0,0.7); }
        .hero h1 { font-family: 'Lora', serif; font-size: 3.5rem; }
        
        /* Product Card */
        .card-product { border: none; border-radius: 15px; overflow: hidden; background: rgba(255, 255, 255, 0.95); transition: transform 0.3s; position: relative; }
        .card-product:hover { transform: translateY(-5px); }
        .card-img-wrapper { height: 200px; overflow: hidden; position: relative; }
        .card-img-top { width: 100%; height: 100%; object-fit: cover; transition: 0.5s; }
        .card-product:hover .card-img-top { transform: scale(1.1); }
        .badge-category { position: absolute; top: 10px; right: 10px; font-size: 0.7rem; text-transform: uppercase; }
        .badge-rating { position: absolute; bottom: 10px; left: 10px; font-size: 0.8rem; background: rgba(0,0,0,0.8); color: gold; padding: 2px 8px; border-radius: 10px; }
        
        /* Interactive Star Rating on Product */
        .user-rating-stars { cursor: pointer; color: #ccc; transition: 0.2s; font-size: 1.2rem; }
        .user-rating-stars:hover, .user-rating-stars.active { color: #ffc107; }
        .rating-container { display: flex; justify-content: center; gap: 5px; margin-bottom: 10px; }

        .btn-custom { background-color: #6F4E37; color: white; border: none; }
        .btn-custom:hover { background-color: #5a3e2b; color: white; }

        /* Reviews */
        .review-section { background: rgba(255, 255, 255, 0.95); padding: 50px 0; margin-top: 50px; }
        .card-review { position: relative; border: none; background: #fff; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); padding-bottom: 35px !important; } 
        .review-pic { width: 45px; height: 45px; object-fit: cover; border-radius: 50%; border: 2px solid #eee; }
        .star-rating { color: #ffc107; font-size: 0.9rem; }
        
        .like-container { position: absolute; bottom: 15px; right: 15px; }
        .btn-like { border: none; background: none; color: #ff4757; font-weight: 600; font-size: 0.85rem; transition: 0.3s; cursor: pointer; }
        .btn-like:hover { transform: scale(1.1); }
        .btn-like:active { transform: scale(0.9); }
    </style>
</head>
<body>

<div class="bg-overlay">
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
      <div class="container">
        <a class="navbar-brand" href="index.php"><i class="bi bi-cup-hot-fill"></i> Coffee Jaws</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item me-3">
                     <a href="keranjang.php" class="btn btn-outline-light position-relative">
                        <i class="bi bi-cart3"></i>
                        <?php 
                        $count = 0; if(isset($_SESSION['cart'])) { foreach($_SESSION['cart'] as $item) $count += $item['qty']; }
                        if($count > 0) echo "<span class='position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger'>$count</span>";
                        ?>
                    </a>
                </li>
                <?php if(isset($_SESSION['user_login'])): ?>
                    <li class="nav-item dropdown">
                        <a class="btn btn-light dropdown-toggle d-flex align-items-center gap-2 rounded-pill px-3 py-1" href="#" role="button" data-bs-toggle="dropdown">
                            <?php 
                                $uid = $_SESSION['user_id'];
                                $qUser = mysqli_query($conn, "SELECT name, photo FROM users WHERE id='$uid'");
                                if($qUser && mysqli_num_rows($qUser) > 0){
                                    $dUser = mysqli_fetch_assoc($qUser);
                                    $navName = explode(' ', $dUser['name'])[0];
                                    $navPhoto = ($dUser['photo'] != "") ? $dUser['photo'] : "https://cdn-icons-png.flaticon.com/512/149/149071.png";
                                } else { $navName = "User"; $navPhoto = "https://cdn-icons-png.flaticon.com/512/149/149071.png"; }
                            ?>
                            <img src="<?= $navPhoto ?>?v=<?= time() ?>" style="width: 30px; height: 30px; object-fit: cover; border-radius: 50%;">
                            <span class="fw-bold small"><?= $navName ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow">
                            <li><a class="dropdown-item" href="profil.php"><i class="bi bi-person-gear"></i> Edit Profil</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="logout_user.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item"><a href="login_user.php" class="btn btn-warning fw-bold">Login</a></li>
                <?php endif; ?>
            </ul>
        </div>
      </div>
    </nav>

    <div class="container hero text-center">
        <h1>Rasakan Keganasan Kopi Jawa</h1>
        <p class="lead">Rating Cafe: <span class="text-warning fw-bold"><i class="bi bi-star-fill"></i> <?= $cafeRating ?>/5.0</span></p>
    </div>

    <div class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="filter-bar d-flex flex-wrap align-items-center justify-content-between gap-3 bg-light rounded-pill px-4 py-2">
                    <div class="d-flex gap-2">
                        <a href="index.php" class="btn btn-sm btn-outline-dark rounded-pill <?= !isset($_GET['kategori']) ? 'active' : '' ?>">Semua</a>
                        <a href="index.php?kategori=makanan" class="btn btn-sm btn-outline-dark rounded-pill <?= (isset($_GET['kategori']) && $_GET['kategori']=='makanan') ? 'active' : '' ?>">🍔 Makanan</a>
                        <a href="index.php?kategori=minuman" class="btn btn-sm btn-outline-dark rounded-pill <?= (isset($_GET['kategori']) && $_GET['kategori']=='minuman') ? 'active' : '' ?>">☕ Minuman</a>
                    </div>
                    <div class="input-group" style="flex-grow: 1; max-width: 300px;">
                        <input type="text" id="keyword" class="form-control rounded-pill px-3" placeholder="Cari menu...">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container pb-5">
        <div class="row g-4" id="container-menu">
            <?php while($row = mysqli_fetch_assoc($result)): ?>
            <div class="col-md-3 col-sm-6">
                <div class="card card-product h-100 shadow">
                    <div class="card-img-wrapper">
                        <?php 
                            $badgeColor = ($row['category'] == 'minuman') ? 'bg-warning text-dark' : 'bg-success';
                            $icon = ($row['category'] == 'minuman') ? '☕' : '🍔';
                            // Tampilkan 0 jika null
                            $currentRating = $row['avg_rating'] ? number_format($row['avg_rating'], 1) : "0.0";
                        ?>
                        <span class="badge <?= $badgeColor ?> badge-category"><?= $icon . ' ' . $row['category'] ?></span>
                        
                        <span class="badge-rating" id="badge-rating-<?= $row['id'] ?>">
                            <i class="bi bi-star-fill"></i> <?= $currentRating ?>
                        </span>

                        <img src="<?= $row['image'] ?>" class="card-img-top" alt="<?= $row['name'] ?>">
                    </div>
                    
                    <div class="card-body text-center d-flex flex-column">
                        <h5 class="fw-bold mb-1"><?= $row['name'] ?></h5>
                        <p class="text-muted small flex-grow-1"><?= $row['description'] ?></p>
                        
                        <div class="mb-2">
                            <small class="text-muted" style="font-size: 0.7rem;">Beri Nilai:</small>
                            <div class="rating-container">
                                <i class="bi bi-star-fill user-rating-stars" onclick="rateProduct(<?= $row['id'] ?>, 1)"></i>
                                <i class="bi bi-star-fill user-rating-stars" onclick="rateProduct(<?= $row['id'] ?>, 2)"></i>
                                <i class="bi bi-star-fill user-rating-stars" onclick="rateProduct(<?= $row['id'] ?>, 3)"></i>
                                <i class="bi bi-star-fill user-rating-stars" onclick="rateProduct(<?= $row['id'] ?>, 4)"></i>
                                <i class="bi bi-star-fill user-rating-stars" onclick="rateProduct(<?= $row['id'] ?>, 5)"></i>
                            </div>
                        </div>

                        <h5 class="text-primary fw-bold mb-3">Rp <?= number_format($row['price']) ?></h5>
                        
                        <form method="post">
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            <input type="hidden" name="name" value="<?= $row['name'] ?>">
                            <input type="hidden" name="price" value="<?= $row['price'] ?>">
                            <button type="submit" name="add" class="btn btn-custom w-100 rounded-pill"><i class="bi bi-plus-lg"></i> Pesan</button>
                        </form>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>

    <div class="review-section" id="ulasan-section">
        <div class="container">
            <h2 class="text-center fw-bold mb-5" style="font-family: 'Lora', serif;">Ulasan Pengunjung</h2>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card shadow p-4 border-0">
                        <h5 class="mb-3">Tulis Pengalamanmu</h5>
                        <?php if(isset($_SESSION['user_login'])): ?>
                            <form method="post">
                                <div class="mb-3">
                                    <label class="small text-muted">Rating Cafe</label>
                                    <select name="rating" class="form-select fw-bold text-warning" required>
                                        <option value="5">⭐⭐⭐⭐⭐</option>
                                        <option value="4">⭐⭐⭐⭐</option>
                                        <option value="3">⭐⭐⭐</option>
                                        <option value="2">⭐⭐</option>
                                        <option value="1">⭐</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="small text-muted">Komentar</label>
                                    <textarea name="content" class="form-control" rows="3" required></textarea>
                                </div>
                                <button type="submit" name="send_review" class="btn btn-dark w-100">Kirim</button>
                            </form>
                        <?php else: ?>
                            <div class="text-center py-4 bg-light rounded">
                                <p class="small">Login untuk menulis ulasan.</p>
                                <a href="login_user.php" class="btn btn-outline-primary btn-sm rounded-pill">Login</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="row g-3">
                        <?php if(mysqli_num_rows($reviews) > 0): ?>
                            <?php while($rev = mysqli_fetch_assoc($reviews)): ?>
                            <div class="col-md-6"> 
                                <div class="card card-review p-3 h-100">
                                    <div class="d-flex gap-3">
                                        <?php $photo = ($rev['user_photo'] != "") ? $rev['user_photo'] : "https://cdn-icons-png.flaticon.com/512/149/149071.png"; ?>
                                        <img src="<?= $photo ?>?v=<?= time() ?>" class="review-pic">
                                        
                                        <div class="flex-grow-1">
                                            <h6 class="mb-0 fw-bold"><?= htmlspecialchars($rev['name']) ?></h6>
                                            <div class="star-rating">
                                                <?php for($i=0; $i<$rev['rating']; $i++) echo '<i class="bi bi-star-fill"></i>'; ?>
                                            </div>
                                            <p class="small text-secondary mt-2 mb-2">"<?= htmlspecialchars($rev['content']) ?>"</p>
                                        </div>
                                    </div>
                                    
                                    <div class="like-container">
                                        <button class="btn-like" onclick="likeReview(<?= $rev['id'] ?>)">
                                            <i class="bi bi-heart-fill"></i> <span id="like-count-<?= $rev['id'] ?>"><?= $rev['likes'] ?></span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <div class="col-12 text-center text-muted py-5"><p>Belum ada ulasan.</p></div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <footer class="text-center text-white py-4 mt-0" style="background: #1a1a1a;"><small>&copy; 2026 Coffee Jaws.</small></footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // 1. FUNGSI LIKE TANPA REFRESH
    function likeReview(id) {
        $.ajax({
            url: 'ajax.php',
            type: 'POST',
            dataType: 'json',
            data: { action: 'like_review', review_id: id },
            success: function(response) {
                if(response.status == 'success') {
                    // Update angka like di layar secara realtime
                    $('#like-count-' + id).text(response.likes);
                    // Efek visual kecil
                    $('#like-count-' + id).parent().css('transform', 'scale(1.2)');
                    setTimeout(() => { $('#like-count-' + id).parent().css('transform', 'scale(1)'); }, 200);
                } else if (response.status == 'error') {
                    alert(response.message);
                }
            },
            error: function() { alert('Gagal koneksi ke server'); }
        });
    }

    // 2. FUNGSI RATING PRODUK TANPA REFRESH
    function rateProduct(productId, ratingValue) {
        $.ajax({
            url: 'ajax.php',
            type: 'POST',
            dataType: 'json',
            data: { action: 'rate_product', product_id: productId, rating: ratingValue },
            success: function(response) {
                if(response.status == 'success') {
                    alert('Terima kasih! Anda memberi rating ' + ratingValue + ' bintang.');
                    // Update label rating di pojok gambar
                    $('#badge-rating-' + productId).html('<i class="bi bi-star-fill"></i> ' + response.new_rating);
                } else if (response.status == 'error') {
                    alert(response.message);
                    window.location.href = 'login_user.php';
                }
            }
        });
    }

    // 3. LIVE SEARCH (Kode Lama Anda)
    var keyword = document.getElementById('keyword');
    var container = document.getElementById('container-menu');
    if(keyword) {
        keyword.addEventListener('keyup', function() {
            var xhr = new XMLHttpRequest();
            xhr.onreadystatechange = function() {
                if(xhr.readyState == 4 && xhr.status == 200) { container.innerHTML = xhr.responseText; }
            }
            xhr.open('GET', 'cari_menu.php?keyword=' + keyword.value, true); xhr.send();
        });
    }
</script>

</body>
</html>
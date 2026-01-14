<?php
session_start();
include 'koneksi.php';

// --- LOGIKA 1: HAPUS ITEM ---
if (isset($_GET['del'])) {
    $id = $_GET['del'];
    if(isset($_SESSION['cart'][$id])) {
        unset($_SESSION['cart'][$id]);
        $_SESSION['cart'] = array_values($_SESSION['cart']);
    }
    header("Location: keranjang.php"); exit;
}

// --- LOGIKA 2: UPDATE QTY (+/-) ---
if (isset($_POST['update_qty'])) {
    $index = $_POST['index'];
    $mode = $_POST['mode'];

    if ($mode == 'plus') {
        $_SESSION['cart'][$index]['qty']++;
    } elseif ($mode == 'minus') {
        if ($_SESSION['cart'][$index]['qty'] > 1) {
            $_SESSION['cart'][$index]['qty']--;
        } else {
            unset($_SESSION['cart'][$index]);
            $_SESSION['cart'] = array_values($_SESSION['cart']);
        }
    }
    header("Location: keranjang.php"); exit;
}

// --- LOGIKA 3: PROSES CHECKOUT (UPDATE DENGAN LOKASI) ---
if (isset($_POST['checkout'])) {
    if (!isset($_SESSION['user_login'])) {
        echo "<script>alert('Silakan Login dahulu.'); window.location='login_user.php';</script>";
        exit;
    }
    if (empty($_SESSION['cart'])) {
        echo "<script>alert('Keranjang kosong!'); window.location='index.php';</script>";
        exit;
    }

    $user_id = $_SESSION['user_id'];
    $total_final = $_POST['total_final'];
    $payment_method = $_POST['payment_method'];
    
    // AMBIL INPUT LOKASI / MEJA (Sanitize agar aman)
    $location_note = htmlspecialchars($_POST['location_note']); 

    // Simpan ke Database (Kolom location_note sudah ditambahkan)
    $queryTrans = "INSERT INTO transactions (user_id, total_price, status, location_note, payment_method, created_at) 
                   VALUES ('$user_id', '$total_final', 'pending', '$location_note', '$payment_method', NOW())";
    
    if (mysqli_query($conn, $queryTrans)) {
        $transaction_id = mysqli_insert_id($conn);

        foreach ($_SESSION['cart'] as $item) {
            $prod_id = $item['id'];
            $prod_name = $item['name'];
            $qty = $item['qty'];
            $subtotal = $item['price'] * $qty;

            mysqli_query($conn, "INSERT INTO transaction_details (transaction_id, product_id, product_name, qty, subtotal) 
                                 VALUES ('$transaction_id', '$prod_id', '$prod_name', '$qty', '$subtotal')");
        }

        unset($_SESSION['cart']);
        echo "<script>alert('Pesanan Berhasil!'); window.location='nota.php?id=$transaction_id';</script>";
        exit;
    } else {
        echo "<script>alert('Gagal Checkout: " . mysqli_error($conn) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Keranjang - Coffee Jaws</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Poppins', sans-serif; }
        .card-cart { border: none; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        .total-box { background: #fff; padding: 20px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); position: sticky; top: 100px; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-dark py-3 mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php"><i class="bi bi-arrow-left"></i> Kembali ke Menu</a>
    </div>
</nav>

<div class="container pb-5">
    <?php if (empty($_SESSION['cart'])): ?>
        <div class="text-center py-5">
            <h3 class="fw-bold">Keranjang Kosong</h3>
            <a href="index.php" class="btn btn-warning rounded-pill px-4 mt-2">Pesan Sekarang</a>
        </div>
    <?php else: ?>
        <div class="row">
            <div class="col-md-8">
                <div class="card card-cart p-4 mb-3">
                    <h5 class="fw-bold mb-4">Pesanan Anda</h5>
                    <?php 
                    $grand_total = 0;
                    foreach ($_SESSION['cart'] as $key => $item): 
                        $subtotal = $item['price'] * $item['qty'];
                        $grand_total += $subtotal;
                    ?>
                    <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                        <div class="flex-grow-1">
                            <h6 class="fw-bold mb-0"><?= $item['name'] ?></h6>
                            <small class="text-muted">Rp <?= number_format($item['price']) ?> x <?= $item['qty'] ?></small>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                             <form method="post" class="d-inline">
                                <input type="hidden" name="index" value="<?= $key ?>">
                                <input type="hidden" name="mode" value="minus">
                                <button type="submit" name="update_qty" class="btn btn-sm btn-outline-secondary"><i class="bi bi-dash"></i></button>
                            </form>
                            <span class="fw-bold"><?= $item['qty'] ?></span>
                            <form method="post" class="d-inline">
                                <input type="hidden" name="index" value="<?= $key ?>">
                                <input type="hidden" name="mode" value="plus">
                                <button type="submit" name="update_qty" class="btn btn-sm btn-outline-dark"><i class="bi bi-plus"></i></button>
                            </form>
                        </div>
                        <div class="text-end ms-3" style="width: 100px;">
                            <span class="fw-bold text-primary">Rp <?= number_format($subtotal) ?></span><br>
                            <a href="keranjang.php?del=<?= $key ?>" class="text-danger small text-decoration-none">Hapus</a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="col-md-4">
                <div class="total-box">
                    <h5 class="fw-bold mb-3">Ringkasan</h5>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="fw-bold fs-5">Total Bayar</span>
                        <span class="fw-bold fs-5 text-primary">Rp <?= number_format($grand_total) ?></span>
                    </div>

                    <form method="post">
                        <input type="hidden" name="total_final" value="<?= $grand_total ?>">
                        
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Lokasi / Nomor Meja</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-geo-alt-fill"></i></span>
                                <input type="text" name="location_note" class="form-control" placeholder="Cth: Meja 5 / Lantai 2" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Metode Pembayaran</label>
                            <select name="payment_method" class="form-select bg-light" required>
                                <option value="cash">💵 Cash (Bayar di Kasir)</option>
                                <option value="non-cash">💳 Non-Cash (QRIS / Transfer)</option>
                            </select>
                        </div>

                        <?php if(isset($_SESSION['user_login'])): ?>
                            <button type="submit" name="checkout" class="btn btn-dark w-100 py-3 fw-bold rounded-pill shadow">Checkout</button>
                        <?php else: ?>
                            <a href="login_user.php" class="btn btn-warning w-100 py-3 fw-bold rounded-pill">Login Dulu</a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
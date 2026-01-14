<?php
session_start();
include 'koneksi.php';

// Cek Login Admin (Opsional, aktifkan jika sudah ada sistem login admin)
// if (!isset($_SESSION['admin_login'])) { header("Location: login.php"); exit; }

if (!isset($_GET['id'])) {
    header("Location: admin.php"); // Kembali ke dashboard jika tidak ada ID
    exit;
}

$id = $_GET['id'];

// 1. Ambil Data Utama Order
$queryOrder = mysqli_query($conn, "SELECT * FROM orders WHERE id = '$id'");
$order = mysqli_fetch_assoc($queryOrder);

// 2. Ambil Rincian Item (Dari tabel order_items)
$queryItems = mysqli_query($conn, "SELECT * FROM order_items WHERE order_id = '$id'");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Detail Pesanan #<?= $order['id'] ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow border-0">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Detail Pesanan #<?= $order['id'] ?></h5>
            <a href="admin.php" class="btn btn-sm btn-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
        </div>
        <div class="card-body">
            
            <div class="row mb-4">
                <div class="col-md-6">
                    <h6 class="text-muted">Informasi Pelanggan</h6>
                    <table class="table table-sm table-borderless">
                        <tr><td width="150">Nama</td><td>: <strong><?= $order['customer_name'] ?></strong></td></tr>
                        <tr><td>Tanggal</td><td>: <?= $order['created_at'] ?></td></tr>
                        <tr><td>Metode Bayar</td><td>: <span class="badge bg-info text-dark"><?= strtoupper($order['payment_method']) ?></span></td></tr>
                        <tr><td>Status</td><td>: <span class="badge bg-success"><?= strtoupper($order['status']) ?></span></td></tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <h6 class="text-muted">Alamat Pengiriman / Meja</h6>
                    <div class="alert alert-warning">
                        <i class="bi bi-geo-alt-fill"></i> <?= nl2br($order['delivery_address']) ?>
                    </div>
                </div>
            </div>

            <h6 class="text-muted">Barang yang Dipesan</h6>
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Nama Menu</th>
                        <th class="text-end">Harga</th>
                        <th class="text-center">Jumlah (Qty)</th>
                        <th class="text-end">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $grand_total = 0;
                    while($item = mysqli_fetch_assoc($queryItems)): 
                        $grand_total += $item['subtotal'];
                    ?>
                    <tr>
                        <td><?= $item['product_name'] ?></td>
                        <td class="text-end">Rp <?= number_format($item['price']) ?></td>
                        <td class="text-center"><?= $item['qty'] ?></td>
                        <td class="text-end">Rp <?= number_format($item['subtotal']) ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3" class="text-end">TOTAL BAYAR</th>
                        <th class="text-end text-success fs-5">Rp <?= number_format($order['total_amount']) ?></th>
                    </tr>
                </tfoot>
            </table>

            <div class="mt-4 text-end">
                <button onclick="window.print()" class="btn btn-outline-dark me-2"><i class="bi bi-printer"></i> Cetak Pesanan</button>
            </div>

        </div>
    </div>
</div>

</body>
</html>
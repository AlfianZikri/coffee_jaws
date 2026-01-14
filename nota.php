<?php
session_start();
include 'koneksi.php';

// Cek Login
if (!isset($_SESSION['user_login'])) {
    header("Location: login_user.php"); exit;
}

if (!isset($_GET['id'])) {
    header("Location: index.php"); exit;
}

$id_transaksi = $_GET['id'];
$id_user = $_SESSION['user_id'];

// 1. Ambil Data Transaksi + JOIN USER (Agar dapat nama user)
$queryTrans = mysqli_query($conn, "
    SELECT transactions.*, users.name AS user_name 
    FROM transactions 
    JOIN users ON transactions.user_id = users.id 
    WHERE transactions.id = '$id_transaksi' AND transactions.user_id = '$id_user'
");
$data = mysqli_fetch_assoc($queryTrans);

if (!$data) {
    echo "<script>alert('Data transaksi tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}

// 2. Ambil Detail Barang
$queryDetail = mysqli_query($conn, "SELECT * FROM transaction_details WHERE transaction_id = '$id_transaksi'");

// Logika Status Badge
$statusRaw = strtolower($data['status']);
if ($statusRaw == 'lunas') {
    $badgeStatus = '<span class="badge bg-success py-2 px-3 rounded-pill"><i class="bi bi-check-circle-fill"></i> LUNAS</span>';
} else {
    $badgeStatus = '<span class="badge bg-warning text-dark py-2 px-3 rounded-pill"><i class="bi bi-hourglass-split"></i> PENDING</span>';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nota #<?= $id_transaksi ?> - Coffee Jaws</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    <style>
        body {
            background-color: #f0f2f5;
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .invoice-card {
            background: #fff;
            width: 100%;
            max-width: 450px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
            position: relative;
        }
        .invoice-header {
            background-color: #1a1a1a;
            color: white;
            padding: 25px 20px;
            text-align: center;
            border-bottom: 5px solid #6F4E37;
        }
        .invoice-body { padding: 30px 25px; }
        .dashed-line { border-top: 2px dashed #ddd; margin: 15px 0; }
        .table-items td { padding: 8px 0; font-size: 0.9rem; }
        .total-row td { border-top: 2px solid #333; font-weight: bold; padding-top: 15px; font-size: 1.1rem; }
        @media print {
            body { background-color: white; }
            .no-print { display: none !important; }
            .invoice-card { box-shadow: none; border: 1px solid #ddd; }
        }
    </style>
</head>
<body>

<div class="invoice-card">
    
    <div class="invoice-header">
        <h3 class="fw-bold mb-1" style="font-family: 'Lora', serif;"><i class="bi bi-cup-hot-fill"></i> COFFEE JAWS</h3>
        <p class="mb-0 small opacity-75">Jalan Kopi gacor No. 888, Spanyol</p>
    </div>

    <div class="invoice-body">
        
        <div class="text-center mb-4">
            <h6 class="text-muted small">TOTAL PEMBAYARAN</h6>
            <h1 class="fw-bold text-dark mb-3">Rp <?= number_format($data['total_price']) ?></h1>
            <?= $badgeStatus ?>
        </div>

        <div class="bg-light p-3 rounded mb-3 small">
            <div class="d-flex justify-content-between mb-1">
                <span class="text-muted">No. Order</span>
                <span class="fw-bold">#INV-<?= str_pad($data['id'], 5, '0', STR_PAD_LEFT) ?></span>
            </div>
            <div class="d-flex justify-content-between mb-1">
                <span class="text-muted">Tanggal</span>
                <span class="fw-bold"><?= date('d/m/y H:i', strtotime($data['created_at'])) ?></span>
            </div>
            <div class="dashed-line"></div>
            
            <div class="d-flex justify-content-between mb-1">
                <span class="text-muted">Nama Pelanggan</span>
                <span class="fw-bold text-uppercase"><?= htmlspecialchars($data['user_name']) ?></span>
            </div>
            <div class="d-flex justify-content-between">
                <span class="text-muted">Lokasi / Meja</span>
                <span class="fw-bold text-primary"><i class="bi bi-geo-alt-fill"></i> <?= htmlspecialchars($data['location_note']) ?></span>
            </div>
        </div>

        <div class="dashed-line"></div>

        <table class="table table-borderless table-items w-100 mb-0">
            <tbody>
                <?php while($row = mysqli_fetch_assoc($queryDetail)): ?>
                <tr>
                    <td class="text-start">
                        <div class="fw-bold text-dark"><?= $row['product_name'] ?></div>
                    </td>
                    <td class="text-center text-muted">x<?= $row['qty'] ?></td>
                    <td class="text-end fw-bold">Rp <?= number_format($row['subtotal']) ?></td>
                </tr>
                <?php endwhile; ?>
                
                <tr class="total-row">
                    <td colspan="2">TOTAL AKHIR</td>
                    <td class="text-end">Rp <?= number_format($data['total_price']) ?></td>
                </tr>
            </tbody>
        </table>

        <div class="text-center mt-5 mb-4">
            <p class="small text-muted mb-0">Terima kasih telah berkunjung ke</p>
            <p class="fw-bold text-dark">Coffee Jaws Jakarta</p>
        </div>

        <div class="d-grid gap-2 no-print">
            <a href="https://wa.me/6281234567890?text=Halo%20Admin,%20saya%20sudah%20order%20(Inv:%20<?= $data['id'] ?>)%20di%20<?= $data['location_note'] ?>.%20Mohon%20diproses." 
               class="btn btn-success" target="_blank">
               <i class="bi bi-whatsapp"></i> Konfirmasi WA
            </a>
            <div class="d-flex gap-2">
                <button onclick="window.print()" class="btn btn-dark w-50"><i class="bi bi-printer"></i> Cetak</button>
                <a href="index.php" class="btn btn-outline-secondary w-50">Menu</a>
            </div>
        </div>

    </div>
</div>

</body>
</html>
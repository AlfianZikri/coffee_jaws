<?php
session_start();
include 'koneksi.php';

// 1. Cek Login
if (!isset($_SESSION['user_login'])) {
    header("Location: login_user.php"); exit;
}

$id_user = $_SESSION['user_id'];
$errorMsg = "";
$successMsg = "";

// 2. LOGIKA UPDATE
// Ganti pengecekan dari 'isset($_POST['simpan'])' menjadi cek request method
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $password = $_POST['password'];
    
    // Logika Password
    $passQuery = "";
    if (!empty($password)) {
        $passQuery = ", password = '$password'";
    }

    // Logika Upload Foto
    $fotoQuery = "";
    
    // Pastikan user benar-benar memilih file
    if (isset($_FILES['foto']) && $_FILES['foto']['name'] != "") {
        
        $fotoName = $_FILES['foto']['name'];
        $fotoTmp = $_FILES['foto']['tmp_name'];
        $fotoError = $_FILES['foto']['error'];

        if ($fotoError === 0) {
            // Buat nama file unik
            $ext = pathinfo($fotoName, PATHINFO_EXTENSION);
            $fotobaru = "user_" . $id_user . "_" . time() . "." . $ext;
            $path = "uploads/" . $fotobaru;

            if (move_uploaded_file($fotoTmp, $path)) {
                // Hapus foto lama
                $qOld = mysqli_query($conn, "SELECT photo FROM users WHERE id='$id_user'");
                $dOld = mysqli_fetch_assoc($qOld);
                if ($dOld['photo'] && file_exists($dOld['photo'])) {
                    unlink($dOld['photo']);
                }

                $fotoQuery = ", photo = '$path'";
                $_SESSION['user_photo'] = $path; // Update Session
            } else {
                $errorMsg = "Gagal memindahkan file. Cek izin folder uploads.";
            }
        } else {
            $errorMsg = "Error Upload: Kode " . $fotoError;
        }
    }

    // Jalankan Query UPDATE jika tidak ada error
    if ($errorMsg == "") {
        $queryUpdate = "UPDATE users SET name = '$nama' $passQuery $fotoQuery WHERE id = '$id_user'";
        
        if (mysqli_query($conn, $queryUpdate)) {
            $_SESSION['user_name'] = $nama;
            
            // Redirect agar tidak submit ulang saat refresh
            echo "<script>alert('Profil Berhasil Diupdate!'); window.location='profil.php';</script>";
            exit;
        } else {
            $errorMsg = "Gagal Database: " . mysqli_error($conn);
        }
    }
}

// 3. Ambil Data Terbaru
$query = mysqli_query($conn, "SELECT * FROM users WHERE id = '$id_user'");
$user = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Profil - Coffee Jaws</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Poppins', sans-serif; }
        .profile-pic { width: 150px; height: 150px; object-fit: cover; border-radius: 50%; border: 5px solid white; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-dark p-3 mb-4">
    <div class="container">
        <a class="navbar-brand" href="index.php"><i class="bi bi-arrow-left"></i> Kembali ke Menu</a>
    </div>
</nav>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow p-4">
                <h3 class="text-center mb-4 fw-bold">Pengaturan Profil</h3>
                
                <?php if($errorMsg): ?>
                    <div class="alert alert-danger"><?= $errorMsg ?></div>
                <?php endif; ?>

                <form method="post" enctype="multipart/form-data">
                    
                    <input type="hidden" name="trigger_save" value="true">

                    <div class="text-center mb-4">
                        <?php 
                            $fotoProfil = ($user['photo'] != "") ? $user['photo'] : "https://cdn-icons-png.flaticon.com/512/149/149071.png"; 
                        ?>
                        <img src="<?= $fotoProfil ?>?v=<?= time() ?>" class="profile-pic mb-3">
                        <br>
                        
                        <label class="btn btn-sm btn-outline-primary rounded-pill">
                            <i class="bi bi-camera"></i> Ganti Foto
                            <input type="file" name="foto" style="display: none;" onchange="this.form.submit()"> 
                        </label>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" value="<?= $user['name'] ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Password Baru</label>
                        <input type="password" name="password" class="form-control" placeholder="Isi hanya jika ingin mengganti password">
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-dark btn-lg">Simpan Perubahan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>
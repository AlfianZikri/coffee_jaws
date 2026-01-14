<?php
session_start();
include 'koneksi.php';

// Jika sudah login, lempar ke index
if (isset($_SESSION['user_login'])) {
    header("Location: index.php");
    exit;
}

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email'");

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        if (password_verify($password, $row['password'])) {
            // Set Session User
            $_SESSION['user_login'] = true;
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $row['name'];
            
            header("Location: index.php");
            exit;
        }
    }
    $error = true;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Login Pelanggan - Coffee Jaws</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: url('https://images.unsplash.com/photo-1497935586351-b67a49e012bf?w=1000&auto=format&fit=crop') no-repeat center; background-size: cover; display: flex; align-items: center; min-height: 100vh; }
        .overlay { background-color: rgba(0,0,0,0.5); position: absolute; top:0; bottom:0; left:0; right:0; }
        .card { position: relative; z-index: 2; border-radius: 15px; }
    </style>
</head>
<body>
    <div class="overlay"></div>
    <div class="container d-flex justify-content-center">
        <div class="card p-4 shadow-lg" style="width: 380px;">
            <div class="text-center mb-4">
                <h3>🦈 Coffee Jaws</h3>
                <p class="text-muted">Login untuk memesan</p>
            </div>

            <?php if(isset($error)): ?>
                <div class="alert alert-danger text-center">Email atau Password salah!</div>
            <?php endif; ?>

            <form method="post">
                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" name="login" class="btn btn-dark w-100">Masuk</button>
            </form>
            <div class="text-center mt-3">
                <small>Belum punya akun? <a href="register.php">Daftar disini</a></small><br>
                <small><a href="index.php" class="text-muted">← Kembali ke Menu</a></small>
            </div>
        </div>
    </div>
</body>
</html>
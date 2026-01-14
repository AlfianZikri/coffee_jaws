<?php
session_start();
include 'koneksi.php';

if (isset($_SESSION['login'])) {
    header("Location: admin.php");
    exit;
}

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM admins WHERE username = '$username'");
    
    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        if (password_verify($password, $row['password'])) {
            $_SESSION['login'] = true;
            $_SESSION['admin_name'] = $row['username'];
            header("Location: admin.php");
            exit;
        }
    }
    $error = true;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Login Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>body { display: flex; align-items: center; height: 100vh; background: #eee; }</style>
</head>
<body>
<div class="container d-flex justify-content-center">
    <div class="card p-4 shadow" style="width: 400px;">
        <h3 class="text-center mb-3">🦈 Admin Login</h3>
        <?php if(isset($error)) echo "<div class='alert alert-danger'>Username/Password salah!</div>"; ?>
        <form method="post">
            <input type="text" name="username" class="form-control mb-3" placeholder="Username" required autofocus>
            <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
            <button type="submit" name="login" class="btn btn-primary w-100">Masuk</button>
        </form>
        <a href="index.php" class="d-block text-center mt-3">Kembali ke Menu</a>
    </div>
</div>
</body>
</html>
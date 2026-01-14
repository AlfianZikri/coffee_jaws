<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }
include 'koneksi.php';

$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : '';

if ($action == 'add') {
    $name = $_POST['name']; $cat = $_POST['category']; $price = $_POST['price']; $desc = $_POST['description'];
    
    // Upload File
    $foto = time() . '_' . $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];
    move_uploaded_file($tmp, "uploads/" . $foto);

    $query = "INSERT INTO products (name, category, price, image, description) VALUES ('$name', '$cat', '$price', '$foto', '$desc')";
    mysqli_query($conn, $query);
    header("Location: admin.php");

} elseif ($action == 'edit') {
    $id = $_POST['id']; $name = $_POST['name']; $cat = $_POST['category']; $price = $_POST['price']; $desc = $_POST['description'];
    $foto = $_POST['old_image'];

    if ($_FILES['foto']['name'] != "") {
        $foto = time() . '_' . $_FILES['foto']['name'];
        move_uploaded_file($_FILES['foto']['tmp_name'], "uploads/" . $foto);
        // Hapus foto lama jika bukan URL
        if (!filter_var($_POST['old_image'], FILTER_VALIDATE_URL) && file_exists("uploads/" . $_POST['old_image'])) {
            unlink("uploads/" . $_POST['old_image']);
        }
    }
    
    $query = "UPDATE products SET name='$name', category='$cat', price='$price', image='$foto', description='$desc' WHERE id=$id";
    mysqli_query($conn, $query);
    header("Location: admin.php");

} elseif ($action == 'delete') {
    $id = $_GET['id'];
    $img = $_GET['img'];
    
    if (!filter_var($img, FILTER_VALIDATE_URL) && file_exists("uploads/" . $img)) {
        unlink("uploads/" . $img);
    }
    mysqli_query($conn, "DELETE FROM products WHERE id=$id");
    header("Location: admin.php");
}
?>
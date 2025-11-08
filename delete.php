<?php
include_once 'db.php';

if (isset($_GET["id"])) {
    $product = mysqli_real_escape_string($conn, $_GET['id']);

    $sql = "SELECT * FROM `products` WHERE id = '$product'";
    $productId = mysqli_query($conn, $sql);
    if (mysqli_num_rows($productId) > 0) {
        $deleteProduct = "DELETE FROM `products` WHERE  id = '$product'";
        $result = mysqli_query($conn, $deleteProduct);
        if ($result) {
            header("Location: admin.php");
            exit();
        }
    }
}






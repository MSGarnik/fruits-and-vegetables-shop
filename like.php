<?php
include_once 'db.php';

// Проверяем соединение
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Получаем данные из GET-запроса
$productId = $_GET['id'];
$action = $_GET['action'];

if ($action == 'like') {
    // Получаем текущий статус лайка
    $sqlSelectLike = "SELECT product_like FROM products WHERE id = '$productId'";
    $result = $conn->query($sqlSelectLike);
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $val = $row["product_like"] == 0 ? 1 : 0;

        // Обновляем статус лайка
        $sqlUpdateLike = "UPDATE products SET product_like = '$val' WHERE id = '$productId'";
        if ($conn->query($sqlUpdateLike) === TRUE) {
            echo "Success: Like status updated to " . $val;
        } else {
            echo "Error updating record: " . $conn->error;
        }
    } else {
        echo "No record found for product ID " . $productId;
    }
} else {
    echo "Invalid action";
}

$conn->close();
?>
<?php
include_once "db.php";

$name = $price = $saleValue = $sale = $unit = $productType = "";
$nameErr = $priceErr = $productImgErr = $saleErr = $unitErr = $productTypeErr = "";
$targetDir = "./img/";
$productImg = basename($_FILES["productImg"]["name"]);
$targetFilePath = $targetDir . $productImg;
$fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["save"])) {
        // validation name
        if (empty($_POST["name"])) {
            $nameErr = "Name is required";
        } elseif (!preg_match("/^[a-zA-Z\s]*$/", $_POST["name"])) {
            $nameErr = "Only letters and white space allowed";
        } else {
            $name = trim($_POST["name"]);
        }

        // validation price
        if (empty($_POST["price"])) {
            $priceErr = "Price is required";
        } elseif (!is_numeric($_POST["price"])) {
            $priceErr = "Only numbers";
        } else {
            $price = trim($_POST["price"]) . "դր";
        }

        // validation file
        if (!empty($productImg)) {
            $allowTypes = array('jpg', 'png', 'jpeg', 'gif', 'pdf');
            if (in_array($fileType, $allowTypes)) {
                if (move_uploaded_file($_FILES["productImg"]["tmp_name"], $targetFilePath)) {
                    // File upload successful
                } else {
                    $productImgErr = "Sorry, there was an error uploading your file.";
                }
            } else {
                $productImgErr = "Sorry, only JPG, JPEG, PNG, GIF, & PDF files are allowed to upload.";
            }
        } else {
            $productImgErr = "Product image is required.";
        }

        // validation sale
        if (empty($_POST["saleValue"])) {
            $sale = 0;
        } elseif (!is_numeric($_POST["saleValue"])) {
            $saleErr = "Only numbers";
        } else {
            $sale = $_POST["saleValue"];
        }

        // validation unit
        if (empty($_POST["unit"])) {
            $unitErr = "Unit is required";
        } else {
            $unit = $_POST["unit"];
        }

        // validation product type
        if (empty($_POST["productType"])) {
            $productTypeErr = "Product type is required";
        } else {
            $productType = $_POST["productType"];
        }

        if (empty($nameErr) && empty($priceErr) && empty($unitErr) && empty($productTypeErr) && empty($productImgErr)) {
            $insert = "INSERT INTO `products` (`product_name`, `product_price`, `product_image`, `product_sale`, `product_unit`, `product_type`) 
                      VALUES ('$name', '$price', '$productImg', '$sale', '$unit', '$productType')";
            if (mysqli_query($conn, $insert)) {
                $status = "The product has been added successfully.";
            } else {
                $status = "Error: " . mysqli_error($conn);
            }
        }
    }
    header("location: admin.php?status=" . urlencode($status) . "&nameErr=" . urlencode($nameErr) . "&priceErr=" . urlencode($priceErr) . "&productImgErr=" . urlencode($productImgErr) . "&saleErr=" . urlencode($saleErr) . "&unitErr=" . urlencode($unitErr) . "&productTypeErr=" . urlencode($productTypeErr));
    exit();
}

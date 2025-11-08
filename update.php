<?php
include_once 'db.php';

$currentUrl = $_SERVER['HTTP_REFERER'];

if (isset($_POST["edit_sale"]) || isset($_POST["edit_price"]) || isset($_POST["edit_name"]) || isset($_FILES["edit_img"]["name"]) || isset($_POST["edit_unit"]) || isset($_POST["edit_productType"]) || isset($_GET["id"]) || isset($_GET["action"])) {
    $productId = isset($_POST['product_id']) ? $_POST['product_id'] : $_GET["id"];
    $action = isset($_GET["action"]) ? $_GET["action"] : '';

    $sql = "SELECT * FROM products WHERE id = '$productId'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);

        if ($action == 'buy') {
            $val = $row["product_buy"] = 1;
            $sqlUpdateBuy = "UPDATE products SET product_buy = '$val' WHERE id = '$productId'";
            if (!mysqli_query($conn, $sqlUpdateBuy)) {
                exit();
            }
        } elseif ($action == 'del') {
            $val = $row["product_buy"] = 0;
            $sqlUpdateBuy = "UPDATE products SET product_buy = '$val' WHERE id = '$productId'";
            if (!mysqli_query($conn, $sqlUpdateBuy)) {  
            }
        }  else {
            if (!empty($_POST["edit_name"]) && preg_match("/^[a-zA-Z\s]*$/", $_POST["edit_name"])) {
                $newName = mysqli_real_escape_string($conn, $_POST["edit_name"]);
                $sqlUpdateName = "UPDATE products SET product_name = '$newName' WHERE id = '$productId'";
                if (!mysqli_query($conn, $sqlUpdateName)) {
                    exit();
                }
            }

            if (!empty($_POST["edit_price"]) && is_numeric($_POST["edit_price"])) {
                $newPrice = mysqli_real_escape_string($conn, $_POST["edit_price"]);
                $sqlUpdatePrice = "UPDATE products SET product_price = '$newPrice' WHERE id = '$productId'";
                if (!mysqli_query($conn, $sqlUpdatePrice)) {
                    exit();
                }
            }

            if (!empty($_FILES["edit_img"]["name"])) {
                $targetDir = "./img/";
                $productImg = basename($_FILES["edit_img"]["name"]);
                $targetFilePath = $targetDir . $productImg;
                $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);

                $allowTypes = array('jpg', 'png', 'jpeg', 'gif', 'pdf');
                if (in_array($fileType, $allowTypes)) {
                    if (move_uploaded_file($_FILES["edit_img"]["tmp_name"], $targetFilePath)) {
                        $sqlUpdateImg = "UPDATE products SET product_image = '$productImg' WHERE id = '$productId'";
                        if (!mysqli_query($conn, $sqlUpdateImg)) {
                            exit();
                        }
                    }
                }
            }

            if (!empty($_POST["edit_sale"]) && is_numeric($_POST["edit_sale"]) && $_POST["edit_sale"] < 100) {
                $newSale = mysqli_real_escape_string($conn, $_POST["edit_sale"]);
                $sqlUpdateSale = "UPDATE products SET product_sale = '$newSale' WHERE id = '$productId'";
                if (!mysqli_query($conn, $sqlUpdateSale)) {
                    exit();
                }
            }

            if (!empty($_POST["edit_unit"])) {
                $newUnit = mysqli_real_escape_string($conn, $_POST["edit_unit"]);
                $sqlUpdateUnit = "UPDATE products SET product_unit = '$newUnit' WHERE id = '$productId'";
                if (!mysqli_query($conn, $sqlUpdateUnit)) {
                    exit();
                }
            }

            if (!empty($_POST["edit_productType"])) {
                $newProductType = mysqli_real_escape_string($conn, $_POST["edit_productType"]);
                $sqlUpdateProductType = "UPDATE products SET product_type = '$newProductType' WHERE id = '$productId'";
                if (!mysqli_query($conn, $sqlUpdateProductType)) {
                    exit();
                }
            }
        }

        header("Location: $currentUrl");
        exit();
    }
}

mysqli_close($conn);

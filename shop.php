<?php
include_once 'db.php';
$currentUrl = $_SERVER['HTTP_REFERER'];
$id = $_GET["id"];

if (isset($_GET["id"]) && isset($_GET["action"])) {
    if ($_GET["action"] == "del") {
        $sql = "DELETE FROM `shop` WHERE id = '$id'";
        $result = mysqli_query($conn, $sql);
        if ($result) {
            header("Location: $currentUrl");
        }
    }
} else {
    $sql = "SELECT * FROM products WHERE id = '$id'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);

        $name = $row["product_name"];
        $price = $row["product_price"];
        $img = $row["product_image"];
        $qashValue = floatval($_GET["qash"]);
        $arjeq = floatval($_GET["arjeq"]);
        $unit = isset($_GET["unit"]) ? $_GET["unit"] : '';

        if (!empty($name) && !empty($price) && !empty($img) && !empty($qashValue) && !empty($arjeq)) {
            $sql = "SELECT * FROM shop WHERE name = '$name'";
            $result = mysqli_query($conn, $sql);

            if (mysqli_num_rows($result) > 0) {
                $row = mysqli_fetch_assoc($result);
                $currentQash = floatval($row["qash"]);
                $currentArjeq = floatval($row["arjeq"]);

                $qashValue += $currentQash;
                $arjeq += $currentArjeq;

                $qashFormatted = $unit == "kilograms" ? number_format($qashValue, 1) . "kg" : intval($qashValue) . "pc";

                $sql = "UPDATE `shop` SET `qash`='$qashFormatted', `arjeq`='$arjeq' WHERE name='$name'";
            } else {
                $qashFormatted = $unit == "kilograms" ? number_format($qashValue, 1) . "kg" : intval($qashValue) . "pc";

                $sql = "INSERT INTO `shop`(`name`, `price`, `img`, `qash`, `arjeq`) 
                VALUES ('$name','$price','$img','$qashFormatted','$arjeq')";
            }

            if (mysqli_query($conn, $sql)) {
                header("Location: $currentUrl");
            }
        }
    }
}


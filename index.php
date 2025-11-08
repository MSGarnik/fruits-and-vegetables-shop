<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fruits and Vegetables</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="./css/style.css">
    <style>
        td,
        th {
            border: 2px solid black;
        }
    </style>
</head>

<body>
    <?php include_once "db.php"; ?>
    <nav class="navbar sticky-top bg-secondary">
        <div class="container-fluid">
            <a class="navbar-brand mx-5 fw-bold text-info" href="index.php">Fruits and Vegetables</a>
            <div class="ms-auto">
                <a href="<?= isset($_GET['page']) ? '?page=' . $_GET['page'] . '&sale=0-50' : '?sale=0-50' ?>"
                    class="btn  btn-outline-info me-2">Sale 0-50 %</a>
                <a href="<?= isset($_GET['page']) ? '?page=' . $_GET['page'] . '&sale=50-99' : '?sale=50-99' ?>"
                    class="btn  btn-outline-info">Sale 50-99 %</a>
                <a href="<?= $_SERVER['REQUEST_URI'] . (strpos($_SERVER['REQUEST_URI'], '?') === false ? '?' : '&') . 'like=1' ?>"
                    class="btn btn-outline-info me-2"><i class="bi bi-hand-thumbs-up-fill"></i></a>
            </div>
            <button class="btn btn-primary ms-auto">
                <a class="text-white text-decoration-none"
                    href="<?= isset($_GET['sale']) ? '?sale=' . $_GET['sale'] . '&page=fruits' : '?page=fruits' ?>">Fruits</a>
            </button>
            <button class="btn btn-success mx-2">
                <a class="text-white text-decoration-none"
                    href="<?= isset($_GET['sale']) ? '?sale=' . $_GET['sale'] . '&page=herbs' : '?page=herbs' ?>">Herbs</a>
            </button>
            <button class="btn btn-danger me-2">
                <a class="text-white text-decoration-none"
                    href="<?= isset($_GET['sale']) ? '?sale=' . $_GET['sale'] . '&page=vegetables' : '?page=vegetables' ?>">Vegetables</a>
            </button>
            <a class="btn btn-outline-info me-2" type="button" data-bs-toggle="offcanvas"
                data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar" aria-label="Toggle navigation">
                <i class="bi bi-list-check"></i>
            </a>
            <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar"
                aria-labelledby="offcanvasNavbarLabel">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title text-info" id="offcanvasNavbarLabel">Shopping List</h5>
                    <button type="button text-info" class="btn-close" data-bs-dismiss="offcanvas"
                        aria-label="Close"></button>
                </div>
                <div class="offcanvas-body">
                    <?php
                    $sql = "SELECT * FROM shop";
                    $result = mysqli_query($conn, $sql);
                    $resultCheck = mysqli_num_rows($result);

                    ?>

                    <table border="2" width="100%" class="text-center">
                        <tr>
                            <th>Product</th>
                            <th>Name</th>
                            <th>Price</th>
                            <th>Unit</th>
                            <th>UnitPrice</th>
                            <th id="del">Delete</th>
                        </tr>
                        <?php
                        while ($row = mysqli_fetch_assoc($result)) {
                            $img = "./img/" . $row["img"];
                            ?>
                            <tr align="center">
                                <td><img src="<?= $img ?>" class="animation" style="width: 30%"></td>
                                <td><?= $row["name"] ?></td>
                                <td><?= $row["price"] ?>dr.</td>
                                <td><?= $row["qash"] ?></td>
                                <td><?= $row["arjeq"] ?>dr</td>
                                <td>
                                    <a href="shop.php?id=<?= $row["id"] ?>&action=del" class="btn border-0 p-0">
                                        <i class="bi bi-trash text-danger"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php
                        }
                        ?>
                        <tr>
                            <td colspan="6" class="fw-bold">
                                <?php
                                $sql = "SELECT SUM(arjeq) as total_arjeq FROM shop";
                                $result = mysqli_query($conn, $sql);
                                $totalArjeq = 0;
                                if ($result) {
                                    $row = mysqli_fetch_assoc($result);
                                    $totalArjeq = $row['total_arjeq'];
                                }
                                echo "Total :  " . $totalArjeq . "dram";
                                ?>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
            <a href="admin.php" class="btn btn-outline-danger fw-bold  me-1" role="button">
                Log In
            </a>
        </div>
    </nav>

    <div class="container-fluid p-5 mt-2">
        <div class="row">
            <?php
            $page = @$_GET["page"];
            $sale = @$_GET["sale"];
            $like = @$_GET["like"];

            $query = "SELECT * FROM products WHERE 1=1";

            if (!empty($page)) {
                $query .= " AND product_type = '$page'";
            }

            if (!empty($sale)) {
                if ($sale == "50-99") {
                    $query .= " AND product_sale >= 50 AND product_sale < 100";
                } else {
                    $query .= " AND product_sale < 50";
                }
            }

            if (!empty($like) && $like == 1) {
                $query .= " AND product_like > 0";
            }

            $result = mysqli_query($conn, $query);
            $resultCheck = mysqli_num_rows($result);
            if ($resultCheck > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $sale = $row["product_sale"];
                    $img = "./img/" . $row["product_image"];
                    $name = $row["product_name"];
                    $price = $row["product_price"];
                    $unit = $row["product_unit"];
                    $type = $row["product_type"];
                    $id = $row["id"];
                    $like = $row["product_like"];
                    if ($like == 0) {
                        $color = "text-dark";
                    } else {
                        $color = "text-danger";
                    }
                    ?>
                    <div class="col-lg-4 col-sm-6 mb-5 productCard <?= strtolower($type) ?>">
                        <div class="card mx-2 bg-info position-relative" data-sale="<?= $sale ?>" style="height: 530px">
                            <?php
                            if ($sale > 0) {
                                ?>
                                <img src="./img/sale.png" class="position-absolute top-0 start-100 translate-middle"
                                    style="width: 15%;" alt="Sale Icon">
                                <h5 class="position-absolute text-white top-0 start-100 translate-middle"><?= $sale . "%" ?>
                                </h5>
                                <?php
                            }
                            ?>
                            <div class="card-body">
                                <h4 class="card-title text-center text-uppercase"><?= $name ?></h4>
                                <h6 class="card-text text-center"><span class="price"><?= $price ?></span> dr</h6>
                                <div class="col-8 offset-2 d-flex justify-content-center align-items-center"
                                    style="height: 200px">
                                    <img src="<?= $img ?>" class="card-img-top mx-auto d-block animation" style="width: 70%"
                                        alt="<?= $name ?>">
                                </div>
                                <?php
                                if ($unit == "pieces") {
                                    ?>
                                    <div class="container mt-3 d-flex justify-content-center align-items-center"
                                        style="height: 100px;">
                                        <div class="row">
                                            <div class="col-3 d-flex flex-column align-items-center">
                                                <button class="btn btn-danger minus">- pc.</button>
                                            </div>
                                            <div class="col-6 d-flex justify-content-center align-items-center">
                                                <input type="text" name="input" class="inp form-control text-center" value="0.0"
                                                    disabled>
                                            </div>
                                            <div class="col-3 d-flex flex-column align-items-center">
                                                <button class="btn btn-success plus">+ pc.</button>
                                            </div>
                                        </div>
                                    </div>
                                    <?php
                                } else {
                                    ?>
                                    <div class="container mt-3" style="height: 100px;">
                                        <div class="row">
                                            <div class="col-3  d-flex flex-column align-items-center">
                                                <button class="btn btn-danger mb-2 minus">- kg.</button>
                                                <button class="btn btn-danger minusG">- gr.</button>
                                            </div>
                                            <div class="col-6 d-flex justify-content-center align-items-center">
                                                <input type="text" name="input" class="inp form-control text-center" value="0.0"
                                                    disabled>
                                            </div>
                                            <div class="col-3 d-flex flex-column align-items-center">
                                                <button class="btn btn-success mb-2 plus">+ kg.</button>
                                                <button class="btn btn-success plusG">+ gr.</button>
                                            </div>
                                        </div>
                                    </div>

                                    <?php
                                }
                                ?>
                                <div class="gin col-4 offset-4 bg-info-subtle rounded text-center text-danger-emphasis fw-bold">
                                    0.0</div>
                            </div>
                            <div class="container-fluid text-center h1">
                                <a class="href" href="shop.php?id=<?= $id ?>&unit=<?= $row["product_unit"] ?>"><i
                                        class="bi bi-cart-plus-fill"></i></a>
                            </div>
                            <a class="like-button" data-id="<?= $id ?>">
                                <i class="bi bi-suit-heart-fill m-2 <?= $color ?>"></i>
                            </a>
                        </div>
                    </div>

                    <?php
                }
            }
            ?>
        </div>
    </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"
        integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy"
        crossorigin="anonymous"></script>
    <script src="./js/jquery-3.7.1.min.js"></script>
    <script src="./js/script.js"></script>
</body>

</html>
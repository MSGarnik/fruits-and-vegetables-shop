<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>

<body>

    <?php if (!isset($_SESSION['admin_logged_in'])): ?>
        <div class="container col-lg-4 col-md-6 offset-lg-4 offset-md-3 mt-5">
            <h2 class="text-center text-info fw-bold m-3">Admin Log In</h2>
            <form action="processAdmin.php" method="POST"
                class="bg-secondary p-4 border border-dark border-opacity-25 rounded shadow-lg">
                <div class="mb-3 text-center">
                    <span class="text-success fs-5"><?= @$_GET['login'] ?></span>
                </div>
                <div class="mb-3">
                    <input type="text" class="form-control" id="usernameOrEmail" name="usernameOrEmail"
                        placeholder="Username or Email">
                    <div class="text-danger"><?= @$_GET['usernameOrEmailErr'] ?></div>
                </div>
                <div class="mb-3">
                    <input type="password" class="form-control" id="password" name="password" placeholder="Password">
                    <div class="text-danger"><?= @$_GET['passwordErr'] ?></div>
                </div>
                <button type="submit" name="submit" class="btn btn-info w-100">Log in</button>
            </form>
        </div>
    <?php else: ?>
        <nav class="navbar sticky-top bg-secondary">
            <div class="container-fluid">
                <a class="navbar-brand mx-5 fw-bold text-info" href="admin.php">Fruits and Vegetables</a>
                <div class="ms-auto">
                    <a href="admin.php<?= isset($_GET['page']) ? '?page=' . $_GET['page'] . '&sale=0-50' : '?sale=0-50' ?>"
                        class="btn  btn-outline-info me-2">Sale 0-50 %</a>
                    <a href="admin.php<?= isset($_GET['page']) ? '?page=' . $_GET['page'] . '&sale=50-99' : '?sale=50-99' ?>"
                        class="btn  btn-outline-info">Sale 50-99 %</a>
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
                <a href="logout.php?logout" class="btn btn-outline-danger fw-bold  me-1" role="button">
                    Log Out
                </a>
            </div>
        </nav>

        <div class="p-3">
            <form action="save.php" method="POST" enctype="multipart/form-data"
                class="bg-secondary m-2 p-4 border border-dark border-opacity-25 rounded shadow-lg position-relative">
                <div class="text-danger text-center"><?= @$_GET['status'] ?></div>
                <div class="mb-2">
                    <input type="text" name="name" placeholder="Product name">
                    <span class="text-danger"><?= @$_GET['nameErr'] ?></span>
                </div>
                <div class="mb-2">
                    <input type="text" name="price" placeholder="Product price">
                    <span class="text-danger"><?= @$_GET['priceErr'] ?></span>
                </div>
                <div class="mb-2">
                    <input type="file" name="productImg">
                    <span class="text-danger"><?= @$_GET['productImgErr'] ?></span>
                </div>
                <div class="mb-2">
                    <label class="form-check-label saleCheck" for="sale">Sale</label>
                    <input type="checkbox" name="sale" class="saleCheck">
                </div>
                <div class="mb-2 sale">
                    <input type="text" name="saleValue" placeholder="Sale with percent(%)">
                    <span class="text-danger"><?= @$_GET['saleErr'] ?></span>
                </div>
                <div class="mb-2">
                    <label for="pieces">Pieces</label>
                    <input type="radio" name="unit" value="pieces">
                    <label for="kilograms">Kilograms</label>
                    <input type="radio" name="unit" value="kilograms">
                    <span class="text-danger"><?= @$_GET['unitErr'] ?></span>
                </div>
                <div class="mb-2">
                    <label for="fruits">Fruits</label>
                    <input type="radio" name="productType" value="fruits">
                    <label for="vegetables">Vegetables</label>
                    <input type="radio" name="productType" value="vegetables">
                    <label for="herbs">Herbs</label>
                    <input type="radio" name="productType" value="herbs">
                    <span class="text-danger"><?= @$_GET['productTypeErr'] ?></span>
                </div>
                <button type="submit" name="save" class="btn btn-info position-absolute m-3 bottom-0 end-0">Add
                    Product</button>
            </form>

            <div class="container-fluid p-2 mt-4">
                <div class="row">
                    <?php
                    include_once "db.php";
                    $page = @$_GET["page"];
                    $sale = @$_GET["sale"];

                    if (!empty($page)) {
                        if (!isset($_GET["sale"])) {
                            $query = "SELECT * FROM products WHERE product_type = '$page'";
                        } elseif ($sale == "50-99") {
                            $query = "SELECT * FROM products WHERE product_type = '$page' AND product_sale >= 50 AND product_sale < 100";
                        } else {
                            $query = "SELECT * FROM products WHERE product_type = '$page' AND product_sale < 50 ";
                        }
                    } else {
                        if (!isset($_GET["sale"])) {
                            $query = "SELECT * FROM products";
                        } elseif ($sale == "50-99") {
                            $query = "SELECT * FROM products WHERE product_sale >= 50 AND product_sale < 100";
                        } else {
                            $query = "SELECT * FROM products WHERE  product_sale < 50 ";
                        }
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
                            $productType = $row["product_type"];
                            ?>
                            <div class="col-sm-6 col-lg-3 mb-3">
                                <div class="card m-2 bg-info p-2 position-relative">
                                    <?php
                                    if ($sale > 0) {
                                        ?>
                                        <img src="./img/sale.png" class="position-absolute top-0 start-100 translate-middle"
                                            style="width: 15%;" alt="Sale Icon">
                                        <h5 class="position-absolute text-white top-0 start-100 translate-middle">
                                            <?= $sale . "%" ?>
                                        </h5>
                                        <?php
                                    }
                                    ?>
                                    <div class="card-body">
                                        <h4 class="card-title text-center text-uppercase"><?= $name ?></h4>
                                        <h6 class="card-text text-center"><span class="price"><?= $price ?></span> դր</h6>
                                        <div class="col-8 offset-2 d-flex justify-content-center align-items-center"
                                            style="height: 200px">
                                            <img src="<?= $img ?>" class="card-img-top mx-auto d-block animation" style="width: 70%"
                                                alt="<?= $name ?>">
                                        </div>
                                        <div class="position-absolute bottom-0 start-0 m-2">
                                            <button class="btn btn-primary btn-sm edit-btn" data-bs-toggle="modal"
                                                data-bs-target="#editProductModal<?= $row['id'] ?>">
                                                Edit
                                            </button>
                                        </div>
                                        <div class="position-absolute bottom-0 end-0 m-2">
                                            <button class="btn btn-danger btn-sm delete-btn" data-bs-toggle="modal"
                                                data-bs-target="#confirmDeleteModal<?= $row['id'] ?>">
                                                Delete
                                            </button>
                                        </div>
                                        <div class="modal fade" id="confirmDeleteModal<?= $row['id'] ?>" tabindex="-1"
                                            aria-labelledby="confirmDeleteModalLabel<?= $row['id'] ?>" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header bg-danger text-white">
                                                        <h5 class="modal-title" id="confirmDeleteModalLabel<?= $row['id'] ?>">Delete
                                                            <?= $name ?></h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        Are you sure you want to delete product <?= $name ?>?
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">Cancel</button>
                                                        <a href="delete.php?id=<?= $row['id'] ?>"
                                                            class="btn btn-danger text-white">Delete</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="modal fade" id="editProductModal<?= $row['id'] ?>" tabindex="-1"
                                            aria-labelledby="editProductModalLabel<?= $row['id'] ?>" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content">
                                                    <form action="update.php" method="post" enctype="multipart/form-data">
                                                        <div class="modal-header bg-primary text-white">
                                                            <h5 class="modal-title" id="editProductModalLabel<?= $row['id'] ?>">Edit
                                                                <?= $name ?>
                                                            </h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                                aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <input type="hidden" name="product_id" value="<?= $row['id'] ?>">
                                                            <div class="mb-3">
                                                                <label for="editName<?= $row['id'] ?>"
                                                                    class="form-label">Name</label>
                                                                <input type="text" class="form-control"
                                                                    id="editName<?= $row['id'] ?>" name="edit_name"
                                                                    placeholder="Edit product name">
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="editPrice<?= $row['id'] ?>"
                                                                    class="form-label">Price</label>
                                                                <input type="text" class="form-control"
                                                                    id="editPrice<?= $row['id'] ?>" name="edit_price"
                                                                    placeholder="Edit product price">
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="editImage<?= $row['id'] ?>" class="form-label">Product
                                                                    image</label>
                                                                <input type="file" class="form-control"
                                                                    id="editImage<?= $row['id'] ?>" name="edit_img">
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="editSale<?= $row['id'] ?>"
                                                                    class="form-label">Sale</label>
                                                                <input type="text" class="form-control"
                                                                    id="editSale<?= $row['id'] ?>" name="edit_sale"
                                                                    placeholder="Edit product sale">
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="pieces">Pieces</label>
                                                                <input type="radio" name="edit_unit" value="pieces">
                                                                <label for="kilograms">Kilograms</label>
                                                                <input type="radio" name="edit_unit" value="kilograms">
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="fruits">Fruits</label>
                                                                <input type="radio" name="edit_productType" value="fruits">
                                                                <label for="vegetables">Vegetables</label>
                                                                <input type="radio" name="edit_productType" value="vegetables">
                                                                <label for="herbs">Herbs</label>
                                                                <input type="radio" name="edit_productType" value="herbs">
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">Close</button>
                                                            <button type="submit" class="btn btn-primary">Save changes</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <?php
                        }
                    }
                    ?>
                </div>
            </div>
        </div>
    <?php endif; ?>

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
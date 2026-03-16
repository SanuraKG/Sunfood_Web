<?php

include "connection.php";


?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wishlist | SUN FOODS</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="bootstrap.css">
    <link rel="stylesheet" href="style.css">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">


</head>
<style>
    body {
        background-color: #f8f9fa;
        padding: 20px 0;
    }

    .watchlist-container {
        background: white;
        border-radius: 10px;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        padding: 30px;
    }

    .product-img {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border-radius: 8px;
    }

    .table th {
        background-color: #f8f9fa;
        font-weight: 600;
        color: #495057;
    }

    .btn-group-actions {
        gap: 8px;
    }

    .price {
        font-size: 1.1rem;
        font-weight: 600;
        color: #198754;
    }

    .remove-btn {
        cursor: pointer;
        color: #dc3545;
        transition: color 0.3s;
    }

    .remove-btn:hover {
        color: #bb2d3b;
    }
</style>

<body>
    <?php
    include "header.php";

    if (isset($_SESSION["u"])) {
        $user = $_SESSION["u"]["email"];

    ?>


        <div class="container-fluid" style="background-color: #0339fc;">
            <div class="row">
                <div class="col-12">
                    <div class="d-flex flex-column align-items-center mt-3 py-3">

                        <h1 class="text-center text-light">Wishlist</h1>

                        <button class="btn btn-secondary mb-3"><a href="home.php" class="text-decoration-none text-dark"><i class="bi bi-house"></i> &nbsp; Back to Home</a></button>
                    </div>
                </div>
            </div>
        </div>
        <?php
        $wishlistCheck_rs = Database::search("SELECT * FROM `wishlist` WHERE `user_email`='" . $user . "'");
        $wish_num = $wishlistCheck_rs->num_rows;

        if ($wish_num == 0) {
        ?>
            <div class="container-fluid" style="background-color: #F2F2F0;">

                <div class="row justify-content-center">

                    <div class="col-12 col-lg-9">

                        <div class="row text-center">

                            <div class="col-12 emptyView"></div>

                            <div class="col-12 d-flex flex-column align-items-center">

                                <img src="Resources/watchlistEmptyView.svg" style="height: 500px; width: 650px;" alt="Watchlist PNG" class="img-fluid">

                                <label class="form-label fs-1 fw-bold mt-4">You have no items in your Watchlist yet.</label>
                            </div>

                            <div class="col-12 d-flex justify-content-center mb-3 mt-4">
                                <a href="home.php" class="btn btn-primary fs-3 fw-bold">Start Shopping</a>
                            </div>
                        </div>

                    </div>
                </div>

            </div>

        <?php
        } else {

        ?>

            <div class="container-fluid" style="background-color: #F2F2F0;">




                <div class="container">
                    <div class="watchlist-container">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h2 class="mb-0"> My Wishlist</h2>
                            <span class="badge bg-primary"><?php echo $wish_num; ?> Items</span>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Product Name</th>
                                        <th>Unit Price</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    for ($x = 0; $x < $wish_num; $x++) {
                                        $wish_data = $wishlistCheck_rs->fetch_assoc();

                                        $product_rs = Database::search("SELECT products.* , product_img.image_path
FROM `products`
INNER JOIN `product_img` ON products.id=product_img.products_id
WHERE products.id='" . $wish_data["products_id"] . "' LIMIT 1 ");

                                        if ($product_rs->num_rows > 0) {
                                            $product_data = $product_rs->fetch_assoc();




                                    ?>



                                            <tr>
                                                <td>
                                                    <img src="<?php echo $product_data["image_path"]; ?>" alt="<?php echo $product_data["title"] ?>" class="product-img">
                                                </td>
                                                <td>
                                                    <h6 class="mb-0"><?php echo $product_data["title"]; ?></h6>
                                                    <small class="text-muted"><?php echo substr($product_data["description"], 0, 20); ?></small>
                                                </td>
                                                <td>
                                                    <span class="price">Rs. <?php echo number_format($product_data["retail_price"], 2); ?></span>
                                                </td>
                                                <td>
                                                    <?php

                                                    if ($product_data["qty"] == 0) {
                                                    ?>
                                                        <span class="badge bg-danger">Out of Stock</span>

                                                    <?php
                                                    } elseif ($product_data["qty"] <= $product_data["min_qty"]) {
                                                    ?>
                                                        <span class="badge bg-warning">Low Stock</span>
                                                    <?php
                                                    } elseif ($product_data["qty"] > $product_data["min_qty"]) {
                                                    ?>
                                                        <span class="badge bg-success">In Stock</span>

                                                    <?php
                                                    } else {
                                                    ?>

                                                        <span class="badge bg-danger">Error</span>

                                                    <?php
                                                    }



                                                    ?>

                                                </td>
                                                <td>
                                                    <div class="d-flex btn-group-actions">
                                                        <button class="btn btn-primary btn-sm" onclick="buyNow(<?php echo $product_data['id']; ?>);">
                                                            <i class="fas fa-shopping-bag"></i> Buy Now
                                                        </button>
                                                        <button class="btn btn-outline-primary btn-sm" onclick="CartAdding(<?php echo $product_info['id']; ?>);">
                                                            <i class="fas fa-cart-plus"></i> Add to Cart
                                                        </button>
                                                    </div>
                                                </td>
                                                <td>
                                                    <i class="fas fa-times remove-btn" title="Remove"></i>
                                                </td>
                                            </tr>
                                    <?php
                                        }
                                    }


                                    ?>
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4 d-flex justify-content-between align-items-center">
                            <button class="btn btn-outline-danger" onclick="ClearList()">
                                <i class="fas fa-trash"></i> Clear Watchlist
                            </button>

                        </div>
                    </div>
                </div>
            </div>


        <?php
        }
        ?>
    <?php
    } else {
    ?>

        <div class="container mt-5">
            <div class="alert alert-warning text-center">
                <h4>Please Login or Sign up first</h4>
                <a href="index.php" class="btn btn-primary mt-3">Go to Login</a>
            </div>
        </div>

    <?php
    }
    ?>
    <?php

    include "footer.php"

    ?>

    <script src="bootstrap.bundle.js"></script>
    <!-- <script src="bootstrap.js"></script> -->
    <script src="script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


</body>

</html>
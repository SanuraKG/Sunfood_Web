<?php
include "connection.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart | SUN FOODS</title>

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

    .cart-container {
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
        font-size: 1.2rem;
    }

    .remove-btn:hover {
        color: #bb2d3b;
    }

    .summary-card {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 20px;
        margin-top: 20px;
    }
</style>

<body>
    <?php
    include "header.php";

    if (isset($_SESSION["u"])) {
        $user = $_SESSION["u"]["email"];
        $total = 0;
        $subtotal = 0;
        $shipping = 0;
    ?>
        <div class="container-fluid" style="background-color: #0339fc;">
            <div class="row">
                <div class="col-12">
                    <div class="d-flex flex-column align-items-center mt-3 py-3">
                        <h1 class="text-center text-light">Shopping Cart</h1>
                        <button class="btn btn-secondary mb-3">
                            <a href="home.php" class="text-decoration-none text-white">
                                <i class="bi bi-house"></i> &nbsp; Back to Home
                            </a>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <?php
        $cart_rs = Database::search("SELECT * FROM `cart` WHERE `user_email`='" . $user . "'");
        $cart_num = $cart_rs->num_rows;

        if ($cart_num == 0) {
        ?>
            <div class="container-fluid" style="background-color: #F2F2F0;">
                <div class="row justify-content-center">
                    <div class="col-12 col-lg-9">
                        <div class="row text-center">
                            <div class="col-12 emptyView"></div>
                            <div class="col-12 d-flex flex-column align-items-center">
                                <img src="Resources/carticon.svg" style="height: 500px; width: 650px;" alt="Cart PNG" class="img-fluid">
                                <label class="form-label fs-1 fw-bold mt-4">Your cart is empty.</label>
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
            // Cart has items
        ?>
            <div class="container-fluid" style="background-color: #F2F2F0;">
                <div class="container">
                    <div class="cart-container">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h2 class="mb-0"><i class="fas fa-shopping-cart text-primary"></i> My Cart</h2>
                            <span class="badge bg-primary"><?php echo $cart_num; ?> Items</span>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Product Name</th>
                                        <th>Unit Price</th>
                                        <th>Quantity</th>
                                        <th>Delivery Fee</th>
                                        <th>Total</th>
                                        <th>Actions</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $shipping = 0;
                                    // Get user's district for delivery fee calculation
                                    $address_rs = Database::search("SELECT district.district_id AS did FROM `user_address` 
                                        INNER JOIN `city` ON user_address.city_city_id=city.city_id 
                                        INNER JOIN `district` ON city.district_district_id=district.district_id
                                        WHERE `user_email`='" . $user . "'");

                                    $district_id = 2; // Default to outside Colombo
                                    if ($address_rs->num_rows > 0) {
                                        $address_data = $address_rs->fetch_assoc();
                                        $district_id = $address_data["did"];
                                    }

                                    // Loop through cart items
                                    for ($x = 0; $x < $cart_num; $x++) {
                                        $cart_data = $cart_rs->fetch_assoc();

                                        // Fetch product details with image
                                        $product_rs = Database::search("SELECT products.*, product_img.image_path 
                                            FROM `products` 
                                            INNER JOIN `product_img` ON products.id=product_img.products_id 
                                            WHERE products.id='" . $cart_data["products_id"] . "' LIMIT 1");

                                        if ($product_rs->num_rows > 0) {
                                            $product_data = $product_rs->fetch_assoc();


                                            if ($district_id == 1) {
                                                $delivery_fee = $product_data["delivery_fee_cmb"];
                                            } else {
                                                $delivery_fee = $product_data["delivery_fee_out_cmb"];
                                            }


                                            $item_total = ($product_data["retail_price"] * $cart_data["qty"]) + $delivery_fee;
                                            $subtotal += ($product_data["retail_price"] * $cart_data["qty"]);

                                            $shipping = ($district_id == 1) ? 200 : 400;


                                            if($district_id == 1){
                                                $shipping = 
                                            }

                                            $item_total = $product_data["retail_price"] * $cart_data["qty"];
                                            $subtotal += $item_total;
                                                


                                            $total += $item_total;
                                    ?>
                                            <tr>
                                                <td>
                                                    <img src="<?php echo $product_data["image_path"]; ?>"
                                                        alt="<?php echo $product_data["title"]; ?>"
                                                        class="product-img">
                                                </td>
                                                <td>
                                                    <h6 class="mb-0"><?php echo $product_data["title"]; ?></h6>
                                                    <small class="text-muted"><?php echo substr($product_data["description"], 0, 20); ?>...</small>
                                                </td>
                                                <td>
                                                    <span class="price">Rs. <?php echo number_format($product_data["retail_price"], 2); ?></span>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center gap-2">

                                                        <input type="number" class="form-control-sm text-center fw-bold" style="width: 70px;" id="qty_no_<?php echo $cart_data['id']; ?>"
                                                            value="<?php echo $cart_data['qty']; ?>"
                                                            min="1"
                                                            max="<?php echo $product_data['qty']; ?>" onchange="directUpdate(<?php echo $cart_data['id']; ?>,  <?php echo $product_data['qty']; ?>)">
                                                    </div>
                                                    <small class=" text-muted d-block mt-1">
                                                        <?php echo $product_data["qty"]; ?> available
                                                    </small>
                                                </td>


                                                <td>
                                                    <span class="text-muted">Rs. <?php echo number_format($delivery_fee, 2); ?></span>
                                                </td>
                                                <td>
                                                    <span class="price fw-bold">Rs. <?php echo number_format($item_total, 2); ?></span>
                                                </td>
                                                <td>
                                                    <button class="btn btn-primary btn-sm" onclick="buyNow(<?php echo $product_data['id']; ?>)">
                                                        <i class="fas fa-shopping-bag"></i> Buy Now
                                                    </button>
                                                </td>
                                                <td>
                                                    <i class="fa-solid fa-trash text-danger"
                                                        onclick="removeFromCart(<?php echo $cart_data['id']; ?>)"
                                                        title="Remove"></i>
                                                </td>
                                            </tr>
                                    <?php
                                        }
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- Order Summary -->
                        <div class="row mt-4">
                            <div class="col-md-6 offset-md-6">
                                <div class="summary-card">
                                    <h5 class="mb-3">Order Summary</h5>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Subtotal:</span>
                                        <span class="fw-bold">Rs. <?php echo number_format($subtotal, 2); ?></span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Delivery Fees:</span>
                                        <span class="fw-bold">Rs. <?php echo number_format($shipping, 2); ?></span>
                                    </div>
                                    <hr>
                                    <div class="d-flex justify-content-between mb-3">
                                        <span class="fs-5 fw-bold">Total:</span>
                                        <span class="fs-5 fw-bold text-success">Rs. <?php echo number_format($total, 2); ?></span>
                                    </div>
                                    <button class="btn btn-success w-100 btn-lg">
                                        <i class="fas fa-credit-card"></i> Proceed to Checkout
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 d-flex justify-content-between align-items-center">
                            <button class="btn btn-outline-danger" onclick="clearCart()">
                                <i class="fas fa-trash"></i> Clear Cart
                            </button>
                            <a href="home.php" class="btn btn-outline-primary">
                                <i class="fas fa-shopping-bag"></i> Continue Shopping
                            </a>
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

    <?php include "footer.php"; ?>

    <script src="bootstrap.bundle.js"></script>
    <script src="script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


</body>

</html>
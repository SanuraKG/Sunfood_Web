<?php

/**
 * cart.php - Shopping Cart Page
 * 
 * This page displays all items a logged-in user has added to their cart.
 * It calculates:
 *   - Per-item total  = unit_price × qty   (NO delivery fee per item)
 *   - Subtotal        = sum of all item totals
 *   - Delivery fee    = ONE fee from the delivery_fees table, based on user's district
 *   - Grand Total     = Subtotal + Delivery Fee (delivery added only ONCE per order)
 *
 * Professional e-commerce logic:
 *   Delivery is charged PER ORDER, not per product.
 *   The delivery_fees table already stores the correct fee per district,
 *   so we query it once and apply it once in the Order Summary.
 */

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

    /* Delivery badge label shown in Order Summary */
    .delivery-badge {
        font-size: 0.78rem;
        background-color: #e8f5e9;
        color: #2e7d32;
        border-radius: 5px;
        padding: 2px 7px;
        margin-left: 6px;
        font-weight: 600;
    }
</style>

<body>
    <?php
    /* ---------------------------------------------------------------
     * STEP 1: Load the header (navigation bar, session, etc.)
     * include "header.php" must come AFTER session_start() is done
     * inside connection.php or header.php itself.
     * --------------------------------------------------------------- */
    include "header.php";

    /* ---------------------------------------------------------------
     * STEP 2: Check if the user is logged in.
     * $_SESSION["u"] is set when the user logs in.
     * If not set, we show a "Please Login" message instead of the cart.
     * --------------------------------------------------------------- */
    if (isset($_SESSION["u"])) {

        // Get the logged-in user's email from the session
        $user = $_SESSION["u"]["email"];

        /* -----------------------------------------------------------
         * STEP 3: Determine the user's delivery district.
         *
         * We JOIN three tables:
         *   user_address → city → district
         * to find which district the user lives in.
         *
         * Why? Because the delivery_fees table stores a fee_amount
         * per district_id. We need the district_id to look up the fee.
         *
         * Default: district_id = 2 (outside Colombo) if no address found.
         * District 1 = Colombo (cheaper delivery)
         * All others  = outside Colombo (higher delivery)
         * ----------------------------------------------------------- */
        $address_rs = Database::search("
            SELECT district.district_id AS did 
            FROM user_address 
            INNER JOIN city     ON user_address.city_city_id = city.city_id 
            INNER JOIN district ON city.district_district_id = district.district_id
            WHERE user_address.user_email = '" . $user . "' 
            LIMIT 1
        ");

        $district_id = 2; // Safe default: treated as outside Colombo
        $district_name = "Outside Colombo"; // Used for display in the summary

        if ($address_rs->num_rows > 0) {
            $address_data  = $address_rs->fetch_assoc();
            $district_id   = $address_data["did"];
            $district_name = ($district_id == 1) ? "Colombo" : "Outside Colombo";
        }

        /* -----------------------------------------------------------
         * STEP 4: Fetch the delivery fee for the user's district.
         *
         * We query the delivery_fees table using the district_id.
         * This is the ONE delivery fee applied to the entire order.
         *
         * Effect on Order Summary:
         *   - Subtotal  = sum of (price × qty) — no delivery here
         *   - Delivery  = this one fee_amount value
         *   - Total     = Subtotal + delivery_fee
         * ----------------------------------------------------------- */
        $fee_rs = Database::search("
            SELECT fee_amount 
            FROM delivery_fees 
            WHERE district_district_id = '" . $district_id . "' 
            LIMIT 1
        ");

        $delivery_fee = 0; // Will remain 0 if no fee record found (edge case)
        if ($fee_rs->num_rows > 0) {
            $fee_data     = $fee_rs->fetch_assoc();
            $delivery_fee = $fee_data["fee_amount"];
        }

        /* -----------------------------------------------------------
         * STEP 5: Fetch all items in the user's cart.
         * ----------------------------------------------------------- */
        $cart_rs  = Database::search("SELECT * FROM cart WHERE user_email='" . $user . "'");
        $cart_num = $cart_rs->num_rows;

        /* -----------------------------------------------------------
         * STEP 6: Pre-loop — build the $cart_items array.
         *
         * Why build an array first instead of echoing inside the loop?
         *   Because PHP calculates $subtotal during this loop,
         *   and we need $subtotal BEFORE rendering the Order Summary
         *   (which appears AFTER the table in HTML).
         *   Building the array lets us render the table AND the
         *   summary with correct totals — no double-looping needed.
         *
         * For each cart row:
         *   - Fetch the matching product + its first image
         *   - Calculate item_total = retail_price × qty  (NO delivery!)
         *   - Add item_total to $subtotal
         *   - Store everything in $cart_items[]
         * ----------------------------------------------------------- */
        $cart_items = [];
        $subtotal   = 0;

        while ($cart_row = $cart_rs->fetch_assoc()) {

            // Fetch product details and its first image in one JOIN query
            $product_rs = Database::search("
                SELECT products.*, product_img.image_path 
                FROM products 
                INNER JOIN product_img ON products.id = product_img.products_id 
                WHERE products.id = '" . $cart_row["products_id"] . "' 
                LIMIT 1
            ");

            if ($product_rs->num_rows > 0) {
                $product_data = $product_rs->fetch_assoc();

                // item_total = price × qty only — delivery is NOT per item
                $item_total = $product_data["retail_price"] * $cart_row["qty"];

                // Accumulate subtotal across all cart items
                $subtotal += $item_total;

                // Store combined data for rendering the table row later
                $cart_items[] = [
                    "cart"       => $cart_row,
                    "product"    => $product_data,
                    "item_total" => $item_total
                ];
            }
        }

        /* -----------------------------------------------------------
         * STEP 7: Grand Total = Subtotal + ONE delivery fee
         *
         * Delivery is added ONCE here, not per product row.
         * This matches how Daraz, Amazon, and every real e-commerce
         * platform calculates the order total.
         * ----------------------------------------------------------- */
        $grand_total = $subtotal + $delivery_fee;

    ?>

        <!-- Page Hero Banner -->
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
        /* -----------------------------------------------------------
         * STEP 8: Decide what to render — empty cart or full cart.
         * ----------------------------------------------------------- */
        if ($cart_num == 0) :
        ?>

            <!-- Empty Cart View -->
            <div class="container-fluid" style="background-color: #F2F2F0;">
                <div class="row justify-content-center">
                    <div class="col-12 col-lg-9">
                        <div class="row text-center">
                            <div class="col-12 d-flex flex-column align-items-center py-5">
                                <img src="Resources/carticon.svg"
                                    style="height: 500px; width: 650px;"
                                    alt="Empty Cart"
                                    class="img-fluid">
                                <label class="form-label fs-1 fw-bold mt-4">Your cart is empty.</label>
                            </div>
                            <div class="col-12 d-flex justify-content-center mb-3 mt-4">
                                <a href="home.php" class="btn btn-primary fs-3 fw-bold">Start Shopping</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        <?php else : ?>

            <!-- Cart With Items View -->
            <div class="container-fluid" style="background-color: #F2F2F0;">
                <div class="container py-4">
                    <div class="cart-container">

                        <!-- Cart Header -->
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h2 class="mb-0">
                                <i class="fas fa-shopping-cart text-primary"></i> My Cart
                            </h2>
                            <span class="badge bg-primary"><?php echo $cart_num; ?> Items</span>
                        </div>

                        <!-- Cart Table
                             Columns: Product Image | Name | Unit Price | Qty | Item Total | Actions
                             NOTE: "Delivery Fee" column is REMOVED — delivery is shown once
                                   in the Order Summary, not per product row.
                        -->
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Product Name</th>
                                        <th>Unit Price</th>
                                        <th>Quantity</th>
                                        <th>Total</th> <!-- price × qty only, no delivery -->
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <?php
                                    /* ---------------------------------------------------
                                     * STEP 9: Render each cart item row from $cart_items.
                                     *
                                     * We loop the pre-built array (not the DB result again).
                                     * Each row shows:
                                     *   - Product image + name + short description
                                     *   - Unit price
                                     *   - Qty input (editable — triggers directUpdate() JS)
                                     *   - Item total (price × qty)
                                     *   - Buy Now button  → buyNow(product_id)
                                     *   - Trash icon      → removeFromCart(cart_id)
                                     * --------------------------------------------------- */
                                    foreach ($cart_items as $ci) :
                                        $cart_data    = $ci["cart"];
                                        $product_data = $ci["product"];
                                        $item_total   = $ci["item_total"];
                                    ?>
                                        <tr>
                                            <!-- Product Image -->
                                            <td>
                                                <img src="<?php echo $product_data["image_path"]; ?>"
                                                    alt="<?php echo $product_data["title"]; ?>"
                                                    class="product-img">
                                            </td>

                                            <!-- Product Name + Short Description -->
                                            <td>
                                                <h6 class="mb-0"><?php echo $product_data["title"]; ?></h6>
                                                <small class="text-muted">
                                                    <?php (substr($product_data["description"], 0, 40)); ?>...
                                                </small>
                                            </td>

                                            <!-- Unit Price (price for ONE unit, no multiply) -->
                                            <td>
                                                <span class="price">
                                                    Rs. <?php echo number_format($product_data["retail_price"], 2); ?>
                                                </span>
                                            </td>

                                            <!-- Quantity Input
                                                 - min="1"   → can't go below 1
                                                 - max="qty" → can't exceed available stock
                                                 - onchange calls directUpdate(cart_id, max_qty)
                                                   which sends an AJAX request to cartqtychange.php
                                                   to update the DB, then reloads the page to
                                                   recalculate totals correctly.
                                            -->
                                            <td>
                                                <div class="d-flex align-items-center gap-2">
                                                    <input
                                                        type="number"
                                                        class="form-control-sm text-center fw-bold"
                                                        style="width: 70px;"
                                                        id="qty_no_<?php echo $cart_data['id']; ?>"
                                                        value="<?php echo $cart_data['qty']; ?>"
                                                        min="1"
                                                        max="<?php echo $product_data['qty']; ?>"
                                                        onchange="directUpdate(
                                                            <?php echo $cart_data['id']; ?>,
                                                            <?php echo $product_data['qty']; ?>
                                                        )">
                                                </div>
                                                <small class="text-muted d-block mt-1">
                                                    <?php echo $product_data["qty"]; ?> available
                                                </small>
                                            </td>

                                            <!-- Item Total = unit_price × qty
                                                 Delivery fee is NOT included here.
                                                 It appears once in the Order Summary below.
                                            -->
                                            <td>
                                                <span class="price fw-bold">
                                                    Rs. <?php echo number_format($item_total, 2); ?>
                                                </span>
                                            </td>

                                            <!-- Actions: Buy Now + Remove -->
                                            <td>
                                                <div class="d-flex align-items-center gap-2">
                                                    <!-- Buy Now: passes product id to buyNow() in script.js -->
                                                    <button class="btn btn-primary btn-sm"
                                                        onclick="buyNow(<?php echo $product_data['id']; ?>)">
                                                        <i class="fas fa-shopping-bag"></i> Buy Now
                                                    </button>

                                                    <!-- Remove: passes cart row id to removeFromCart() in script.js
                                                         This deletes that specific row from the cart table in DB. -->
                                                    <i class="fa-solid fa-trash text-danger fs-5"
                                                        style="cursor:pointer;"
                                                        onclick="removeFromCart(<?php echo $cart_data['id']; ?>)"
                                                        title="Remove item"></i>
                                                </div>
                                            </td>
                                        </tr>

                                    <?php endforeach; ?>

                                </tbody>
                            </table>
                        </div><!-- end table-responsive -->


                        <!-- =====================================================
                             ORDER SUMMARY
                             
                             Subtotal   = sum of all (price × qty)    — no delivery
                             Delivery   = ONE fee from delivery_fees   — added once
                             Grand Total = Subtotal + Delivery Fee
                             
                             This is the standard professional e-commerce calculation.
                             ===================================================== -->
                        <div class="row mt-4">
                            <div class="col-md-6 offset-md-6">
                                <div class="summary-card">
                                    <h5 class="mb-3">Order Summary</h5>

                                    <!-- Subtotal: all item totals added together -->
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Subtotal (<?php echo $cart_num; ?> item<?php echo $cart_num > 1 ? 's' : ''; ?>):</span>
                                        <span class="fw-bold">Rs. <?php echo number_format($subtotal, 2); ?></span>
                                    </div>

                                    <!-- Delivery Fee: charged ONCE per order, based on district.
                                         The label shows the district name so the user understands
                                         why they are charged this specific amount. -->
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>
                                            Delivery Fee
                                            <span class="delivery-badge"><?php echo $district_name; ?></span>
                                        </span>
                                        <span class="fw-bold">Rs. <?php echo number_format($delivery_fee, 2); ?></span>
                                    </div>

                                    <hr>

                                    <!-- Grand Total = Subtotal + Delivery Fee -->
                                    <div class="d-flex justify-content-between mb-3">
                                        <span class="fs-5 fw-bold">Total:</span>
                                        <span class="fs-5 fw-bold text-success">
                                            Rs. <?php echo number_format($grand_total, 2); ?>
                                        </span>
                                    </div>

                                    <!-- Proceed to Checkout button -->
                                    <button class="btn btn-success w-100 btn-lg">
                                        <i class="fas fa-credit-card"></i> Proceed to Checkout
                                    </button>
                                </div>
                            </div>
                        </div><!-- end Order Summary row -->


                        <!-- Bottom Action Bar -->
                        <div class="mt-4 d-flex justify-content-between align-items-center">
                            <!-- Clear Cart: calls clearCart() in script.js
                                 which calls deleteAllCartProcess.php to remove
                                 ALL rows in cart table for this user -->
                            <button class="btn btn-outline-danger" onclick="clearCart()">
                                <i class="fas fa-trash"></i> Clear Cart
                            </button>

                            <!-- Continue Shopping link -->
                            <a href="home.php" class="btn btn-outline-primary">
                                <i class="fas fa-shopping-bag"></i> Continue Shopping
                            </a>
                        </div>

                    </div><!-- end cart-container -->
                </div><!-- end container -->
            </div><!-- end container-fluid -->

        <?php endif; // end cart empty / cart has items check 
        ?>

    <?php
    } else {
        // User is NOT logged in — show a friendly warning instead of the cart
    ?>
        <div class="container mt-5">
            <div class="alert alert-warning text-center">
                <h4>Please Login or Sign up first</h4>
                <a href="index.php" class="btn btn-primary mt-3">Go to Login</a>
            </div>
        </div>
    <?php
    } // end isset($_SESSION["u"])
    ?>

    <?php include "footer.php"; ?>

    <script src="script.js"></script>
    <script src="bootstrap.bundle.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


</body>

</html>
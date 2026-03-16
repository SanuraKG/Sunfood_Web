<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products Adding</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="bootstrap.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.13.1/font/bootstrap-icons.min.css">

</head>

<body>
    <div class="container-fluid">
        <div class="row ">
            <div class="col-12">
                <div class="row">

                    <?php

                    include "connection.php";

                    ?>

                    <div class="col-12 text-center  mt-2" style="background-color: #1E90FF;">
                        <h2 class=" justify-content-center fw-bold" style="color: white;">Add Products</h2>
                    </div>
                    <div class="col-12 text-dark mt-2">
                        <h3> <a href="Productmanager.php" class="text-decoration-none text-dark">
                                <i class="bi bi-caret-left-fill text-dark"></i> Back
                            </a>
                        </h3>
                    </div>

                    <div class="col-12">
                        <div class="row">
                            <div class="col-12">

                                <div id="productForm" class="mt-4">
                                    <div class="container">

                                        <div class="row align-items-center mb-4">
                                            <div class="col-md-3">
                                                <label class="form-label fw-bold fs-5 mb-md-0">Product Title</label>
                                            </div>
                                            <div class="col-md-9">
                                                <input type="text" class="form-control form-control-lg" id="productTitle" placeholder="Enter product title" required />
                                            </div>
                                        </div>

                                        <div class="row mb-4">
                                            <div class="col-md-6 mb-3 mb-md-0">
                                                <label class="form-label fw-bold fs-5">Food Category</label>
                                                <select class="form-select form-select-lg" id="foodCategory" required>
                                                    <option value="">Select category</option>
                                                    <?php

                                                    $category_result = Database::search("SELECT * FROM `category`");
                                                    $category_no = $category_result->num_rows;

                                                    for ($x = 0; $x < $category_no; $x++) {
                                                        $category_data = $category_result->fetch_assoc();
                                                    ?>
                                                        <option value="<?php echo $category_data["cat_id"] ?>">
                                                            <?php echo $category_data["category_name"];   ?>

                                                        </option>
                                                    <?php
                                                    }
                                                    ?>
                                                </select>
                                            </div>



                                            <div class="col-md-6">
                                                <label class="form-label fw-bold fs-5">Food Flavour</label>
                                                <select class="form-select form-select-lg" id="foodFlavour" required>
                                                    <option value="">Select flavour</option>
                                                    <?php

                                                    $products_spec_result = Database::search("SELECT * FROM `products_spec`");
                                                    $products_spec_no = $products_spec_result->num_rows;

                                                    for ($x = 0; $x < $products_spec_no; $x++) {
                                                        $products_spec_data = $products_spec_result->fetch_assoc();

                                                    ?>

                                                        <option value="<?php echo $products_spec_data["spec_id"] ?>">
                                                            <?php echo $products_spec_data["specs"];   ?>

                                                        </option>
                                                    <?php
                                                    }
                                                    ?>

                                                </select>
                                            </div>
                                        </div>

                                        <div class="row mb-4">
                                            <div class="col-md-6 mb-3 mb-md-0">
                                                <label class="form-label fw-bold fs-5">Sale Type</label>
                                                <select class="form-select form-select-lg" id="saleType" required>
                                                    <option value="0">Select Sale Type</option>
                                                    <?php

                                                    $saleType_result = Database::search("SELECT * FROM `sale_type`");
                                                    $saleType_no = $saleType_result->num_rows;

                                                    for ($x = 0; $x < $saleType_no; $x++) {
                                                        $saleType_data = $saleType_result->fetch_assoc();
                                                    ?>
                                                        <option value="<?php echo $saleType_data["sale_id"]; ?>">
                                                            <?php echo $saleType_data["type"];   ?>

                                                        </option>
                                                    <?php
                                                    }
                                                    ?>
                                                </select>
                                            </div>




                                        </div>


                                        <div class="form-section bg-light border rounded-3 p-4 shadow-sm mb-3">
                                            <h4 class="fw-bold mb-3 text-dark">
                                                <i class="fas fa-tag me-2"></i>Pricing
                                            </h4>

                                            <div class="row">
                                                <div class="col-md-4 mb-3">
                                                    <label class="form-label fw-bold text-secondary">Retail Price (Rs.)</label>
                                                    <input type="number" class="form-control" id="retailPrice" placeholder="0.00" step="0.01" min="0" required>
                                                </div>

                                                <div class="col-md-4 mb-3">
                                                    <label class="form-label fw-bold text-secondary">Wholesale Price (Rs.)</label>
                                                    <input type="number" class="form-control" id="wholesalePrice" placeholder="0.00" step="0.01" min="0" required>
                                                </div>

                                                <div class="col-md-4 mb-3">
                                                    <label class="form-label fw-bold text-secondary">MOQ (Wholesale Category)</label>
                                                    <input type="number" class="form-control" id="moq" placeholder="0.00" step="0.01" min="0" required>
                                                </div>
                                            </div>
                                        </div>



                                        <div class="form-section bg-light border rounded-3 p-4 shadow-sm mb-3">
                                            <h4 class="fw-bold mb-3"><i class="fa-solid fa-truck"></i> &nbsp; Delivery Details</h4>
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-bold">Around Colombo Delivery Fee (Rs.)</label>
                                                    <input type="number" class="form-control" id="colomboFee" placeholder="0.00" required />
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-bold">Out of Colombo Delivery Fee (Rs.)</label>
                                                    <input type="number" class="form-control" id="outcolomboFee" placeholder="0.00" required />
                                                </div>


                                            </div>
                                        </div>



                                        <div class="row mb-4">
                                            <div class="col-md-4">
                                                <label class="form-label fw-bold fs-5">Payment Methods</label>
                                                <select class="form-select form-select-lg" id="paymentMethod" required>
                                                    <option value="0">Select payment method</option>
                                                    <?php
                                                    $paymentMode_result = Database::search("SELECT * FROM `payment_methods`");
                                                    $paymentMode_no = $paymentMode_result->num_rows;

                                                    for ($x = 0; $x < $paymentMode_no; $x++) {
                                                        $paymentMode_data = $paymentMode_result->fetch_assoc();

                                                    ?>
                                                        <option value="<?php echo $paymentMode_data["pay_id"] ?>">
                                                            <?php echo  $paymentMode_data["pay_type"];   ?>

                                                        </option>

                                                    <?php
                                                    }

                                                    ?>

                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label fw-bold fs-5">Quantity</label>
                                                <input type="number" class="form-control" id="Quantity"  min="0" required />
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label fw-bold fs-5">Minimum Stock Quantitiy</label>
                                                <input type="number" class="form-control" id="min_qty"  min="0" required />
                                            </div>

                                        </div>


                                        <div class="row mb-4">
                                            <div class="col-12">
                                                <label class="form-label fw-bold fs-5">Product Description</label>
                                                <textarea class="form-control" id="productDescription" rows="7" placeholder="Enter detailed product description..." required></textarea>
                                            </div>
                                        </div>


                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-12">
                                                    <label class="form-label fw-bold" style="font-size: 20px;">Add Product Images</label>
                                                </div>
                                                <div class="offset-lg-3 col-12 col-lg-6">
                                                    <div class="row">
                                                        <div class="col-4 border border-primary rounded  ">
                                                            <img src="Resources/product-downloadable-svgrepo-com.svg" class="img-fluid" id="i0" />
                                                        </div>
                                                        <div class="col-4 border border-primary rounded ">
                                                            <img src="Resources/product-downloadable-svgrepo-com.svg" class="img-fluid" id="i1" />
                                                        </div>
                                                        <div class="col-4 border border-primary rounded u">
                                                            <img src="Resources/product-downloadable-svgrepo-com.svg" class="img-fluid" id="i2" />
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="offset-lg-3 col-12 col-lg-6 d-grid mt-5">
                                                    <input type="file" class="d-none" multiple id="imageuploader" />
                                                    <label for="imageuploader" class="col-12 btn btn-primary" onclick="changeProductImage();">Upload Images</label>
                                                </div>
                                            </div>
                                        </div>






                                        <div class="row mb-5 mt-5">
                                            <div class="col-12">
                                                <button type="button" class="btn btn-primary btn-lg px-5 mb-1" onclick="addProduct();">
                                                    <i class="fas fa-plus-circle me-2"></i>Add Product
                                                </button>
                                                <button type="reset" class="btn btn-secondary btn-lg px-5" onclick="clearPreviews();">
                                                    <i class="fas fa-redo me-2"></i>Reset
                                                </button>
                                            </div>
                                        </div>

                                    </div>



                                </div>



                            </div>
                        </div>
                    </div>
                </div>









                <script src="bootstrap.bundle.js"></script>
                <!-- <script src="bootstrap.js"></script> -->
                <script src="script.js"></script>
                <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
                    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
                <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


</body>

</html>
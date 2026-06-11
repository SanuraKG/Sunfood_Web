<?php

session_start();
include "connection.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            overflow-x: hidden;
        }

        #sidebar {
            height: 100vh;
            width: 250px;
        }

        #sidebar li {
            margin-bottom: 30px !important;
        }

        .sidebar-header {
            background: #343a40;
        }

        /* Custom dropdown styling */
        .dropdown-toggle::after {
            margin-left: 0.5em;
        }

        .dropdown-item:hover {
            background-color: #f8f9fa;
        }

        .dropdown-item.active {
            background-color: #0d6efd;
            color: white;
        }

        /* ===== ADD THIS BELOW ===== */
        @media print {

            /* Hide EVERYTHING first */
            body * {
                visibility: hidden;
            }

            /* Then show ONLY the print area */
            #StockPrintArea,
            #StockPrintArea * {
                visibility: visible;
            }

            /* Position it to fill the page */
            #StockPrintArea {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                padding: 20px;
            }

            /* Force table borders to show on print */
            #StockPrintArea table {
                border-collapse: collapse;
                width: 100%;
            }

            #StockPrintArea th,
            #StockPrintArea td {
                border: 1px solid #000 !important;
                padding: 6px 10px !important;
                font-size: 12px;
            }

            #StockPrintArea thead {
                background-color: #343a40 !important;
                color: #fff !important;
                -webkit-print-color-adjust: exact;
                /* force background color to print */
                print-color-adjust: exact;
            }
        }
    </style>
</head>

<body>

    <?php
    if (isset($_SESSION["u"])) {
        $data = $_SESSION["u"];

    ?>
        <!-- Side main bar eka  -->
        <div class="d-flex">

            <nav id="sidebar" class="bg-dark text-white d-flex flex-column" style="width: 250px; height: 100vh;">
                <div class="sidebar-header p-3 bg-dark border-bottom">
                    <h4 class="mb-0">Admin Panel</h4>
                </div>
                <ul class="list-unstyled px-2 py-3 flex-grow-1">
                    <li>
                        <a href="adminHome.php" class="nav-link text-white d-flex align-items-center px-3 py-2 rounded fs-5">
                            <i class="bi bi-speedometer2 me-2"></i> Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="userManagment.php" class="nav-link text-white d-flex align-items-center px-3 py-2 rounded fs-5">
                            <i class="bi bi-people me-2"></i> Users
                        </a>
                    </li>
                    <li>
                        <a href="Productmanager.php" class="nav-link text-white d-flex align-items-center px-3 py-2 rounded fs-5">
                            <i class="bi bi-box-seam me-2"></i> Products Manager
                        </a>
                    </li>
                    <li>
                        <a href="stockManagment.php" class="nav-link text-white d-flex align-items-center px-3 py-2 rounded fs-5">
                            <i class="bi bi-clipboard-check"></i> &nbsp; Stock Management
                        </a>
                    </li>
                    <li>
                        <a href="#" class="nav-link text-white d-flex align-items-center px-3 py-2 rounded fs-5">
                            <i class="bi bi-cart3 me-2"></i> Orders
                        </a>
                    </li>
                    <li>
                        <a href="#" class="nav-link text-white d-flex align-items-center px-3 py-2 rounded fs-5">
                            <i class="bi bi-bar-chart me-2"></i> Analytics
                        </a>
                    </li>
                    <li>
                        <a href="#" class="nav-link text-white d-flex align-items-center px-3 py-2 rounded fs-5">
                            <i class="bi bi-gear me-2"></i> Settings
                        </a>
                    </li>
                </ul>

                <ul class="list-unstyled px-2 py-3">
                    <li>
                        <button class="btn btn-btn-secondary" onclick="adminLogout();">
                            <a href="#" class="nav-link text-white d-flex align-items-center px-3 py-2 rounded">
                                <i class="bi bi-box-arrow-right me-2"></i> Logout
                            </a>
                        </button>
                    </li>
                </ul>
            </nav>

            <hr class="hr">

            <main class="col-md-10 ms-sm-auto px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Stock Management</h1>
                </div>


                <!-- Stock Details  -->

                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card text-white bg-primary">
                            <div class="card-body">
                                <?php
                                $productsTotal_rs = Database::search("SELECT * FROM `products`");
                                $productTotal_final = $productsTotal_rs->num_rows;
                                ?>
                                <h5 class="card-title">Total Products</h5>
                                <h2>
                                    <?php
                                    if ($productTotal_final >= 1) {
                                        echo $productTotal_final;
                                    } else {
                                    ?>
                                        <h4 class="text-dark">No Enough Products to show</h4>
                                    <?php
                                    }
                                    ?>

                                </h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-white bg-success">
                            <div class="card-body">
                                <?php
                                // Logic: Qty is greater than the minimum threshold
                                $instock_rs = Database::search("SELECT COUNT(`id`) AS `total` FROM `products` WHERE `qty` > `min_qty` ");
                                $instock_data = $instock_rs->fetch_assoc();
                                ?>
                                <h5 class="card-title">In Stock</h5>
                                <h2><?php echo $instock_data['total']; ?></h2>

                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-white bg-warning">
                            <div class="card-body">
                                <?php
                                $LowStock = Database::search("SELECT COUNT(`id`) AS `total` FROM `products` WHERE `qty` <= `min_qty` AND `qty` > 0");
                                $LowStockData = $LowStock->fetch_assoc();

                                ?>
                                <h5 class="card-title">Low Stock</h5>
                                <h2><?php echo $LowStockData['total']; ?></h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-white bg-danger">
                            <div class="card-body">

                                <?php
                                $OutofStock = Database::search("SELECT COUNT(`id`) AS `total` FROM `products` WHERE `qty` = 0");
                                $outofstock_data = $OutofStock->fetch_assoc();
                                ?>
                                <h5 class="card-title">Out of Stock</h5>
                                <h2><?php echo $outofstock_data['total']; ?></h2>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons and Dropdown Filter -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <button class="btn btn-success me-2" data-bs-toggle="modal" data-bs-target="#stockInModal">
                            <i class="bi bi-arrow-down me-1"></i> Stock In
                        </button>
                        <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#stockOutModal">
                            <i class="bi bi-arrow-up me-1"></i> Stock Out
                        </button>
                        <button class="btn btn-success me-2" onclick="triggerPrintStock()">
                            <i class=" bi bi-printer-fill"></i> &nbsp; Print
                        </button>
                        <button class="btn btn-secondary me-2" onclick="exportPDFStock()">
                            <i class="bi bi-file-earmark-fill"></i> PDF
                        </button>
                    </div>

                    <div class="col-md-6 d-flex justify-content-end align-items-center gap-2">
                        <!-- Dropdown Sort Filter -->
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="stockFilterDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-filter me-2"></i><span id="filterLabel">All Products</span>
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="stockFilterDropdown">
                                <li><a class="dropdown-item active" href="#" data-filter="all">All Products</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item" href="#" data-filter="in-stock">
                                        <i class="bi bi-check-circle text-success me-2"></i>In Stock
                                    </a></li>
                                <li><a class="dropdown-item" href="#" data-filter="low-stock">
                                        <i class="bi bi-exclamation-triangle text-warning me-2"></i>Low Stock
                                    </a></li>
                                <li><a class="dropdown-item" href="#" data-filter="out-of-stock">
                                        <i class="bi bi-x-circle text-danger me-2"></i>Out of Stock
                                    </a></li>
                            </ul>
                        </div>

                        <!-- Search Input -->
                        <div class="input-group" style="max-width: 300px;">
                            <input type="text" class="form-control" id="searchStock" onkeyup="searchStockAdmin(this.value)" placeholder="Search products...">
                            <button class="btn btn-primary" type="button" id="searchStockBtn">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </div>
                </div>


                <?php

                $allStockQrs =
                    Database::search("SELECT p.*, c.category_name FROM `products` p INNER JOIN category c ON p.category_cat_id = c.cat_id");

                // 1. Rows per page
                $rows_per_page = 2;

                // 2. Count total users for page calculation
                $count_result = Database::search("
            SELECT COUNT(*) AS total FROM `products` INNER JOIN category ON products.category_cat_id = category.cat_id
        ");
                $count_data = $count_result->fetch_assoc();
                $nr_of_rows = $count_data["total"];

                // 3. Calculate total pages
                $pages = ceil($nr_of_rows / $rows_per_page);
                if ($pages < 1) $pages = 1;

                // 4. Determine current page and OFFSET
                $current_page = isset($_GET["page-nr"]) ? (int)$_GET["page-nr"] : 1;
                if ($current_page < 1) $current_page = 1;
                if ($current_page > $pages) $current_page = $pages;
                $start = ($current_page - 1) * $rows_per_page;

                // 5. Fetch ONLY this page's rows
                $StockQrs = Database::search("SELECT p.*, c.category_name FROM `products` p INNER JOIN category c ON p.category_cat_id = c.cat_id 
            LIMIT $rows_per_page OFFSET $start");
                $stockData = $StockQrs->num_rows;
                ?>


                <!-- Stock Table -->
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover" id="stockTable">
                                <thead class="table-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>Product Name</th>
                                        <th>Category</th>
                                        <th>Current Stock</th>
                                        <th>Min Stock</th>
                                        <th>Status</th>
                                        <th>Last Updated</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>

                                <tbody id="stockTableBody">
                                    <?php
                                    for ($x = 0; $x < $stockData; $x++) :
                                        $stock_data = $StockQrs->fetch_assoc();
                                    ?>
                                        <tr data-status="in-stock">
                                            <td><?php echo $stock_data["id"]; ?></td>
                                            <td><?php echo $stock_data["title"]; ?></td>
                                            <td><?php echo $stock_data["category_name"]; ?></td>
                                            <td><?php echo $stock_data["qty"]; ?></td>
                                            <td><?php echo $stock_data["min_qty"]; ?></td>
                                            <td>
                                                <?php
                                                $pid = $stock_data["id"];
                                                $instock_rs = Database::search("SELECT `qty` FROM `products`WHERE 'id'='" . $pid . "' ");
                                                $instock_data = $instock_rs->fetch_assoc();

                                                if ($stock_data["qty"] == 0) {
                                                ?>
                                                    <span class="badge bg-danger">Out of Stock</span>

                                                <?php
                                                } elseif ($stock_data["qty"] <= $stock_data["min_qty"]) {
                                                ?>
                                                    <span class="badge bg-warning">Low Stock</span>
                                                <?php
                                                } elseif ($stock_data["qty"] > $stock_data["min_qty"]) {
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
                                            <td><?php echo $stock_data["datetime_add"]; ?></td>
                                            <td>
                                                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#adjustStockModal">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                                <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#stockHistoryModal">
                                                    <i class="bi bi-clock-history"></i>
                                                </button>
                                            </td>
                                        </tr>




                                        <!-- <tr data-status="in-stock">
                                    <td>SKU-002</td>
                                    <td>Mechanical Keyboard</td>
                                    <td>Electronics</td>
                                    <td>75</td>
                                    <td>15</td>
                                    <td><span class="badge bg-success">In Stock</span></td>
                                    <td>2024-11-24</td>
                                    <td>
                                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#adjustStockModal">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#stockHistoryModal">
                                            <i class="bi bi-clock-history"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr data-status="low-stock">
                                    <td>SKU-003</td>
                                    <td>USB-C Cable</td>
                                    <td>Accessories</td>
                                    <td>18</td>
                                    <td>30</td>
                                    <td><span class="badge bg-warning">Low Stock</span></td>
                                    <td>2024-11-26</td>
                                    <td>
                                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#adjustStockModal">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#stockHistoryModal">
                                            <i class="bi bi-clock-history"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr data-status="out-of-stock">
                                    <td>SKU-004</td>
                                    <td>Laptop Stand</td>
                                    <td>Accessories</td>
                                    <td>0</td>
                                    <td>10</td>
                                    <td><span class="badge bg-danger">Out of Stock</span></td>
                                    <td>2024-11-20</td>
                                    <td>
                                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#adjustStockModal">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#stockHistoryModal">
                                            <i class="bi bi-clock-history"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr data-status="low-stock">
                                    <td>SKU-005</td>
                                    <td>Webcam HD</td>
                                    <td>Electronics</td>
                                    <td>12</td>
                                    <td>25</td>
                                    <td><span class="badge bg-warning">Low Stock</span></td>
                                    <td>2024-11-27</td>
                                    <td>
                                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#adjustStockModal">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#stockHistoryModal">
                                            <i class="bi bi-clock-history"></i>
                                        </button>
                                    </td>
                                </tr> -->

                                    <?php endfor; ?>
                                </tbody>

                            </table>
                        </div>

                        <!-- ===== PAGINATION NAV ===== -->
                        <nav aria-label="Customer pagination" class="mt-3">
                            <ul class="pagination pagination-sm justify-content-center">

                                <!-- First -->
                                <li class="page-item <?= ($current_page <= 1) ? 'disabled' : '' ?>">
                                    <a class="page-link" href="?page-nr=1">First</a>
                                </li>

                                <!-- Previous -->
                                <li class="page-item <?= ($current_page <= 1) ? 'disabled' : '' ?>">
                                    <a class="page-link" href="?page-nr=<?= max(1, $current_page - 1) ?>">Previous</a>
                                </li>

                                <!-- Numbered pages -->
                                <?php for ($i = 1; $i <= $pages; $i++) : ?>
                                    <li class="page-item <?= ($i == $current_page) ? 'active' : '' ?>">
                                        <a class="page-link" href="?page-nr=<?= $i ?>"><?= $i ?></a>
                                    </li>
                                <?php endfor; ?>

                                <!-- Next -->
                                <li class="page-item <?= ($current_page >= $pages) ? 'disabled' : '' ?>">
                                    <a class="page-link" href="?page-nr=<?= min($pages, $current_page + 1) ?>">Next</a>
                                </li>

                                <!-- Last -->
                                <li class="page-item <?= ($current_page >= $pages) ? 'disabled' : '' ?>">
                                    <a class="page-link" href="?page-nr=<?= $pages ?>">Last</a>
                                </li>

                            </ul>
                        </nav>
                    </div>
                </div>
            </main>
        </div>

        <!-- All Modals (unchanged) -->
        <!-- Add Stock Modal -->
        <div class="modal fade" id="addStockModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Add New Stock Item</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <form>
                            <div class="mb-3">
                                <label class="form-label">Product</label>
                                <select class="form-select" required>

                                    <?php
                                    $product_rs = Database::search("SELECT * FROM `products`");
                                    ?>
                                    <option value="">Select Product</option>
                                    <?php
                                    for ($x = 0; $x < $product_rs->num_rows; $x++) {
                                        $product_rs_data = $product_rs->fetch_assoc();

                                    ?>


                                        <option value="<?php echo $product_rs_data["title"]; ?>"></option>


                                    <?php } ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Initial Quantity</label>
                                <input type="number" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Minimum Stock Level</label>
                                <input type="number" class="form-control" required>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-primary" onclick="saveStock()">Save</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stock In Modal -->
        <div class="modal fade" id="stockInModal" tabindex="-1">

            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title">Stock In - Receive Inventory</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <form method="GET">
                            <div class="mb-3">
                                <label class="form-label">Product</label>
                                <select class="form-select" required>

                                    <?php
                                    $product_rs = Database::search("SELECT * FROM `products`");
                                    ?>
                                    <option value="">Select Product</option>
                                    <?php
                                    for ($x = 0; $x < $product_rs->num_rows; $x++) {
                                        $product_rs_data = $product_rs->fetch_assoc();

                                    ?>


                                        <option value="<?php echo $product_rs_data["title"]; ?>"><?php echo $product_rs_data["title"]; ?></option>




                                    <?php } ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Quantity to Add</label>

                                <?php
                                if (empty($product_rs_data["qty"])) {
                                ?>
                                    <input type="number" class="form-control" id="qty" required>
                                <?php
                                } else {

                                ?>
                                    <input type="number" class="form-control" id="qty" value="<?php echo $product_rs_data["qty"]; ?>" required>

                                <?php
                                }
                                ?>


                            </div>
                            <div class="mb-3">
                                <label class="form-label">Minimum Stock Level</label>


                                <?php
                                if (empty($product_rs_data["min_qty"])) {
                                ?>
                                    <input type="number" class="form-control" id="min_qty" required>
                                <?php
                                } else {

                                ?>
                                    <input type="number" class="form-control" id="min_qty" value="<?php echo $product_rs_data["min_qty"]; ?>" required>

                                <?php
                                }
                                ?>

                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-success" onclick="stockIn()">Receive Stock</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stock Out Modal -->
        <div class="modal fade" id="stockOutModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title">Stock Out - Issue Inventory</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <form>
                            <div class="mb-3">
                                <label class="form-label">Product</label>
                                <select class="form-select" required>

                                    <?php
                                    $product_rs = Database::search("SELECT * FROM `products`");
                                    ?>
                                    <option value="">Select Product</option>
                                    <?php
                                    for ($x = 0; $x < $product_rs->num_rows; $x++) {
                                        $product_rs_data = $product_rs->fetch_assoc();

                                    ?>


                                        <option value="<?php echo $product_rs_data["title"]; ?>"><?php echo $product_rs_data["title"]; ?></option>




                                    <?php } ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Quantity to Remove</label>

                                <?php
                                if (empty($product_rs_data["min_qty"])) {
                                ?>
                                    <input type="number" class="form-control" id="min_qty" required>
                                <?php
                                } else {

                                ?>
                                    <input type="number" class="form-control" id="min_qty" value="<?php echo $product_rs_data["min_qty"]; ?>" required>

                                <?php
                                }
                                ?>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Reason</label>
                                <select class="form-select">
                                    <option>Sale</option>
                                    <option>Damaged</option>
                                    <option>Return</option>
                                    <option>Other</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Notes</label>
                                <textarea class="form-control" rows="2"></textarea>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-danger" onclick="stockOut()">Issue Stock</button>
                    </div>
                </div>
            </div>
        </div>


        <div class="modal fade" id="adjustStockModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Adjust Stock Level</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <form>
                            <div class="mb-3">
                                <label class="form-label">Current Quantity</label>
                                <input type="number" class="form-control" value="150" readonly>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">New Quantity</label>
                                <input type="number" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Minimum Stock Level</label>
                                <input type="number" class="form-control" value="20">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Reason for Adjustment</label>
                                <textarea class="form-control" rows="2"></textarea>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-primary" onclick="adjustStock()">Update</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stock History Modal -->
        <div class="modal fade" id="stockHistoryModal" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Stock Movement History</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <h6>Product: Wireless Mouse (SKU-001)</h6>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Type</th>
                                        <th>Quantity</th>
                                        <th>Balance</th>
                                        <th>Notes</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>2024-11-25</td>
                                        <td><span class="badge bg-success">Stock In</span></td>
                                        <td>+50</td>
                                        <td>150</td>
                                        <td>Received from supplier</td>
                                    </tr>
                                    <tr>
                                        <td>2024-11-20</td>
                                        <td><span class="badge bg-danger">Stock Out</span></td>
                                        <td>-30</td>
                                        <td>100</td>
                                        <td>Customer orders</td>
                                    </tr>
                                    <tr>
                                        <td>2024-11-15</td>
                                        <td><span class="badge bg-success">Stock In</span></td>
                                        <td>+80</td>
                                        <td>130</td>
                                        <td>New shipment</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        <div id="StockPrintArea" style="display:none;">
            <div style="text-align:center; margin-bottom:15px;">
                <h2>Current Stock Report</h2>
                <p>Generated: <?php echo date('d/m/Y'); ?></p>
            </div>
            <table id="fullStockDetailsTable" style="width:100%; border-collapse:collapse;">
                <thead>
                    <tr style="background-color:#343a40; color:#fff;">
                        <th style="padding:8px; border:1px solid #000;">ID</th>
                        <th style="padding:8px; border:1px solid #000;">Product Name</th>
                        <th style="padding:8px; border:1px solid #000;">Category</th>
                        <th style="padding:8px; border:1px solid #000;">Current Stock</th>
                        <th style="padding:8px; border:1px solid #000;">Min Stock</th>
                        <th style="padding:8px; border:1px solid #000;">Status</th>
                        <th style="padding:8px; border:1px solid #000;">Last Updated</th>
                    </tr>
                </thead>
                <tbody>
                    <?php

                    while ($stock_data = $allStockQrs->fetch_assoc()) : ?>
                        <tr>
                            <td style="padding:6px; border:1px solid #000;"><?php echo $stock_data["id"]; ?></td>
                            <td style="padding:6px; border:1px solid #000;"><?php echo $stock_data["title"]; ?></td>
                            <td style="padding:6px; border:1px solid #000;"><?php echo $stock_data["category_name"]; ?></td>
                            <td style="padding:6px; border:1px solid #000;"><?php echo $stock_data["qty"]; ?></td>
                            <td style="padding:6px; border:1px solid #000;"><?php echo $stock_data["min_qty"]; ?></td>
                            <td style="padding:6px; border:1px solid #000;">
                                <?php
                                $pid = $stock_data["id"];
                                $instock_rs = Database::search("SELECT `qty` FROM `products`WHERE 'id'='" . $pid . "' ");
                                $instock_data = $instock_rs->fetch_assoc();

                                if ($stock_data["qty"] == 0) {
                                ?>
                                    <span class="badge bg-danger">Out of Stock</span>

                                <?php
                                } elseif ($stock_data["qty"] <= $stock_data["min_qty"]) {
                                ?>
                                    <span class="badge bg-warning">Low Stock</span>
                                <?php
                                } elseif ($stock_data["qty"] > $stock_data["min_qty"]) {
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
                            <td style="padding:6px; border:1px solid #000;"><?php echo $stock_data["datetime_add"]; ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

    <?php
    } else {
        header("Location: adminLogin.php");
    }


    ?>









    <script>
        // Sidebar activelink
        document.querySelectorAll('#sidebar .nav-link').forEach(link => {
            link.addEventListener('click', function() {
                document.querySelectorAll('#sidebar .nav-link').forEach(l => l.classList.remove('active'));
                this.classList.add('active');
            });
        });

        // Dropdown filter functionality
        document.querySelectorAll('.dropdown-menu .dropdown-item').forEach(item => {
            item.addEventListener('click', function(e) {
                e.preventDefault();

                // Remove active class from all items
                document.querySelectorAll('.dropdown-menu .dropdown-item').forEach(i => {
                    i.classList.remove('active');
                });

                // Add active class to clicked item
                this.classList.add('active');

                // Update the filter label
                const filterText = this.textContent.trim();
                document.getElementById('filterLabel').textContent = filterText;

                // Get filter value
                const filter = this.getAttribute('data-filter');

                // Filter table rows
                const rows = document.querySelectorAll('#stockTableBody tr');
                rows.forEach(row => {
                    if (filter === 'all') {
                        row.style.display = '';
                    } else {
                        if (row.getAttribute('data-status') === filter) {
                            row.style.display = '';
                        } else {
                            row.style.display = 'none';
                        }
                    }
                });
            });
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>

    <!-- jsPDF — must come BEFORE your JS file -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js"></script>

    <!-- Your JS file — must come LAST -->
    <script src="script.js"></script>

    <!-- ADD THIS TEMPORARILY TO TEST -->
    <script>
        function searchStockAdmin(keyword) {
            var request = new XMLHttpRequest();
            request.open('GET', 'searchStockProcess.php?k=' + keyword, true);

            request.onload = function() {
                if (request.status === 200) {
                    document.getElementById('stockTableBody').innerHTML = request.responseText;
                }
            };

            request.send();
        }
    </script>

</body>

</html>
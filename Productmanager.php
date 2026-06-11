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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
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
                <!-- Side main bar eka  -->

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
                    <h1 class="h2">Product Management</h1>
                </div>

                <!-- Action Buttons -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <button class="btn btn-primary me-2">
                            <a href="addProduts.php" class="text-decoration-none text-white"> <i class="bi bi-plus-circle"></i> Add Product</a>
                        </button>
                        <button class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                            <i class="bi bi-plus-circle"></i> Add Category
                        </button>
                    </div>
                    <div class="col-md-6">
                        <div class="input-group">
                            <input type="text" class="form-control" id="searchInput" onkeyup="productSearchAdmin(this.value)" placeholder="Search products...">
                            <button class="btn btn-primary" type="button" id="searchButton">
                                <i class="fas fa-search"></i> Search
                            </button>

                        </div>
                    </div>
                </div>

                <?php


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
                $productData_rs = Database::search("SELECT p.*, c.category_name FROM `products` p INNER JOIN category c ON p.category_cat_id = c.cat_id 
            LIMIT $rows_per_page OFFSET $start");
                $productData_num = $productData_rs->num_rows;
                ?>

                <!-- Products Table -->
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover" id="productsTable">
                                <thead class="table-light">
                                    <tr>
                                        <th>Product ID</th>
                                        <th>Product Name</th>
                                        <th>Category</th>
                                        <th>Retail Price</th>
                                        <th>Wholesale Price</th>
                                        <th>Stock</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>

                                <tbody id="productTableBody">

                                    <?php
                                    for ($x = 0; $x < $productData_num; $x++) :
                                        $productData_data = $productData_rs->fetch_assoc();
                                    ?>

                                        <tr>
                                            <td><?php echo $productData_data["id"];  ?></td>
                                            <td><?php echo $productData_data["title"];  ?></td>
                                            <td><?php echo $productData_data["category_name"];  ?></td>
                                            <td>Rs.<?php echo $productData_data["retail_price"];  ?></td>
                                            <td>Rs.<?php echo $productData_data["wholesale_price"];  ?></td>
                                            <td><?php echo $productData_data["qty"];  ?></td>
                                            <td>
                                                <?php if ($productData_data["status_status_id"] == 1) { ?>
                                                    <button class="btn btn-sm btn-success toggle-status"
                                                        onclick="changeProductStatus(<?php echo $productData_data['id']; ?>);">
                                                        <i class="fas fa-toggle-on"></i> Active
                                                    </button>

                                                <?php } else { ?>

                                                    <button class="btn btn-sm btn-danger toggle-status"
                                                        onclick="changeProductStatus(<?php echo $productData_data['id']; ?>);">
                                                        <i class="fas fa-toggle-off"></i> Deactive
                                                    </button>
                                                <?php } ?>
                                            </td>
                                            <td>
                                                <button class="btn btn-sm btn-warning edit-btn" data-bs-toggle="modal" data-bs-target="#editProductModal">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button class="btn btn-sm btn-danger delete-btn" onclick="deleteProduct(<?php echo $productData_data['id']; ?>);">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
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
        </div>




        <!-- Add Category Modal -->
        <div class="modal fade" id="addCategoryModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Add New Category</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div>
                            <div class="mb-3">
                                <label class="form-label">Category Name</label>
                                <input type="text" id="catName" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Admin Code</label>
                                <input type="text" id="AdminCode" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-primary" onclick="AddNewCat();">Save Category</button>
                    </div>
                </div>
            </div>
        </div>

        </div>

    <?php

    } else {
        header("Location: adminlogin.php");
    }

    ?>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.querySelectorAll('#sidebar .nav-link').forEach(link => {
            link.addEventListener('click', function() {
                document.querySelectorAll('#sidebar .nav-link').forEach(l => l.classList.remove('active'));
                this.classList.add('active');
            });
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="script.js"></script>

    Search Qery Script
    <script>
        function productSearchAdmin(keyword) {
            var request = new XMLHttpRequest();
            request.open("GET", "searchProductProcess.php?k=" + keyword, true);

            request.onload = function() {
                if (request.status === 200) {
                    document.getElementById("productTableBody").innerHTML = request.responseText;
                }
            };
            request.send()
        }
    </script>
</body>

</html>
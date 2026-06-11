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

        /* ===== ADD THIS BELOW ===== */
        @media print {

            /* Hide EVERYTHING first */
            body * {
                visibility: hidden;
            }

            /* Then show ONLY the print area */
            #printArea,
            #printArea * {
                visibility: visible;
            }

            /* Position it to fill the page */
            #printArea {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                padding: 20px;
            }

            /* Force table borders to show on print */
            #printArea table {
                border-collapse: collapse;
                width: 100%;
            }

            #printArea th,
            #printArea td {
                border: 1px solid #000 !important;
                padding: 6px 10px !important;
                font-size: 12px;
            }

            #printArea thead {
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
    <div class="d-flex">

        <?php
        if (isset($_SESSION["u"])) {
            $data = $_SESSION["u"];

        ?>

            <!-- ===== SIDEBAR ===== -->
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
                            <i class="bi bi-clipboard-check me-2"></i> Stock Management
                        </a>
                    </li>
                    <li>
                        <a href="" class="nav-link text-white d-flex align-items-center px-3 py-2 rounded fs-5">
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
                        <button class="btn btn-secondary" onclick="adminLogout();">
                            <a href="#" class="nav-link text-white d-flex align-items-center px-3 py-2 rounded">
                                <i class="bi bi-box-arrow-right me-2"></i> Logout
                            </a>
                        </button>
                    </li>
                </ul>
            </nav>
            <!-- ===== END SIDEBAR ===== -->


            <!-- ===== MAIN CONTENT ===== -->
            <main class="col-md-10 ms-sm-auto px-md-4">

                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Customer Management</h1>
                </div>

                <!-- ===== OVERVIEW CARDS ===== -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card text-white bg-primary">
                            <div class="card-body">
                                <h5 class="card-title">Total Customers</h5>
                                <?php
                                $totalR_customers = Database::search("SELECT * FROM `user`");
                                $totalR_customers_num = $totalR_customers->num_rows;
                                ?>
                                <h2><?php echo $totalR_customers_num; ?></h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-white bg-info">
                            <div class="card-body">
                                <h5 class="card-title">Retail Buyers</h5>
                                <?php
                                $totalRetail = Database::search("SELECT * FROM `user` 
                            INNER JOIN `user_type` ON `user`.`user_type_id` = `user_type`.`id` 
                            WHERE `user_type`.`buyer_type` = 'Retail Buyer'");
                                $totalRetail_num = $totalRetail->num_rows;
                                ?>
                                <h2><?php echo $totalRetail_num; ?></h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-white bg-success">
                            <div class="card-body">
                                <h5 class="card-title">Wholesale Buyers</h5>
                                <?php
                                $totalWholesale = Database::search("SELECT * FROM `user` 
                            INNER JOIN `user_type` ON `user`.`user_type_id` = `user_type`.`id` 
                            WHERE `user_type`.`buyer_type` = 'Wholesale Buyer'");
                                $totalWholesale_num = $totalWholesale->num_rows;
                                ?>
                                <h2><?php echo $totalWholesale_num; ?></h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-white bg-warning">
                            <div class="card-body">
                                <h5 class="card-title">Active Today</h5>
                                <?php
                                $totalActive = Database::search("SELECT * FROM `user` WHERE `status_status_id` = '1'");
                                $totalActive_num = $totalActive->num_rows;
                                ?>
                                <h2><?php echo $totalActive_num; ?></h2>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- ===== END OVERVIEW CARDS ===== -->


                <!-- ===== ACTION BUTTONS & SEARCH ===== -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <button class="btn btn-success me-2" onclick="triggerPrint()">
                            <i class=" bi bi-printer-fill"></i> &nbsp; Print
                        </button>
                        <button class="btn btn-secondary me-2" onclick="exportPDF()">
                            <i class="bi bi-file-earmark-fill"></i> PDF
                        </button>
                        <button class="btn btn-secondary">
                            <i class="bi bi-file-earmark-fill"></i> Call Backs
                        </button>
                    </div>
                    <div class="col-md-2">
                        <select class="form-select" id="customerFilter">
                            <option value="all">Filters</option>
                            <option value="retail">Retail Buyers</option>
                            <option value="wholesale">Wholesale Buyers</option>
                            <option value="active">Active Customers</option>
                            <option value="inactive">Inactive Customers</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <div class="input-group">
                            <input type="text" class="form-control" id="searchCustomer"
                                onkeyup="searchStockAdmin(this.value)"
                                placeholder="Search by name, email, or phone...">
                            <button class="btn btn-primary" type="button" id="searchBtn">
                                <i class="bi bi-search"></i> Search
                            </button>
                        </div>
                    </div>
                </div>



                <?php

                //Print on Purpose 
                $allUsersP = Database::search("
            SELECT u.email, u.fname, u.lname, u.mobile,
                   ut.buyer_type, s.status, u.status_status_id
            FROM `user` u
            INNER JOIN `user_type` ut ON u.user_type_id = ut.id
            INNER JOIN `status`    s  ON u.status_status_id = s.status_id");


                // 1. Rows per page
                $rows_per_page = 5;

                // 2. Count total users for page calculation
                $count_result = Database::search("
            SELECT u.email FROM `user` u
            INNER JOIN `user_type` ut ON u.user_type_id = ut.id
            INNER JOIN `status`    s  ON u.status_status_id = s.status_id
        ");
                $nr_of_rows = $count_result->num_rows;

                // 3. Calculate total pages
                $pages = ceil($nr_of_rows / $rows_per_page);
                if ($pages < 1) $pages = 1;

                // 4. Determine current page and OFFSET
                $current_page = isset($_GET["page-nr"]) ? (int)$_GET["page-nr"] : 1;
                if ($current_page < 1) $current_page = 1;
                if ($current_page > $pages) $current_page = $pages;
                $start = ($current_page - 1) * $rows_per_page;

                // 5. Fetch ONLY this page's rows
                $userDetailsRs = Database::search("
            SELECT u.email, u.fname, u.lname, u.mobile,
                   ut.buyer_type, s.status, u.status_status_id
            FROM `user` u
            INNER JOIN `user_type` ut ON u.user_type_id = ut.id
            INNER JOIN `status`    s  ON u.status_status_id = s.status_id
            LIMIT $rows_per_page OFFSET $start
        ");
                $userDetails_num = $userDetailsRs->num_rows;
                ?>


                <!-- ===== CUSTOMERS TABLE ===== -->
                <div id="PrintTable">
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover" id="customersTable">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Phone</th>
                                            <th>Customer Type</th>
                                            <th>Status</th>
                                            <th>Total Orders</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="customerTableBody">

                                        <?php for ($x = 0; $x < $userDetails_num; $x++) :
                                            $userDetails_data = $userDetailsRs->fetch_assoc();
                                        ?>
                                            <tr>
                                                <td><?php echo ($userDetails_data["fname"] . ' ' . $userDetails_data["lname"]); ?></td>
                                                <td><?php echo ($userDetails_data["email"]); ?></td>
                                                <td><?php echo ($userDetails_data["mobile"]); ?></td>
                                                <td>
                                                    <?php if ($userDetails_data["buyer_type"] == "Wholesale Buyer") : ?>
                                                        <span class="badge bg-success"><?php echo $userDetails_data["buyer_type"]; ?></span>
                                                    <?php else : ?>
                                                        <span class="badge bg-info"><?php echo $userDetails_data["buyer_type"]; ?></span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php if ($userDetails_data["status_status_id"] == 1) : ?>
                                                        <button class="btn btn-sm btn-success toggle-status">
                                                            <i class="bi bi-toggle-on me-1"></i>Activated
                                                        </button>
                                                    <?php else : ?>
                                                        <button class="btn btn-sm btn-danger toggle-status">
                                                            <i class="bi bi-toggle-off me-1"></i>Deactivated
                                                        </button>
                                                    <?php endif; ?>
                                                </td>
                                                <td>24</td>
                                                <td>
                                                    <button class="btn btn-sm btn-primary view-btn"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#viewCustomerModal">
                                                        <i class="bi bi-eye-fill"></i>
                                                    </button>
                                                    <button class="btn btn-sm btn-danger delete-btn">
                                                        <i class="bi bi-trash-fill"></i>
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
                </div>

            </main>



            <!-- ===== ADD CUSTOMER MODAL ===== -->
            <div class="modal fade" id="addCustomerModal" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Add New Customer</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <form id="addCustomerForm">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Full Name *</label>
                                        <input type="text" class="form-control" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Email *</label>
                                        <input type="email" class="form-control" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Phone *</label>
                                        <input type="tel" class="form-control" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Customer Type *</label>
                                        <select class="form-select" id="customerType" required>
                                            <option value="">Select Type</option>
                                            <option value="retail">Retail Buyer (Standard User)</option>
                                            <option value="wholesale">Wholesale Buyer</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <label class="form-label">Address</label>
                                        <textarea class="form-control" rows="2"></textarea>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">City</label>
                                        <input type="text" class="form-control">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Country</label>
                                        <input type="text" class="form-control">
                                    </div>
                                </div>
                                <div id="wholesaleFields" style="display: none;">
                                    <hr>
                                    <h6 class="text-success">Wholesale Buyer Details</h6>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Company Name</label>
                                            <input type="text" class="form-control">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Tax ID / Business License</label>
                                            <input type="text" class="form-control">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Discount Percentage</label>
                                            <input type="number" class="form-control" placeholder="e.g., 15">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Credit Limit</label>
                                            <input type="number" class="form-control" placeholder="e.g., 5000">
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="button" class="btn btn-primary" onclick="saveCustomer()">Save Customer</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- ===== END ADD CUSTOMER MODAL ===== -->


            <!-- ===== EDIT CUSTOMER MODAL ===== -->
            <div class="modal fade" id="editCustomerModal" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Edit Customer</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <form id="editCustomerForm">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Full Name *</label>
                                        <input type="text" class="form-control" value="John Smith" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Email *</label>
                                        <input type="email" class="form-control" value="john.smith@email.com" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Phone *</label>
                                        <input type="tel" class="form-control" value="+1 234 567 8901" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Customer Type *</label>
                                        <select class="form-select" required>
                                            <option value="retail" selected>Retail Buyer (Standard User)</option>
                                            <option value="wholesale">Wholesale Buyer</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <label class="form-label">Address</label>
                                        <textarea class="form-control" rows="2">123 Main Street</textarea>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="button" class="btn btn-primary" onclick="updateCustomer()">Update Customer</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- ===== END EDIT CUSTOMER MODAL ===== -->


            <!-- ===== VIEW CUSTOMER MODAL ===== -->
            <div class="modal fade" id="viewCustomerModal" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Customer Details</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6>Personal Information</h6>
                                    <p><strong>Name:</strong> John Smith</p>
                                    <p><strong>Email:</strong> john.smith@email.com</p>
                                    <p><strong>Phone:</strong> +1 234 567 8901</p>
                                    <p><strong>Type:</strong> <span class="badge bg-info">Retail Buyer</span></p>
                                    <p><strong>Status:</strong> <span class="badge bg-success">Active</span></p>
                                </div>
                                <div class="col-md-6">
                                    <h6>Account Information</h6>
                                    <p><strong>Customer ID:</strong> C001</p>
                                    <p><strong>Joined Date:</strong> Jan 15, 2024</p>
                                    <p><strong>Total Orders:</strong> 24</p>
                                    <p><strong>Total Spent:</strong> $3,450.00</p>
                                    <p><strong>Last Order:</strong> Nov 20, 2024</p>
                                </div>
                            </div>
                            <hr>
                            <h6>Address</h6>
                            <p>123 Main Street, New York, NY 10001, USA</p>
                            <hr>
                            <h6>Recent Orders</h6>
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Order ID</th>
                                            <th>Date</th>
                                            <th>Amount</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>#ORD-1024</td>
                                            <td>Nov 20, 2024</td>
                                            <td>$150.00</td>
                                            <td><span class="badge bg-success">Delivered</span></td>
                                        </tr>
                                        <tr>
                                            <td>#ORD-0989</td>
                                            <td>Nov 10, 2024</td>
                                            <td>$89.99</td>
                                            <td><span class="badge bg-success">Delivered</span></td>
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
            <!-- ===== END VIEW CUSTOMER MODAL ===== -->




    </div>



    <div id="printArea" style="display:none;">
        <div style="text-align:center; margin-bottom:15px;">
            <h2>Customer Report</h2>
            <p>Generated: <?php echo date('d/m/Y'); ?></p>
        </div>
        <table id="fullCustomersTable" style="width:100%; border-collapse:collapse;">
            <thead>
                <tr style="background-color:#343a40; color:#fff;">
                    <th style="padding:8px; border:1px solid #000;">#</th>
                    <th style="padding:8px; border:1px solid #000;">Name</th>
                    <th style="padding:8px; border:1px solid #000;">Email</th>
                    <th style="padding:8px; border:1px solid #000;">Phone</th>
                    <th style="padding:8px; border:1px solid #000;">Type</th>
                    <th style="padding:8px; border:1px solid #000;">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $count = 1;
                while ($row = $allUsersP->fetch_assoc()) : ?>
                    <tr>
                        <td style="padding:6px; border:1px solid #000;"><?php echo $count++; ?></td>
                        <td style="padding:6px; border:1px solid #000;"><?php echo ($row['fname'] . ' ' . $row['lname']); ?></td>
                        <td style="padding:6px; border:1px solid #000;"><?php echo ($row['email']); ?></td>
                        <td style="padding:6px; border:1px solid #000;"><?php echo ($row['mobile']); ?></td>
                        <td style="padding:6px; border:1px solid #000;"><?php echo ($row['buyer_type']); ?></td>
                        <td style="padding:6px; border:1px solid #000;"><?php echo ($row['status']); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

    <?php
        } else {
            header("Location: adminlogin.php");
        }


    ?>
    </div>

    <!-- Bootstrap first -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- jsPDF — must come BEFORE your JS file -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js"></script>

    <!-- Your JS file — must come LAST -->
    <script src="script.js"></script>

    <script>
        function searchStockAdmin(keyword) {
            var request = new XMLHttpRequest();
            request.open('GET', 'searchUserDetails.php?k=' + keyword, true);

            request.onload = function() {
                if (request.status === 200) {
                    document.getElementById('customerTableBody').innerHTML = request.responseText;
                }
            };

            request.send();
        }
    </script>

</body>

</html>
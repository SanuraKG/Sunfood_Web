<?php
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
    </style>
</head>

<body>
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


        <!-- Sidebar -->

        <!-- Main Content -->
        <main class="col-md-10 ms-sm-auto px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Customer Management</h1>
            </div>


            <!-- OverView Cards Database connection  -->



            <!-- Overview Cards -->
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
                            $totalRetail = Database::search("SELECT * FROM `user` INNER JOIN `user_type` ON `user`.`user_type_id` = `user_type`.`id` 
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
                            $totalWholesale = Database::search("SELECT * FROM `user` INNER JOIN `user_type` ON `user`.`user_type_id` = `user_type`.`id` 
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
                            $totalActive = Database::search("SELECT * FROM `user` WHERE `status_status_id`= '1'");
                            $totalActive_num = $totalActive->num_rows;

                            ?>
                            <h2><?php echo $totalActive_num ; ?></h2>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="row mb-3">
                <div class="col-md-4">
                    <button class="btn btn-primary me-2" data-bs-toggle="modal" data-bs-target="#addCustomerModal">
                        <i class="fas fa-plus me-1"></i> Add Customer
                    </button>
                    <button class="btn btn-success me-2" data-bs-toggle="modal" data-bs-target="#bulkUploadModal">
                        <i class="bi bi-printer-fill"></i> &nbsp; Print
                    </button>
                    <button class="btn btn-secondary">
                        <i class="bi bi-file-earmark-fill"></i> PDF
                    </button>
                    <button class="btn btn-secondary">
                        <i class="bi bi-file-earmark-fill"></i> Call Backs
                    </button>

                </div>
                <div class="col-md-1">
                    <select class="form-select" id="customerFilter">
                        <option value="all">Filters</option>
                        <option value="retail">Retail Buyers</option>
                        <option value="wholesale">Wholesale Buyers</option>
                        <option value="active">Active Customers</option>
                        <option value="inactive">Inactive Customers</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <div class="input-group">
                        <input type="text" class="form-control" id="searchCustomer" placeholder="Search customers by name, email, or phone...">
                        <button class="btn btn-primary" type="button" id="searchBtn">
                            <i class="fas fa-search"></i> Search
                        </button>
                    </div>
                </div>
            </div>

            <!-- Customers Table -->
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
                            <?php
                            // Need to add order details later 
                            $mainQ = "SELECT 
    `user`.`email`,
    `user`.`fname`,
    `user`.`lname`,
    `user`.`mobile`,
    `user_type`.`buyer_type`,
    `status`.`status`,
    `user`.`status_status_id`
FROM `user` 
INNER JOIN `user_type` ON `user`.`user_type_id` = `user_type`.`id` 
INNER JOIN `status` ON `user`.`status_status_id` = `status`.`status_id`";
                            $userDetailsRs = Database::search($mainQ);
                            $userDetails_num = $userDetailsRs->num_rows;



                            for ($x = 0; $x < $userDetails_num; $x++) {
                                $userDetails_data = $userDetailsRs->fetch_assoc();

                            ?>
                                <tbody id="customerTableBody">
                                    <tr data-type="retail" data-status="active">

                                        <td><?php echo $userDetails_data["fname"]; ?> <?php echo $userDetails_data["lname"]; ?></td>
                                        <td><?php echo $userDetails_data["email"]; ?></td>
                                        <td><?php echo $userDetails_data["mobile"]; ?></td>
                                        <td><span class="badge bg-info"><?php echo $userDetails_data["buyer_type"]; ?></span></td>
                                        <td>
                                            <button class="btn btn-sm btn-success toggle-status">
                                                <i class="fas fa-toggle-on"></i> <?php echo $userDetails_data["status"]; ?>
                                            </button>
                                        </td>
                                        <td>24</td>
                                        <td>
                                            <button class="btn btn-sm btn-primary view-btn" data-bs-toggle="modal" data-bs-target="#viewCustomerModal">
                                                <i class="bi bi-eye-fill"></i>
                                            </button>
                                            <button class="btn btn-sm btn-danger delete-btn">
                                                <i class="bi bi-trash-fill"></i>
                                            </button>
                                        </td>
                                    </tr>

                                </tbody>

                            <?php

                            }
                            ?>
                        </table>
                    </div>
                </div>
            </div>
        </main>


        <!-- Add Customer Modal -->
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

        <!-- Edit Customer Modal -->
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

        <!-- View Customer Modal -->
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

        <!-- Bulk Upload Modal -->
        <div class="modal fade" id="bulkUploadModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Bulk Upload Customers</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Upload CSV File</label>
                            <input type="file" class="form-control" accept=".csv">
                            <small class="text-muted">CSV should contain: Name, Email, Phone, Type (retail/wholesale)</small>
                        </div>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> Download sample CSV template
                            <a href="#" class="alert-link">here</a>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-success" onclick="uploadBulk()">Upload</button>
                    </div>
                </div>
            </div>
        </div>







        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
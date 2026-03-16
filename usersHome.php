<?php
include "connection.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | Users </title>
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
                    <a href="#" class="nav-link text-white d-flex align-items-center px-3 py-2 rounded fs-5">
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
                <h1 class="h2">User Details</h1>
            </div>


            <!-- users Details  -->

            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card text-white bg-primary">
                        <div class="card-body">
                            <?php
                            $numuser_rs = Database::search("SELECT * FROM `user`");
                            $user_final = $numuser_rs->num_rows;
                            ?>
                            <h5 class="card-title">Total Products</h5>
                            <h2>
                                <?php
                                if ($user_final >= 1) {
                                    echo $user_final;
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
                            <h5 class="card-title">Active Users</h5>
                            <?php
                            $activelist_rs = Database::search("SELECT * FROM `user` WHERE `status_status_id`='1' ");
                            $useractiveFinal = $activelist_rs->num_rows;
                            ?>

                            <h2><?php echo $useractiveFinal  ?></h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card text-white bg-danger">
                        <div class="card-body">
                            <h5 class="card-title">In Active Users</h5>
                            <?php
                            $inActiveUsers = Database::search("SELECT * FROM `user` WHERE `status_status_id` = '2'");
                            $inActiveUsersFinal = $inActiveUsers->num_rows;
                            ?>
                            <h2>
                                <?php
                                if ($inActiveUsersFinal >= 1) {
                                    echo $inActiveUsersFinal;
                                } else {
                                ?>
                                    <h4 class="text-dark"> No Any InActive Users </h4>
                                <?php
                                }
                                ?>
                            </h2>
                        </div>
                    </div>
                </div>

                
                <div class="col-md-3">
                    <div class="card text-white bg-primary">
                        <div class="card-body">
                            <h5 class="card-title">Sales Callbacks</h5>
                            <?php
                            $callbacks = Database::search("SELECT * FROM `callbacks` ");
                            $callbacks_rs = $callbacks->num_rows;
                            ?>
                            <h2>
                                <?php
                                if ($callbacks_rs >= 1) {
                                    echo $callbacks_rs;
                                } else {
                                ?>
                                    <h5 class="text-dark"> No Any Callbacks </h5>
                                <?php
                                }
                                ?>
                            </h2>
                        </div>
                    </div>
                </div>


            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <button class="btn btn-primary me-2 btn-lg">
                       <a href="" class="text-decoration-none "></a> <i class="bi bi-printer-fill"></i> Print Report
                    </button>
                    
                    <button class="btn btn-danger btn-lg"  >
                       <a href="callBackPanel.php" class="text-decoration-none"></a><i class="bi bi-headset"></i> Call Backs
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
                        <input type="text" class="form-control" id="searchStock" placeholder="Search products...">
                        <button class="btn btn-primary" type="button" id="searchStockBtn">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Stock Table -->
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover" id="stockTable">
                            <thead class="table-light">
                                <tr>
                                    <th>SKU</th>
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
                                <tr data-status="in-stock">
                                    <td>SKU-001</td>
                                    <td>Wireless Mouse</td>
                                    <td>Electronics</td>
                                    <td>150</td>
                                    <td>20</td>
                                    <td><span class="badge bg-success">In Stock</span></td>
                                    <td>2024-11-25</td>
                                    <td>
                                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#adjustStockModal">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#stockHistoryModal">
                                            <i class="bi bi-clock-history"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr data-status="in-stock">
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
                                </tr>
                            </tbody>
                        </table>
                    </div>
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
                                <option value="">Select Product</option>
                                <option>Wireless Mouse</option>
                                <option>Mechanical Keyboard</option>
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
                    <form>
                        <div class="mb-3">
                            <label class="form-label">Product</label>
                            <select class="form-select" required>
                                <option value="">Select Product</option>
                                <option>Wireless Mouse</option>
                                <option>Mechanical Keyboard</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Quantity to Add</label>
                            <input type="number" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Supplier</label>
                            <input type="text" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Notes</label>
                            <textarea class="form-control" rows="2"></textarea>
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
                                <option value="">Select Product</option>
                                <option>Wireless Mouse</option>
                                <option>Mechanical Keyboard</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Quantity to Remove</label>
                            <input type="number" class="form-control" required>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Sidebar active link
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

        // Search functionality
        document.getElementById('searchStockBtn').addEventListener('click', function() {
            searchStock();
        });

        document.getElementById('searchStock').addEventListener('keyup', function(e) {
            if (e.key === 'Enter') {
                searchStock();
            }
        });

        function searchStock() {
            const searchValue = document.getElementById('searchStock').value.toLowerCase();
            const rows = document.querySelectorAll('#stockTableBody tr');

            rows.forEach(row => {
                const sku = row.cells[0].textContent.toLowerCase();
                const productName = row.cells[1].textContent.toLowerCase();

                if (sku.includes(searchValue) || productName.includes(searchValue)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }
    </script>
</body>

</html>
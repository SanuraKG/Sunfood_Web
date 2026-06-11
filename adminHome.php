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
    </style>
</head>

<body>
    <!-- Side main bar eka  -->
    <div class="d-flex">
        <?php
        if (isset($_SESSION["u"])) {
            $data = $_SESSION["u"];


        ?>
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
                            <i class="bi bi-clipboard-check"></i> &nbsp;Stock Management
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

            <div id="content" class="flex-grow-1">

                <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom">
                    <div class="container-fluid">
                        <h5 class="mb-0">Admin Dashboard</h5>

                        <div class="ms-auto d-flex align-items-center">

                            <div class="dropdown me-3">
                                <button class="btn btn-light position-relative" type="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-envelope fs-5"></i>
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                        3
                                    </span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><a class="dropdown-item" href="#">New message from John</a></li>
                                    <li><a class="dropdown-item" href="#">New message from Sarah</a></li>
                                    <li><a class="dropdown-item" href="#">New message from Mike</a></li>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    <li><a class="dropdown-item" href="#">View all messages</a></li>
                                </ul>
                            </div>

                            <div class="dropdown me-3">
                                <button class="btn btn-light position-relative" type="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-bell fs-5"></i>
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning">
                                        5
                                    </span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><a class="dropdown-item" href="#">New user registered</a></li>
                                    <li><a class="dropdown-item" href="#">Order #1234 completed</a></li>
                                    <li><a class="dropdown-item" href="#">Server maintenance scheduled</a></li>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    <li><a class="dropdown-item" href="#">View all notifications</a></li>
                                </ul>
                            </div>

                            <div class="dropdown">
                                <button class="btn btn-light d-flex align-items-center" type="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-person-circle fs-4 me-2"></i>
                                    <span><?php echo $data["adminName"] ?></span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">

                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    <li><a class="dropdown-item" onclick="adminLogout();"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </nav>


                <div class="container-fluid p-4">
                    <h2 class="mb-4">Key Perfomance</h2>


                    <div class="row mb-4">
                        <div class="col-md-3 mb-3">
                            <div class="card text-white bg-primary">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="card-title text-uppercase mb-0">Users</h6>
                                            <?php
                                            $totalR_q = Database::search("SELECT * FROM `user`");
                                            $totalR_num = $totalR_q->num_rows;
                                            ?>
                                            <h2 class="mb-0"><?php echo $totalR_num; ?></h2>
                                        </div>
                                        <i class="bi bi-people fs-1"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card text-white bg-success">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="card-title text-uppercase mb-0">Revenue</h6>
                                            <h2 class="mb-0">$45,678</h2>
                                        </div>
                                        <i class="bi bi-cash-stack fs-1"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card text-white bg-warning">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="card-title text-uppercase mb-0">Orders</h6>
                                            <h2 class="mb-0">567</h2>
                                        </div>
                                        <i class="bi bi-cart3 fs-1"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card text-white bg-info">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="card-title text-uppercase mb-0">Products</h6>
                                            <h2 class="mb-0">89</h2>
                                        </div>
                                        <i class="bi bi-box-seam fs-1"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>



                    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                        <h2 class="fw-bold mb-0">
                            Current Stock
                        </h2>
                        <a href="stockManagment.php" class="btn btn-primary">
                            Manage All stocks <i class="fas fa-arrow-right ms-2"></i>
                        </a>


                    </div>


                    <div class="container-fluid ">

                        <div class="row mb-3">
                            <?php
                            $stock_query = Database::search("SELECT `qty`,`title` FROM `products` LIMIT 4 ");
                            $stock_num = $stock_query->num_rows;

                            for ($s = 0; $s < $stock_num; $s++) {
                                $stock_data = $stock_query->fetch_assoc();



                            ?>


                                <div class="col-md-3 mb-3">
                                    <div class="card text-dark">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-center">


                                                <div class="">
                                                    <h6 class="card-title text-uppercase mb-0"><?php echo $stock_data["title"] ?></h6>
                                                    <h2 class="mb-0"><?php echo $stock_data["qty"] ?></h2>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php

                            }
                            ?>

                        </div>


                    </div>


                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Recent Orders</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Customer</th>
                                            <th>Product</th>
                                            <th>Amount</th>
                                            <th>Status</th>
                                            <th>Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>1001</td>
                                            <td>John Doe</td>
                                            <td>Laptop</td>
                                            <td>$1,200</td>
                                            <td><span class="badge bg-success">Completed</span></td>
                                            <td>2024-01-15</td>
                                        </tr>
                                        <tr>
                                            <td>1002</td>
                                            <td>Jane Smith</td>
                                            <td>Smartphone</td>
                                            <td>$800</td>
                                            <td><span class="badge bg-warning">Pending</span></td>
                                            <td>2024-01-16</td>
                                        </tr>
                                        <tr>
                                            <td>1003</td>
                                            <td>Mike Johnson</td>
                                            <td>Tablet</td>
                                            <td>$450</td>
                                            <td><span class="badge bg-success">Completed</span></td>
                                            <td>2024-01-17</td>
                                        </tr>
                                        <tr>
                                            <td>1004</td>
                                            <td>Sarah Williams</td>
                                            <td>Headphones</td>
                                            <td>$150</td>
                                            <td><span class="badge bg-info">Processing</span></td>
                                            <td>2024-01-18</td>
                                        </tr>
                                        <tr>
                                            <td>1005</td>
                                            <td>David Brown</td>
                                            <td>Monitor</td>
                                            <td>$350</td>
                                            <td><span class="badge bg-success">Completed</span></td>
                                            <td>2024-01-19</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>


            </div>


        <?php
        } else {
            header("Location: adminLogin.php");
        }

        ?>

    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.querySelectorAll('#sidebar .nav-link').forEach(link => {
            link.addEventListener('click', function() {
                document.querySelectorAll('#sidebar .nav-link').forEach(l => l.classList.remove('active'));
                this.classList.add('active');
            });
        });
    </script>
    <script src="script.js"></script>
</body>

</html>
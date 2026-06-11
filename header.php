<?php
session_start();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="bootstrap.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            padding-top: 80px;
            background-color: #f5f5f5;
        }

        .navbar-custom {
            background-color: #1E90FF;
            padding: 1rem 2rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: bold;
            color: #fff !important;
            letter-spacing: -0.5px;
        }

        .navbar-nav .nav-link {
            color: #fff !important;
            margin: 0 0.5rem;
            padding: 0.5rem 1rem;
            transition: color 0.3s;
        }

        .navbar-nav .nav-link:hover {
            color: #5333ed !important;
        }

        .btn-login {
            background-color: transparent;
            border: none;
            color: #fff;
            padding: 0.5rem 1rem;
            margin-right: 0.5rem;
            height: 40px;
            display: inline-flex;
            align-items: center;
        }

        .btn-login:hover {
            color: #5333ed;
        }

        .btn-try {
            background-color: #fff;
            color: #1a1a1a;
            border: none;
            padding: 0.5rem 1.5rem;
            border-radius: 4px;
            font-weight: 500;
            transition: background-color 0.3s;
            height: 40px;
            display: inline-flex;
            align-items: center;
        }

        .btn-try:hover {
            background-color: #e0e0e0;
        }

        .content-section {
            padding: 3rem 0;
            text-align: center;
        }

        .content-section h1 {
            margin-bottom: 2rem;
        }
    </style>
</head>

<body>
    <!-- Fixed Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="home.php">
                <img src="Branding/SunFood-Re-BrandingF.png" alt="SunFood Logo" height="60" width="70">
            </a>


            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link fw-bold" href="home.php">HOME</a>
                    </li>

                    <!-- <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            Solutions
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">For Agencies</a></li>
                            <li><a class="dropdown-item" href="#">For Enterprise</a></li>
                            <li><a class="dropdown-item" href="#">For Developers</a></li>
                        </ul>
                    </li> -->
                    <li class="nav-item">
                        <a class="nav-link fw-bold" href="AbtUs.php">ABOUT US</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link fw-bold" href="shop.php">SHOP</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-bold" href="contactUs.php">CONTACT US</a>
                    </li>


                </ul>
                <?php
           

                if (isset($_SESSION["u"])) {
                    $data = $_SESSION["u"];
                ?>
                    <div class="btn-group me-4">
                        <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle"></i> &nbsp; <?php echo  $data["fname"]; ?>
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item gap-2" href="#"><i class="bi bi-chat-dots"></i> &nbsp; Message</a></li>
                            <li><a class="dropdown-item" href="wishlist.php"><i class="bi bi-bag-heart-fill"></i> &nbsp; Wishlist</a></li>
                            <li><a class="dropdown-item" href="userProfile.php"><i class="bi bi-gear"></i> &nbsp;Profile Settings</a></li>
                            <li><a class="dropdown-item" href="userProfile.php"><i class="bi bi-shield-fill-exclamation"></i> &nbsp;Contact Admin</a></li>



                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2" href="#">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-box-arrow-right" viewBox="0 0 16 16">
                                        <path fill-rule="evenodd" d="M10 12.5a.5.5 0 0 1-.5.5h-8a.5.5 0 0 1-.5-.5v-9a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 .5.5v2a.5.5 0 0 0 1 0v-2A1.5 1.5 0 0 0 9.5 2h-8A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h8a1.5 1.5 0 0 0 1.5-1.5v-2a.5.5 0 0 0-1 0z" />
                                        <path fill-rule="evenodd" d="M15.854 8.354a.5.5 0 0 0 0-.708l-3-3a.5.5 0 0 0-.708.708L14.293 7.5H5.5a.5.5 0 0 0 0 1h8.793l-2.147 2.146a.5.5 0 0 0 .708.708z" />
                                    </svg>
                                    <span onclick="logOut();">Logout</span>
                                </a>
                            </li>

                        </ul>
                    </div>
                <?php
                } else {
                ?>

                    <a href="index.php" class="btn btn-btn-outline-success text-decoration-none fw-bold">Signin OR Signup</a>

                <?php
                }
                ?>



                <a href="cart.php" class="text-decoration-none text-dark">
                    <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="currentColor" class="bi bi-cart-fill ml-1" viewBox="0 0 16 16">
                        <path d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .491.592l-1.5 8A.5.5 0 0 1 13 12H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5M5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4m7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4m-7 1a1 1 0 1 1 0 2 1 1 0 0 1 0-2m7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2" />
                    </svg>
                </a>


            </div>
        </div>
    </nav>
    <script src="bootstrap.bundle.js"></script>
    <script src="bootstrap.js"></script>
    <script src="script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>

</html>
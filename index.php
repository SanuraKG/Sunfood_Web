<?php

include "connection.php";

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <title>Journey With US</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="bootstrap.css">

</head>

<body class="bggg">
    <div class="container-fluid d-flex justify-content-center align-items-center min-vh-100 py-4">
        <div class="containerr">
            <!-- Login Form -->

            <?php
            $email = "";
            $password = "";

            if (isset($_COOKIE["email"])) {
                $email = $_COOKIE["email"];
            }

            if (isset($_COOKIE["password"])) {
                $password = $_COOKIE["password"];
            }

            ?>
            <div class="form-boxx login">
                <form class="ffrm">
                    <img src="Branding/SunFood-Re-BrandingF.png" class="p-0 justify-content-center rounded mx-auto d-block img-fluid" alt="" width="220px" height="190px">
                    <h1 class="h22">Login</h1>

                    <div class="mb-3">
                        <label for="login-email" class="form-label">Email</label>
                        <div class="input-group">
                            <input type="email" class="form-control" id="lemail" placeholder="Enter your email"
                                value="<?php
                                        echo $email;
                                        ?>">
                            <span class="input-group-text">
                                <i class="fa fa-envelope"></i>
                            </span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="login-password" class="form-label">Password</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="lpassword" placeholder="Enter your password"

                                value="<?php
                                        echo $password;
                                        ?>">
                            <span class=" input-group-text">
                                <i class="fa fa-lock"></i>
                            </span>
                        </div>
                    </div>


                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="rememberme">
                            <label class="form-check-label" for="rememberme">
                                Remember Me
                            </label>
                        </div>
                        <a href="#" class="text-decoration-none" onclick="forgotPassword();">Forgot Password?</a>
                    </div>




                    <button type="button" class="btn btn-login btn-user" onclick="signIn();">
                        <i class="fa fa-user me-2"></i>
                        User Login
                    </button>
                    <button type="button" class="btn btn-login btn-admin"><a href="adminLogin.php" class="text-decoration-none text-white" target="_blank">
                            <i class="fa fa-user-shield me-2"></i>Admin Login</a>
                    </button>
                </form>
            </div>

            <!-- Register Form -->
            <div class="form-boxx register">

                <form class="ffrm">
                    <img src="Branding/SunFood-Re-BrandingF.png" class="p-0 justify-content-center rounded mx-auto d-block img-fluid" alt="" width="220px" height="190px">
                    <h1 class="h22">Register Now</h1>

                    <div class="row g-5">

                        <div class="col-md-6 mt-4">
                            <label for="first-name" class="form-label">First Name</label>
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="First name" id="first_name">
                                <span class="input-group-text">
                                    <i class="fa fa-user"></i>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6 mt-4">
                            <label for="last-name" class="form-label">Last Name</label>
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Last name" id="last_name">
                                <span class="input-group-text">
                                    <i class="fa fa-user"></i>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="register-email" class="form-label">Email</label>
                        <div class="input-group">
                            <input type="email" class="form-control" placeholder="Enter your email" id="register_email">
                            <span class="input-group-text">
                                <i class="fa fa-envelope"></i>
                            </span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="register-password" class="form-label">Password</label>
                        <div class="input-group">
                            <input type="password" class="form-control" placeholder="Create password" id="register_password">
                            <span class="input-group-text">
                                <i class="fa fa-lock"></i>
                            </span>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Gender</label>
                            <div class="input-group">
                                <select class="form-select" id="gender" required>


                                    <option value="0">Select Gender</option>

                                    <!-- Gender insert  -->

                                    <?php

                                    $gender_rs = Database::search("SELECT * FROM `gender`");
                                    $amount = $gender_rs->num_rows;

                                    for ($x = 0; $x < $amount; $x++) {
                                        $data = $gender_rs->fetch_assoc();


                                    ?>
                                        <option value="<?php
                                                        echo $data["gender_id"];
                                                        ?> 
                                         ">

                                            <?php
                                            echo $data["gender_name"];
                                            ?>

                                        </option>
                                    <?php
                                    }
                                    ?>

                                </select>
                                <span class="input-group-text">
                                    <i class="fa fa-venus-mars"></i>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="phone" class="form-label">Phone Number</label>
                            <div class="input-group">
                                <input type="tel" class="form-control" placeholder="Phone number" id="phone">
                                <span class="input-group-text">
                                    <i class="fa fa-phone"></i>
                                </span>
                            </div>
                        </div>


                    </div>



                    <button type="button" class="btn btn-register mt-3" onclick="signup();">

                        Register
                    </button>
                </form>
            </div>

            <!-- Toggle Box with Curved Overlay -->
            <div class="tog-boxx">
                <!-- Left Panel -->
                <div class="tog-panel tog-left">

                    <h1 class="tg-1 mt-0">Welcome Back !</h1>
                    <p class="pp">Don't have an Account?</p>
                    <button class="bttn reg-btn" type="button">Click to Register</button>
                </div>

                <!-- Right Panel  -->
                <div class="tog-panel tog-right">
                    <h1 class="tg-1">Welcome Back</h1>
                    <p class="pp">Already Have an Account?</p>
                    <button class="bttn login-btn" type="button">Click to Login</button>
                </div>
            </div>
        </div>
    </div>


    <!-- Modal For Forget Password  -->


    <div class="modal fade" id="forgetPm" tabindex="-1">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">New message</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="form-group">
                            <label class="col-form-label">New Password:</label>
                            <input type="password" class="form-control" id="newfp">
                            <button id="newfpb" class="btn btn-outline-secondary" type="button" onclick="showPassword1();">Show</button>
                        </div>
                        <div class="form-group">
                            <label class="col-form-label">ReType Password:</label>
                            <input type="password" class="form-control" id="newrfp">
                            <button id="newrfpb" class="btn btn-outline-secondary" type="button" onclick="showPassword2();">Show</button>
                        </div>
                        <div class="form-group">
                            <label class="col-form-label">Verification Code: </label>
                            <input type="text" class="form-control" id="vcode">
                        </div>

                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" onclick="resetPassword();">Reset Password</button>
                </div>
            </div>
        </div>
    </div>



    <!-- Modal For Forget Password  -->











    <script>
        const containerr = document.querySelector('.containerr');
        const registerBttn = document.querySelector('.reg-btn');
        const loginBttn = document.querySelector('.login-btn');

        registerBttn.addEventListener('click', () => {
            containerr.classList.add('active');
        });

        loginBttn.addEventListener('click', () => {
            containerr.classList.remove('active');
        });
    </script>







    <script src="script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="bootstrap.bundle.js"></script>

</body>

</html>
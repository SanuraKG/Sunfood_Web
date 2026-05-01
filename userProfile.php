<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile | SUN FOODS</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="bootstrap.css">
    <link rel="stylesheet" href="style.css">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">


</head>

<body>
    <?php include 'header.php';
    include "connection.php";

    if (isset($_SESSION["u"])) {

        $email = $_SESSION["u"]["email"];

        $details_result = Database::search("SELECT * FROM `user` INNER JOIN `gender` ON user.gender_gender_id = gender.gender_id 
        WHERE `email` =  '" . $email . "'");

        $image_result = Database::search("SELECT * FROM `profile_img` WHERE `user_email` = '" . $email . "'");

        $address_result = Database::search("SELECT * FROM `user_address` INNER JOIN `city` ON 
        user_address.city_city_id=city.city_id INNER JOIN `district`
         ON city.district_district_id=district.district_id INNER JOIN
         `province` ON district.province_province_id = province.province_id WHERE `user_email` ='" . $email . "' ");

        $user_details = $details_result->fetch_assoc();
        $image_details = $image_result->fetch_assoc();
        $address_details = $address_result->fetch_assoc();
    }


    ?>

    <div class="container-fluid py-3 py-md-5">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-10 col-xl-8">

                <div class="card shadow-lg border-0">


                    <div class="card-header bg-primary text-white text-center py-3 py-md-4">
                        <div class="position-relative d-inline-block mb-3">
                            <?php
                            // Determine the image source based on PHP variables
                            $imageSrc = empty($image_details["path"]) ? "Resources/new_user.svg" : $image_details["path"];
                            ?>

                            <img src="<?php echo $imageSrc; ?>"
                                alt="Profile Picture"
                                class="rounded-circle border border-3 border-white"
                                width="150"
                                height="150"
                                id="profileImage">

                            <input type="file" id="imageUpload" class="d-none" accept="image/*">

                            <label for="imageUpload" class="position-absolute bottom-0 end-0 bg-white rounded-circle p-2" style="cursor: pointer;">
                                <i class="fas fa-camera text-primary"></i>
                            </label>
                        </div>

                        <h4 class="mb-1" id="displayName"><?php echo $user_details["fname"] . " " . $user_details["lname"]; ?></h4>
                        <p class="mb-0 opacity-75 small"><?php echo $email ?></p>
                    </div>

                    <div class="card-body p-3 p-md-4">

                        <div class="alert alert-success alert-dismissible fade" role="alert">
                            <i class="fas fa-check-circle me-2"></i>Profile updated successfully!
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>

                        <h5 class="mb-3 mb-md-4">
                            <i class="fas fa-user text-primary me-2"></i>Personal Information
                        </h5>

                        <form id="profileForm">

                            <div class="row g-2 g-md-3 mb-3">
                                <div class="col-12 col-md-6">
                                    <label for="firstName" class="form-label fw-semibold small">First Name</label>
                                    <input type="text" class="form-control" id="firstName" value="<?php echo  $user_details["fname"]; ?>">
                                </div>
                                <div class="col-12 col-md-6">
                                    <label for="lastName" class="form-label fw-semibold small">Last Name</label>
                                    <input type="text" class="form-control" id="lastName" value="<?php echo $user_details["lname"]; ?>">
                                </div>
                            </div>


                            <div class="mb-3">
                                <label for="mobile" class="form-label fw-semibold small">Mobile</label>
                                <input type="tel" class="form-control" id="mobile" value="<?php echo $user_details["mobile"]; ?>">
                            </div>


                            <div class="mb-3">
                                <label for="password" class="form-label fw-semibold small">Password</label>
                                <input type="password" class="form-control" id="password" value="<?php echo $user_details["password"]; ?>" disabled>
                                <small class="text-muted">Contact administrator to change password</small>
                            </div>


                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold small">Email</label>
                                <input type="email" class="form-control" id="email" value="<?php echo $user_details["email"]; ?> " disabled>
                                <small class="text-muted">Email cannot be changed</small>
                            </div>


                            <div class="mb-3">
                                <label for="registeredDate" class="form-label fw-semibold small">Registered Date</label>
                                <input type="text" class="form-control" readonly value="<?php echo $user_details["join_date"]; ?>" />
                            </div>


                            <div class="mb-3">
                                <label class="form-label fw-semibold small d-block">Gender</label>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gender" id="genderMale" value="male" checked>
                                    <label class="form-check-label" for="genderMale"><?php echo $user_details["gender_name"]; ?></label>
                                </div>

                            </div>

                            <!-- Address Section -->
                            <h5 class="mb-3 mb-md-4 mt-4">
                                <i class="fas fa-map-marker-alt text-primary me-2"></i>Address Details
                            </h5>

                            <!-- Address Line 01 -->
                            <div class="mb-3">
                                <label for="addressLine01" class="form-label fw-semibold small">Address Line 01</label>
                                <?php
                                if (empty($address_details["line_1"])) {
                                ?>
                                    <input type="text" class="form-control" id="addressLine01">
                                <?php

                                } else {
                                ?>
                                    <input type="text" class="form-control" id="addressLine01" value="<?php echo $address_details["line_1"]; ?>">
                                <?php
                                }
                                ?>
                            </div>

                            <!-- Address Line 02 -->
                            <div class="mb-3">
                                <label for="addressLine02" class="form-label fw-semibold small">Address Line 02</label>
                                <?php
                                if (empty($address_details["line_2"])) {
                                ?>
                                    <input type="text" class="form-control" id="addressLine02">
                                <?php
                                } else {
                                ?>
                                    <input type="text" class="form-control" id="addressLine02" value="<?php echo $address_details["line_2"]; ?>" />
                                <?php
                                }
                                ?>
                            </div>


                            <?php

                            $province_rs = Database::search("SELECT * FROM `province` ");
                            $district_rs = Database::search("SELECT * FROM `district`");
                            $city_rs = Database::search("SELECT * FROM `city`");

                            ?>

                            <div class="row g-2 g-md-3 mb-3">
                                <div class="col-12 col-md-6">
                                    <label for="province" class="form-label fw-semibold small">Province</label>
                                    <select class="form-select" id="province">
                                        <option value="">Select Province</option>
                                        <?php
                                        for ($x = 0; $x < $province_rs->num_rows; $x++) {
                                            $province_data = $province_rs->fetch_assoc();

                                        ?>
                                            <option value="<?php echo $provice_data["province_id"]; ?>" <?php
                                                                                                        if (!empty($address_details["province_id"])) {
                                                                                                            if ($province_data["province_id"] == $address_details["province_id"]) {
                                                                                                        ?>selected<?php
                                                                                                                }
                                                                                                            }
                                                                                                                    ?>>
                                                <?php echo $province_data["province_name"]; ?>
                                            </option>
                                        <?php
                                        }
                                        ?>


                                    </select>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label for="district" class="form-label fw-semibold small">District</label>
                                    <select class="form-select" id="district" required>
                                        <option value="">Select District</option>


                                        <?php
                                        for ($x = 0; $x < $district_rs->num_rows; $x++) {
                                            $district_data = $district_rs->fetch_assoc();
                                        ?>
                                            <option value="<?php echo $district_data["district_id"]; ?>" <?php
                                                                                                            if (!empty($address_details["district_id"])) {
                                                                                                                if ($district_data["district_id"] == $address_details["district_id"]) {
                                                                                                            ?>selected<?php

                                                                                                                    }   
                                                                                                                }



                                                                                                                        ?>>
                                                <?php echo $district_data["district_name"]; ?>
                                            </option>
                                        <?php
                                        }


                                        ?>

                                    </select>
                                </div>
                            </div>


                            <div class="row g-2 g-md-3 mb-3">
                                <div class="col-12 col-md-6">
                                    <label for="city" class="form-label fw-semibold small">City</label>
                                    <select class="form-select" id="city" required>
                                        <option value="0">Select City</option>
                                        <?php
                                        for ($x = 0; $x < $city_rs->num_rows; $x++) {
                                            $city_data = $city_rs->fetch_assoc();
                                        ?>
                                            <option value="<?php echo $city_data["city_id"]; ?>" <?php
                                                                                                    if (!empty($address_details["city_id"])) {
                                                                                                        if ($city_data["city_id"] == $address_details["city_id"]) {
                                                                                                    ?>selected<?php


                                                                                                            }
                                                                                                        }
                                                                                                                ?>>

                                                <?php echo $city_data["city_name"]; ?>
                                            </option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label for="postalCode" class="form-label fw-semibold small">Postal Code</label>

                                    <?php


                                    if (empty($address_details["postal_code"])) {
                                    ?>
                                        <input type="text" class="form-control" id="postalCode" />

                                    <?php

                                    } else {
                                    ?>
                                        <input type="text" class="form-control" id="postalCode" value="<?php echo $address_details["postal_code"]; ?>" />
                                    <?php
                                    }
                                    ?>

                                </div>
                            </div>


                            <div class="d-flex flex-column flex-sm-row gap-2 justify-content-end mt-4">
                                <button type="button" class="btn btn-secondary px-4" onclick="clearProf();">
                                    <i class="fas fa-times me-2"></i>Cancel
                                </button>
                                <button type="button" class="btn btn-primary px-4" onclick="updateProfile();">
                                    <i class="fas fa-save me-2"></i>Save Changes
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const fileInput = document.getElementById('imageUpload');
            const profileImage = document.getElementById('profileImage');


            fileInput.addEventListener('change', function(event) {
               
                if (event.target.files && event.target.files[0]) {
                    const file = event.target.files[0];

                    const reader = new FileReader();

                    
                    reader.onload = function(e) {
                        
                        profileImage.src = e.target.result;
                    };

                  
                    reader.readAsDataURL(file);


                }
            });
        });
    </script>














</body>

































<?php

include "footer.php"

?>

<script src="bootstrap.bundle.js"></script>
<!-- <script src="bootstrap.js"></script> -->
<script src="script.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
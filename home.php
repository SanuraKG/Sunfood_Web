<?php

include "connection.php";


?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flavour is No.1 | SUN FOODS</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="bootstrap.css">
    <link rel="stylesheet" href="style.css">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">


</head>

<body>
    <?php include 'header.php';


    ?>

    <div id="discountBanner" class="alert alert-dark fade show pt-2 py-2 text-center" role="alert">
        <div class="container d-flex justify-content-center align-items-center flex-wrap">
            <span class="text-dark me-3">Super discount for your first purchase</span>

            <button id="copyCouponBtn" class="btn btn-sm btn-warning fw-bold me-3 text-uppercase" type="button">
                5%SUNOFF
            </button>

            <span class="text-dark">Use discount code in the checkout!</span>

            <button type="button" class="btn-close btn-close-white position-absolute top-50 end-0 translate-middle-y me-3"
                data-bs-dismiss="alert"
                aria-label="Close">
            </button>
        </div>
    </div>


    <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="Carousal/Image_fx (65).jpg" class="d-block w-100" alt="...">
                <div class="carousel-caption text-start" style="top:0; bottom:0; left:5%; right:50%; display:flex; flex-direction:column; justify-content:center;">
                    <h1 class="fw-bold display-4" style="text-shadow: 2px 2px 6px rgba(0,0,0,0.6);">
                        Crispy Perfection in Every Bite.
                    </h1>
                    <p class="lead mt-2" style="text-shadow: 1px 1px 4px rgba(0,0,0,0.6);">
                        Premium frozen delights that bring the taste of a professional kitchen to your home.
                    </p>
                    <div class="mt-3">
                        <a href="shop.php" class="btn btn-primary btn-lg px-4">
                            Shop Now <i class="fas fa-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="carousel-item">
                <img src="Carousal/Image_fx (59).jpg" class="d-block w-100" alt="...">
            </div>
            <div class="carousel-item">
                <img src="Carousal/Image_fx (63).jpg" class="d-block w-100" alt="...">
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>


    <div class="col-12 fw-1">
        <hr>

    </div>

    <div class="col-12 d-grid justify-content-center">
        <label for="#" class="fs-1 justify-content-center fw-bold OurSpec"> Our Speciality </label>
    </div>

    <section class="py-5">
        <div class="container">
            <div class="row">




                <div class="col-lg-3 mb-4 ">

                    <div class="card h-100 border border-3 border rounded-5 service-card">
                        <div class="card-body text-center">
                            <i class="fa-solid fa-truck-fast fs-1 text-primary mb-3 ccicon"></i>
                            <h3 class="card-title">Fast Delivery For You</h3>
                            <p class="card-text"><span class="fw-bold">Get your order quickly.</span> We ensure speedy and reliable delivery right to your door.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 mb-4">
                    <div class="card h-100 border-3 border service-card">
                        <div class="card-body text-center">
                            <i class="fa-solid fa-snowflake fs-1 text-primary mb-3 ccicon"></i>
                            <h3 class="card-title">Frozen Freshness</h3>
                            <p class="card-text"><span class="fw-bold">Taste the difference.</span> Our flash-freezing process locks in flavor and nutrients at their peak.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 mb-4">
                    <div class="card h-100 border-3 border service-card">
                        <div class="card-body text-center">
                            <i class="fa-solid fa-people-group fs-1 text-primary mb-3 ccicon"></i>
                            <h3 class="card-title">Family-Trusted Quality</h3>
                            <p class="card-text"><span class="fw-bold">Safe and dependable.</span> Sourced and prepared with the highest standards that your family deserves.</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 mb-4">
                    <div class="card h-100 border-3 border service-card">
                        <div class="card-body text-center">
                            <i class="fa-solid fa-tags fs-1 text-primary mb-3 ccicon"></i>
                            <h3 class="card-title">Affordable & Delicious</h3>
                            <p class="card-text"><span class="fw-bold">Great food, great value.</span> Enjoy premium taste without the premium price tag.</p>
                        </div>
                    </div>
                </div>






                <style>
                    .service-card {
                        transition: transform 0.3s ease, box-shadow 0.3s ease;
                        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
                    }

                    .service-card:hover {
                        transform: translateY(-8px);
                        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
                    }

                    .service-card:hover .ccicon {
                        transform: scale(1.1);
                        transition: transform 0.3s ease;
                    }
                </style>

            </div>
        </div>
    </section>
    <div class="col-12 fw-1">
        <hr />
    </div>
    <!-- style="background-color: #1E90FF;  -->
    <!-- Products category  -->
    <div class="container-fluid py-5">
        <div class="container">
            <!-- Section Title -->
            <div class="row mb-5">
                <div class="col-12 text-center">
                    <h1 class="display-4 fw-bold text-dark">Our Products</h1>
                    <p class="lead text-dark">Discover our amazing collection</p>
                </div>
            </div>









            <!-- Products Category  -->

            <?php
            $category_res = Database::search("SELECT * FROM `category` LIMIT 1");
            $category_num = $category_res->num_rows;

            for ($c = 0; $c < $category_num; $c++) {
                $category_dataa = $category_res->fetch_assoc();
            ?>
                <section class="mb-5">
                    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                        <h2 class="fw-bold mb-0">
                            <?php echo htmlspecialchars($category_dataa["category_name"]); ?>
                        </h2>
                        <a href="shop.php" class="btn btn-primary">
                            See All Products <i class="fas fa-arrow-right ms-2"></i>
                        </a>
                    </div>

                    <!-- Product Cards -->
                    <div class="container-fluid">
                        <div class="row g-4">
                            <?php
                            // FIXED: Use correct column names from database
                            $product_result = Database::search("SELECT * FROM `products` 
                                WHERE `category_cat_id`='" . $category_dataa["cat_id"] . "' 
                                AND `status_status_id`='1' 
                                ORDER BY `datetime_add` DESC 
                                LIMIT 4 OFFSET 0");

                            $product_li = $product_result->num_rows;

                            for ($pp = 0; $pp < $product_li; $pp++) {
                                $product_info = $product_result->fetch_assoc();


                                $img_result = Database::search("SELECT * FROM `product_img` 
                                    WHERE `products_id`='" . $product_info["id"] . "'");

                                $img_details = $img_result->fetch_assoc();

                                $image_path = isset($img_details["image_path"]) ? $img_details["image_path"] : "Carousal/default-product.jpg";
                            ?>
                                <div class="col-md-3 col-sm-6 mb-3">
                                    <div class="card h-100 shadow-sm position-relative ProCard">
                                        <span class="badge bg-danger position-absolute top-0 end-0 m-2">New</span>

                                        <img src="<?php echo htmlspecialchars($image_path); ?>"
                                            class="card-img-top p-3"
                                            style="height: 250px; object-fit: contain;"
                                            alt="<?php echo htmlspecialchars($product_info["title"]); ?>">

                                        <div class="card-body text-center p-3">
                                            <h6 class="card-title mb-2"><?php echo htmlspecialchars($product_info["title"]); ?></h6>
                                            <h5 class="text-primary mb-2">Rs. <?php echo number_format($product_info["retail_price"], 2); ?></h5>
                                            <?php

                                            $average_rating = 0;
                                            $total_reviews = 0;
                                            $five_star_count = 0;
                                            $four_star_count = 0;
                                            $three_star_count = 0;
                                            $two_star_count = 0;
                                            $one_star_count = 0;
                                            $total_rating_sum = 0;


                                            $rating_query = "SELECT `user_rating` FROM `review_table` WHERE `products_id` = '" . $product_info["id"] .  "'";
                                            $rating_result = Database::search($rating_query);
                                            $total_reviews = $rating_result->num_rows;

                                            if ($total_reviews > 0) {
                                                // Count each star rating
                                                while ($rating_row = $rating_result->fetch_assoc()) {
                                                    $rating = $rating_row['user_rating'];
                                                    $total_rating_sum += $rating;

                                                    switch ($rating) {
                                                        case 5:
                                                            $five_star_count++;
                                                            break;
                                                        case 4:
                                                            $four_star_count++;
                                                            break;
                                                        case 3:
                                                            $three_star_count++;
                                                            break;
                                                        case 2:
                                                            $two_star_count++;
                                                            break;
                                                        case 1:
                                                            $one_star_count++;
                                                            break;
                                                    }
                                                }

                                                // Calculate average rating
                                                $average_rating = $total_rating_sum / $total_reviews;
                                            }
                                            ?>

                                            <div class="mb-2">
                                                <?php
                                                // Display filled/empty stars based on average rating
                                                for ($i = 1; $i <= 5; $i++) {
                                                    $star_class = ($i <= round($average_rating)) ? 'text-warning' : 'star-light';
                                                    echo '<i class="fas fa-star ' . $star_class . '"></i>';
                                                }
                                                ?>
                                            </div>

                                            <?php if ($product_info["qty"] > 0) { ?>
                                                <div class="mb-3">
                                                    <span class="badge bg-success me-1">In Stock</span>
                                                    <span class="badge bg-danger me-1">Hot</span>
                                                    <span class="badge bg-warning text-dark">New</span>
                                                </div>
                                            <?php } else { ?>
                                                <div class="mb-3">
                                                    <span class="badge bg-secondary me-1">Out of Stock</span>
                                                </div>
                                            <?php } ?>

                                            <div class="d-grid gap-2">
                                                <button class="btn btn-primary btn-sm" onclick="CartAdding(<?php echo $product_info['id']; ?>);">
                                                    <i class="fas fa-shopping-cart me-1"></i> Add to Cart
                                                </button>
                                                <button class="btn btn-outline-primary btn-sm" onclick="Wishlist(<?php echo $product_info['id']; ?>);">

                                                    <i class="far fa-heart me-1"></i> Wishlist
                                                </button>
                                                <button class="btn btn-success btn-sm">
                                                    <a href="singleProducViewer.php?id=<?php echo $product_info["id"]; ?>"
                                                        class="text-decoration-none text-white">
                                                        <i class="bi bi-bag-plus"></i> Buy Now
                                                    </a>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </section>
            <?php } ?>
        </div>
    </div>

    <!-- Products Category  -->


    <section class="py-5">
        <div class="container">
            <div class="row gx-4 align-items-center">
                <div class="col-md-6 order-2 order-lg-1">
                    <div class="me-md-2 me-lg-5 text-center mt-5 mt-md-0">
                        <span class="text-muted">Our Story</span>
                        <h2 class="display-5 fw-bold">About Us</h2>
                        <p class="lead text-start">Sunfoods delivers delicious, premium frozen products—made with the freshest ingredients and no artificial preservatives. We guarantee uncompromised quality and worth for your price, serving both
                            Retail and Wholesale customers with tailored service. Discover our commitment to quality.</p>
                    </div>
                    <div class="d-flex justify-align-content-lg-start">
                        <button type="button" class="btn btn-outline-primary btn-lg"><a href="AbtUs.php" class="text-decoration-none">Learn More </a><i class="bi bi-arrow-right-circle-fill"></i></button>
                    </div>
                </div>
                <div class="col-md-6 order-1 order-lg-2">
                    <div class="ms-md-2 ms-lg-5"><img class="img-fluid rounded-3" src="Carousal/BirdsEye.png"></div>
                </div>
            </div>
        </div>
    </section>


    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center text-center mb-2 mb-lg-4">
                <div class="col-lg-8 col-xxl-7">
                    <span class="text-muted">Let's Talk</span>
                    <h2 class="display-5 fw-bold mb-3">Request a Callback</h2>
                    <p class="lead">Need to talk to us directly? Just leave your name and phone number below, and <span class="fw-bold">one of our friendly team members</span> will call you back as soon as possible to answer your questions,
                        discuss your needs, or help you with your order. It's the fastest way to get personalized assistance!</p>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <form>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-4">
                                    <input class="form-control bg-light" placeholder="Your name" type="text" id="callName">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-4">
                                    <input class="form-control bg-light" placeholder="Your phone number" type="text" id="callNo">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="d-grid">
                                    <button class="btn btn-primary" type="button" onclick="callBack();">Submit</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>



    <!-- FAQ Sections  -->
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center text-center mb-3">
                <div class="col-lg-8 col-xl-7">
                    <span class="text-muted">F.A.Q</span>
                    <h2 class="display-5 fw-bold">Frequently Asked Questions</h2>
                    <p class="lead">Have a question about our products, ingredients, shipping, or returns? We've compiled a list of the most
                        common questions we receive to help you find the answers
                        you need quickly and easily. If you can't find what you're looking for, feel free to Request a Callback above!</p>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="accordion" id="accordionExample">
                        <div class="accordion-item border-0 mb-3">
                            <h2 class="accordion-header" id="headingOne"><button aria-controls="collapseOne" aria-expanded="false" class="accordion-button collapsed" data-bs-target="#collapseOne" data-bs-toggle="collapse" type="button">
                                    <div class="text-muted me-3">
                                        <i class="bi bi-question-circle-fill fs-4"></i>
                                    </div>Are Sunfoods products really free of artificial preservatives?
                                </button></h2>
                            <div aria-labelledby="headingOne" class="accordion-collapse collapse" data-bs-parent="#accordionExample" id="collapseOne">
                                <div class="accordion-body">
                                    Yes, all our products are crafted using natural ingredients and flash-frozen to lock in freshness and flavor without the need for artificial preservatives
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item border-0 mb-3">
                            <h2 class="accordion-header" id="headingTwo"><button aria-controls="collapseTwo" aria-expanded="false" class="accordion-button collapsed" data-bs-target="#collapseTwo" data-bs-toggle="collapse" type="button">
                                    <div class="text-muted me-3">
                                        <i class="bi bi-question-circle-fill fs-4"></i>
                                    </div>How should I store Sunfoods frozen products?
                                </button></h2>
                            <div aria-labelledby="headingTwo" class="accordion-collapse collapse" data-bs-parent="#accordionExample" id="collapseTwo">
                                <div class="accordion-body">
                                    Please store all products in a freezer at -18°C (0°F) or colder. Do not refreeze once thawed.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item border-0 mb-3">
                            <h2 class="accordion-header" id="headingThree"><button aria-controls="collapseThree" aria-expanded="false" class="accordion-button collapsed" data-bs-target="#collapseThree" data-bs-toggle="collapse" type="button">
                                    <div class="text-muted me-3">
                                        <i class="bi bi-question-circle-fill fs-4"></i>
                                    </div>What are your delivery zones?
                                </button></h2>
                            <div aria-labelledby="headingThree" class="accordion-collapse collapse" data-bs-parent="#accordionExample" id="collapseThree">
                                <div class="accordion-body">
                                    We currently deliver to around the colombo district only . You can check if we deliver to your location by entering your postcode/area during checkout.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item border-0 mb-3">
                            <h2 class="accordion-header" id="headingFour"><button aria-controls="collapseFour" aria-expanded="false" class="accordion-button collapsed" data-bs-target="#collapseFour" data-bs-toggle="collapse" type="button">
                                    <div class="text-muted me-3">
                                        <i class="bi bi-question-circle-fill fs-4"></i>

                                    </div>What is your return policy for frozen goods?
                                </button></h2>
                            <div aria-labelledby="headingFour" class="accordion-collapse collapse" data-bs-parent="#accordionExample" id="collapseFour">
                                <div class="accordion-body">
                                    Due to the perishable nature of our products, we generally do not accept returns. However, if there's an issue with your order, please contact us within 8.00 AM TO 5.00 PM hours of delivery.
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- FAQ Sections  -->




    <!-- Testing  -->

    <!-- Testing  -->



    <!-- Footer -->



    <style>
        .ProCard {
            box-shadow: 2px 4px 23px 4px rgba(0, 0, 0, 0.41);
            -webkit-box-shadow: 2px 4px 23px 4px rgba(0, 0, 0, 0.41);
            -moz-box-shadow: 2px 4px 23px 4px rgba(0, 0, 0, 0.41);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .ProCard:hover {
            box-shadow: 15px 22px 29px 5px rgba(0, 0, 0, 0.41);
            -webkit-box-shadow: 15px 22px 29px 5px rgba(0, 0, 0, 0.41);
            -moz-box-shadow: 15px 22px 29px 5px rgba(0, 0, 0, 0.41);
            transform: translateY(-8px);

        }
    </style>



    <?php

    include "footer.php"

    ?>

    <script src="bootstrap.bundle.js"></script>
    <!-- <script src="bootstrap.js"></script> -->
    <script src="script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


    <!-- <script>
        window.addEventListener('load', function() {
            
            setTimeout(function() {
                if (!sessionStorage.getItem('popupShown')) {
                    Swal.fire({
                        title: '🎉 Special Offer!',
                        html: `
                        <h4>Sun Foods Premium Quality</h4>
                        <p>Restaurant-quality frozen foods at your doorstep</p>
                        <ul style="text-align: left; display: inline-block;">
                            <li>Chinese Rolls</li>
                            <li>Fish Patties</li>
                            <li>Chicken Drumsticks</li>
                        </ul>
                        <div style="background-color: #fff3cd; padding: 12px; border-radius: 8px; margin-top: 15px;">
                            <strong>🎁 15% OFF on orders above Rs. 2000</strong>
                        </div>
                    `,
                        icon: 'success',
                        confirmButtonText: 'Start Shopping',
                        confirmButtonColor: '#007bff',
                        showCancelButton: true,
                        cancelButtonText: 'Not Now',
                        // timer: 10000, // Auto close after 10 seconds
                        timerProgressBar: true
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = 'shop.php';
                        }
                    });

                    sessionStorage.setItem('popupShown', 'true');
                }
            }, 2000); // 2000ms = 2 seconds
        });
    </script> -->


    <!-- <script>
        window.addEventListener('load', function() {
            Swal.fire({
                title: '🎉 Special Offer!',
                html: `
                <h4>Sun Foods Premium Quality</h4>
                <p>Restaurant-quality frozen foods at your doorstep</p>
                <div style="background-color: #fff3cd; padding: 12px; border-radius: 8px; margin-top: 15px;">
                    <strong>🎁 15% OFF on orders above Rs. 2000</strong><br>
                    <span style="font-size: 20px; color: #e74c3c;">Code: SAVE15</span>
                </div>
            `,
                icon: 'success',
                confirmButtonText: 'Shop Now',
                confirmButtonColor: '#007bff',
                showCancelButton: true,
                cancelButtonText: 'Close',
                timer: 8000, // Auto close after 8 seconds
                timerProgressBar: true
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'shop.php';
                }
            });
        });
    </script> -->
</body>

</html>
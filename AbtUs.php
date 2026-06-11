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

    <style>
        .img-fluid.about-banner {
            width: 100%;
            height: auto;
            display: block;
        }
    </style>

</head>

<body>
    <?php
    include "header.php";
    ?>

    <div class="conatiner-fluid">
        <div class="row">
            <div class="col-12 ">
                <img src="Carousal/About Us.png" class="img-fluid about-banner" alt="Banner">
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row">
            <div class="col-12 d-flex justify-content-center align-items-center" style="height: 100px;">
                <span class="fw-bold fs-1 text-center">Our Story</span>
            </div>
            <section class="py-3">
                <div class="container">
                    <div class="row align-items-center gx-4">
                        <div class="col-md-5">
                            <div class="ms-md-2 ms-lg-5"><img class="img-fluid rounded-3" src="Resources/Abtus.png"></div>
                        </div>
                        <div class="col-md-6 offset-md-1">
                            <div class="ms-md-2 ms-lg-5">

                                <p class="lead mt-4">Our journey at Sunfoods began in 2020 with a simple vision: to
                                    bring authentic, high-quality frozen products to every Sri Lankan home. Before
                                    establishing our state-of-the-art factory, our passionate team started small,
                                    renting a house to craft our first delicious short eats. Through dedication and
                                    continuous improvement, we steadily expanded our product range, tirelessly
                                    innovating to perfect our unique flavors.

                                    This hands-on approach, combined with unwavering commitment to our quality promise,
                                    allowed us to grow organically. Today, we are proud to have moved into our own
                                    advanced facility, fostering a thriving workplace for over 10 dedicated employees,
                                    many of whom are offered residence options. We are incredibly grateful for the trust
                                    placed in us by over 150 valued customers—from individual families to our expanding
                                    network of wholesale partners—who continue to work with us, making Sunfoods a
                                    cherished part of their daily meals and businesses.</p>

                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row">
            <div class="col-12 d-flex justify-content-center align-items-center" style="height: 100px;">
                <span class="fw-bold fs-1 text-center">Our Vision</span>
            </div>
            <section class="py-5">
                <div class="container">
                    <div class="row gx-4 align-items-center justify-content-between">
                        <div class="col-md-5 order-2 order-md-1">
                            <div class="mt-5 mt-md-0 text-md-end">

                                <p class="lead ">Our vision at Sunfoods is clear and ambitious: to become a globally
                                    recognized and cherished brand synonymous with exceptional frozen products. We
                                    aspire to take the authentic flavors and unparalleled quality of Sri Lankan-made
                                    products to the international stage, proudly sharing our culinary heritage with the
                                    world.

                                    As we expand our horizons, our core promise remains steadfast: to continuously
                                    deliver the absolute best quality products to our customers, wherever they may be.
                                    We envision Sunfoods not just as a provider of convenient meals, but as a symbol of
                                    trust, taste, and the rich traditions of Sri Lanka, enjoyed by families and
                                    businesses across continents.
                                </p>


                            </div>
                        </div>
                        <div class="col-md-5 order-1 order-md-2"><img class="img-fluid rounded-3" src="Resources/Vision.png">
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
    <div class="bg-primary ">
        <section class="stats-section py-4 py-md-5 ">
            <div class="container">
                <div class="row d-flex align-items-center  text-white">

                    <div class="col-12 col-md-3 text-center text-md-start intro-text">
                        <p class="mb-3 fs-3">We speak with our powerful statistics</p>
                    </div>

                    <div class="col-12 col-md-3 text-center text-md-start">
                        <div class="h1 fw-bold mb-1">1M+</div>
                        <small class="fs-3"><i class="bi bi-people"></i> Active Users</small>
                    </div>

                    <div class="col-12 col-md-3 text-center text-md-start">
                        <div class="h1 fw-bold mb-1">30K+</div>
                        <span class="fs-3"><i class="bi bi-bag"></i> 5-Stars Reviews</span>
                    </div>

                    <div class="col-12 col-md-3 text-center text-md-start">
                        <div class="h1 fw-bold mb-1">$252M</div>
                        <small class="fs-3"><i class="bi bi-star-fill"></i> Transactions</small>
                    </div>

                </div>
            </div>
        </section>
    </div>





    <?php
    include "footer.php"
    ?>
    <script src="bootstrap.js"></script>
    <script src="bootstrap.bundle.js"></script>

    <script src="script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</body>

</html>
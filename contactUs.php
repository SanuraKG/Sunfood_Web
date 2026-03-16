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

    <?php include "header.php"; ?>


    <div class="container-fluid p-0">

        <img src="Carousal/WhatsApp Image 2025-11-06 at 13.45.28_709c3a5f.jpg"
            class="img-fluid w-100 d-none d-md-block"
            alt="Desktop Banner">


        <img src="Carousal/WhatsApp Image 2025-11-06 at 13.45.28_709c3a5f.jpg"
            class="img-fluid w-100 d-block d-md-none"
            alt="Mobile Banner">
    </div>


    <div class="container-fluid">
        <div class="row">
            <div class="col-12  py-5" style="background-color: #1e90ff;">
                <!-- Header -->
                <div class="d-flex justify-content-center mb-4">
                    <h3 class="text-light text-center">We are here to help!</h3>
                </div>

                <!-- All boxes in ONE container and ONE row -->
                <div class="container">
                    <div class="row justify-content-center g-3 g-md-4">

                        <!-- Box 1 -->
                        <div class="col-12 col-md-6 col-lg-4">
                            <div class="p-4 border border-3 border-light rounded-3 bg-white shadow h-100">
                                <div class="d-flex justify-content-center mb-3">
                                    <i class="bi bi-telephone-fill text-primary" style="font-size: 3rem;"></i>
                                </div>
                                <h3 class="fw-bold fs-3 text-center text-primary mb-2">Talk To Us!</h3>
                                <p class="fw-bold text-center text-dark mb-3">We are available from 8 a.m. to 8 p.m.</p>
                                <p class="text-center text-dark mb-3">Click to copy the number</p>
                                <h2 class="fw-bold fs-3 text-center text-dark mb-0"
                                    id="phoneNumber1"
                                    style="cursor: pointer;"
                                    onclick="copyPhoneNumber('0771138532', 'phoneNumber1')"
                                    title="Click to copy">
                                    077 113 85 32
                                </h2>

                            </div>
                        </div>

                        <!-- Box 2 -->
                        <div class="col-12 col-md-6 col-lg-4">
                            <div class="p-4 border border-3 border-light rounded-3 bg-white shadow h-100">
                                <div class="d-flex justify-content-center mb-3">
                                    <i class="bi bi-envelope-fill text-primary" style="font-size: 3rem;"></i>
                                </div>
                                <h3 class="fw-bold fs-3 text-center text-primary mb-2">Email Us!</h3>
                                <p class="fw-bold text-center text-dark mb-3">We reply within 24 hours</p>
                                <p class="text-center text-dark mb-3">Click to copy the email</p>
                                <h2 class="fw-bold fs-5 text-center text-dark mb-0"
                                    id="emaill"
                                    style="cursor: pointer;"
                                    onclick="copyPhoneNumber('sdsunfoods@gmail.com', 'emaill')"
                                    title="Click to copy">
                                    sdsunfoods@gmail.com
                                </h2>

                            </div>
                        </div>

                        <!-- Box 3 -->
                        <div class="col-12 col-md-6 col-lg-4">
                            <div class="p-4 border border-3 border-light rounded-3 bg-white shadow h-100">
                                <div class="d-flex justify-content-center mb-3">
                                    <i class="bi bi-chat-dots-fill text-primary" style="font-size: 3rem;"></i>
                                </div>
                                <h3 class="fw-bold fs-3 text-center text-primary mb-2">Live Chat!</h3>
                                <p class="fw-bold text-center text-dark mb-3">Chat with our support team</p>
                                <p class="text-center text-dark mb-3">Available during business hours</p>
                                <div class="text-center">
                                    <button class="btn btn-primary btn-lg px-4" onclick="startChat()">
                                        <i class="bi bi-chat-fill me-2"></i>Start Chat
                                    </button>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="py-5 container-fluid">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h2 class="text-center mb-4">Contact Us</h2>
                        <form action="submit_contact.php" method="POST">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="name">Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="sname" placeholder="Your name" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="email">Email <span class="text-danger">*</span></label>
                                        <input type="email" class="form-control" id="email" placeholder="your.email@example.com" required>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group mb-3">
                                <label for="subject">Subject <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="subject" placeholder="What is this regarding?" required>
                            </div>

                            <div class="form-group mb-3">
                                <label for="message">Message <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="message" rows="5" placeholder="Your message here..." required></textarea>
                            </div>



                            <div class="text-center">
                                <button type="button" class="btn btn-primary btn-lg px-5" onclick="contactus();">Send Message</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>





    </div>






    <div class="container-fluid">
        <div class="row">
            <div class="col-12  py-3" style="background-color: #1e90ff;">

                <div class="d-flex justify-content-center mb-4">
                    <h3 class="text-light text-center">Stay Connect with Us !</h3>
                </div>


                <div class="container">
                    <div class="row justify-content-center g-3 g-md-4">


                        <div class="col-12 col-md-6 col-lg-2">
                            <div class="p-4 border border-3 border-light rounded-3 bg-white shadow ">
                                <div class="d-flex justify-content-center mb-3">
                                    <i class="bi bi-tiktok" style="font-size: 3rem;"></i>
                                </div>
                                <div class="text-center">
                                    <p class="fw-bold fs-3 text-center text-dark mb-3">Tiktok</p>
                                    <button class="btn btn-primary  "><a href="https://web.facebook.com/profile.php?id=100071129345360" class="text-decoration-none text-white" target="_blank">Check Out <i class="bi-arrow-up-right fw-bold me-2"></i></a>

                                    </button>
                                </div>

                            </div>
                        </div>

                        <div class="col-12 col-md-6 col-lg-2">
                            <div class="p-4 border border-3 border-light rounded-3 bg-white shadow ">
                                <div class="d-flex justify-content-center mb-3">
                                    <i class="bi bi-facebook" style="font-size: 3rem;"></i>
                                </div>
                                <div class="text-center">
                                    <p class="fw-bold fs-3 text-center text-dark mb-3">facebook</p>
                                    <button class="btn btn-primary  "><a href="https://web.facebook.com/profile.php?id=100071129345360" class="text-decoration-none text-white" target="_blank">Check Out <i class="bi-arrow-up-right fw-bold me-2"></i></a>

                                    </button>
                                </div>

                            </div>
                        </div>

                        <div class="col-12 col-md-6 col-lg-2">
                            <div class="p-4 border border-3 border-light rounded-3 bg-white shadow ">
                                <div class="d-flex justify-content-center mb-3">
                                    <i class="bi bi-instagram" style="font-size: 3rem;"></i>
                                </div>
                                <div class="text-center">
                                    <p class="fw-bold fs-3 text-center text-dark mb-3">Insatgram</p>
                                    <button class="btn btn-primary  "><a href="https://web.facebook.com/profile.php?id=100071129345360" class="text-decoration-none text-white" target="_blank">Check Out <i class="bi-arrow-up-right fw-bold me-2"></i></a>

                                    </button>
                                </div>

                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-lg-2">
                            <div class="p-4 border border-3 border-light rounded-3 bg-white shadow ">
                                <div class="d-flex justify-content-center mb-3">
                                    <i class="bi bi-whatsapp" style="font-size: 3rem;"></i>
                                </div>
                                <div class="text-center">
                                    <p class="fw-bold fs-3 text-center text-dark mb-3">WhatsApp</p>
                                    <button class="btn btn-primary  "><a href="https://web.facebook.com/profile.php?id=100071129345360" class="text-decoration-none text-white" target="_blank">Check Out <i class="bi-arrow-up-right fw-bold me-2"></i></a>

                                    </button>
                                </div>

                            </div>
                        </div>




                        <div class="d-flex justify-content-center mt-4 mb-4">
                            <h3 class="text-light text-center">Make Sure to Follow ! </h3>
                        </div>

                    </div>
                </div>



            </div>
        </div>

        <div class="py-5 container-fluid bg-light">

            <div class="row g-4 align-items-stretch">

                <div class="col-lg-6">
                    <div class="h-100 d-flex flex-column justify-content-center">
                        <h2 class="fw-bold mb-4">Find Us Here</h2>
                        <div class="d-flex justify-content-center">
                            <div class="map-container flex-grow-1 ">
                                <iframe
                                    src="https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d3959.794069131672!2d79.96193317499757!3d7.033473992968437!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zN8KwMDInMDAuNSJOIDc5wrA1Nyc1Mi4yIkU!5e0!3m2!1sen!2slk!4v1765883936049!5m2!1sen!2slk"
                                    allowfullscreen=""
                                    loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade">
                                </iframe>
                            </div>
                        </div>
                    </div>
                </div>
                <style>
                    .map-container {
                        position: relative;
                        overflow: hidden;
                        border-radius: 15px;
                        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
                    }

                    .map-container iframe {
                        width: 100%;
                        height: 600px;
                        border: 0;
                        border-radius: 15px;
                    }
                </style>

            </div>
        </div>





















        <?php

        include "footer.php"

        ?>

        <script src="bootstrap.bundle.js"></script>
        <!-- <script src="bootstrap.js"></script> -->
        <script src="script.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>

</html>
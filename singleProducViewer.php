<?php
include "connection.php";

if (isset($_GET["id"])) {
    $pId = $_GET["id"];

    $product_rs = Database::search("SELECT products.id,products.retail_price,products.qty,products.description,products.title,
products.sale_type_sale_id,products.category_cat_id,products.Payment_methods_pay_id,products.Product_flavour_spec
,products.status_status_id FROM `products` 
INNER JOIN `sale_type` ON sale_type.sale_id = products.sale_type_sale_id 
INNER JOIN `payment_methods` ON payment_methods.pay_id = products.Payment_methods_pay_id 
INNER JOIN `products_spec` ON products_spec.spec_id = products.Product_flavour_spec 
WHERE products.id = '" . $pId . "'");

    $product_num = $product_rs->num_rows;
    if ($product_num == 1) {
        $product_data = $product_rs->fetch_assoc();

        // Rating wala statistics balanna

        $average_rating = 0;
        $total_reviews = 0;
        $five_star_count = 0;
        $four_star_count = 0;
        $three_star_count = 0;
        $two_star_count = 0;
        $one_star_count = 0;
        $total_rating_sum = 0;

        // Fetch all reviews for THIS product
        $rating_query = "SELECT `user_rating` FROM `review_table` WHERE `products_id` = '" . $pId . "'";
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

        // Calculate percentages for progress bars
        $five_star_percentage = ($total_reviews > 0) ? ($five_star_count / $total_reviews) * 100 : 0;
        $four_star_percentage = ($total_reviews > 0) ? ($four_star_count / $total_reviews) * 100 : 0;
        $three_star_percentage = ($total_reviews > 0) ? ($three_star_count / $total_reviews) * 100 : 0;
        $two_star_percentage = ($total_reviews > 0) ? ($two_star_count / $total_reviews) * 100 : 0;
        $one_star_percentage = ($total_reviews > 0) ? ($one_star_count / $total_reviews) * 100 : 0;

?>

        <!DOCTYPE html>
        <html lang="en">

        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free/css/all.min.css">
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
            <title><?php echo $product_data["title"]; ?> | Sun Foods</title>

            <style>
                body {
                    background-color: #f8f9fa;
                    padding: 20px 0;
                }

                .product-image {
                    width: 100%;
                    border-radius: 8px;
                    margin-bottom: 15px;
                }

                .thumbnail {
                    width: 100%;
                    cursor: pointer;
                    border: 2px solid transparent;
                    border-radius: 5px;
                    transition: 0.3s;
                }

                .thumbnail:hover {
                    border-color: #0d6efd;
                }

                .star-rating {
                    color: #ffc107;
                }

                .price {
                    font-size: 2rem;
                    font-weight: bold;
                    color: #198754;
                }

                .original-price {
                    text-decoration: line-through;
                    color: #6c757d;
                    font-size: 1.2rem;
                }

                .star-light {
                    color: #e9ecef;
                }

                .text-warning {
                    color: #ffc107 !important;
                }

                .review-scroll-container {
                    max-height: 600px;
                    overflow-y: auto;
                    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
                    padding: 20px;
                    border-radius: 10px;
                    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
                }

                .review-scroll-container::-webkit-scrollbar {
                    width: 10px;
                }

                .review-scroll-container::-webkit-scrollbar-track {
                    background: rgba(255, 255, 255, 0.3);
                    border-radius: 10px;
                }

                .review-scroll-container::-webkit-scrollbar-thumb {
                    background: rgba(0, 123, 255, 0.5);
                    border-radius: 10px;
                }

                .review-scroll-container::-webkit-scrollbar-thumb:hover {
                    background: rgba(0, 123, 255, 0.8);
                }

                .no-reviews-container {
                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                    padding: 60px 20px;
                    border-radius: 10px;
                    text-align: center;
                    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
                }

                .no-reviews-text {
                    color: white;
                    font-size: 1.5rem;
                    font-weight: 500;
                    margin: 0;
                }
            </style>
        </head>

        <body>
            <?php include "header.php" ?>

            <div class="container mt-3">
                <div class="row bg-white p-4 rounded shadow-sm">
                    <?php
                    $image_rs = Database::search("SELECT * FROM `product_img` WHERE `products_id`='" . $pId . "'");
                    $image_num = $image_rs->num_rows;
                    $img_array = array();

                    if ($image_num != 0) {
                        for ($x = 0; $x < $image_num; $x++) {
                            $image_data = $image_rs->fetch_assoc();
                            $img_array[$x] = $image_data["image_path"];
                        }
                    }
                    ?>

                    <div class="col-md-6">
                        <img id="mainImage" src="<?php echo $img_array[0]; ?>" class="product-image" alt="Product">

                        <div class="row g-2">
                            <?php
                            for ($i = 0; $i < count($img_array); $i++) {
                            ?>
                                <div class="col-4">
                                    <img src="<?php echo $img_array[$i]; ?>" class="thumbnail" alt="Thumbnail <?php echo $i + 1; ?>" onclick="changeImage(this.src)">
                                </div>
                            <?php
                            }
                            ?>
                        </div>
                    </div>

                    <!-- Product Details -->
                    <div class="col-md-6">
                        <h1 class="mb-3"><?php echo $product_data["title"]; ?></h1>

                        <!-- Star Rating -->
                        <div class="mb-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="star-rating me-2">
                                    <?php
                                    // Display filled/empty stars based on average rating
                                    for ($i = 1; $i <= 5; $i++) {
                                        $star_class = ($i <= round($average_rating)) ? 'text-warning' : 'star-light';
                                        echo '<i class="fas fa-star ' . $star_class . '"></i>';
                                    }
                                    ?>
                                </div>
                                <span class="fw-bold fs-5"><?php echo number_format($average_rating, 1); ?></span>
                                <span class="text-muted ms-2">(<?php echo $total_reviews; ?> reviews)</span>
                            </div>

                            <!-- Rating Breakdown -->
                            <div class="rating-breakdown">
                                <div class="d-flex align-items-center mb-2">
                                    <span class="me-2" style="width: 60px;">5 <i class="bi bi-star-fill" style="font-size: 12px; color: #ffc107;"></i></span>
                                    <div class="progress flex-grow-1 me-2" style="height: 8px;">
                                        <div class="progress-bar bg-warning" role="progressbar" style="width: <?php echo $five_star_percentage; ?>%"></div>
                                    </div>
                                    <span class="text-muted" style="width: 40px;"><?php echo $five_star_count; ?></span>
                                </div>

                                <div class="d-flex align-items-center mb-2">
                                    <span class="me-2" style="width: 60px;">4 <i class="bi bi-star-fill" style="font-size: 12px; color: #ffc107;"></i></span>
                                    <div class="progress flex-grow-1 me-2" style="height: 8px;">
                                        <div class="progress-bar bg-warning" role="progressbar" style="width: <?php echo $four_star_percentage; ?>%"></div>
                                    </div>
                                    <span class="text-muted" style="width: 40px;"><?php echo $four_star_count; ?></span>
                                </div>

                                <div class="d-flex align-items-center mb-2">
                                    <span class="me-2" style="width: 60px;">3 <i class="bi bi-star-fill" style="font-size: 12px; color: #ffc107;"></i></span>
                                    <div class="progress flex-grow-1 me-2" style="height: 8px;">
                                        <div class="progress-bar bg-warning" role="progressbar" style="width: <?php echo $three_star_percentage; ?>%"></div>
                                    </div>
                                    <span class="text-muted" style="width: 40px;"><?php echo $three_star_count; ?></span>
                                </div>

                                <div class="d-flex align-items-center mb-2">
                                    <span class="me-2" style="width: 60px;">2 <i class="bi bi-star-fill" style="font-size: 12px; color: #ffc107;"></i></span>
                                    <div class="progress flex-grow-1 me-2" style="height: 8px;">
                                        <div class="progress-bar bg-warning" role="progressbar" style="width: <?php echo $two_star_percentage; ?>%"></div>
                                    </div>
                                    <span class="text-muted" style="width: 40px;"><?php echo $two_star_count; ?></span>
                                </div>

                                <div class="d-flex align-items-center mb-2">
                                    <span class="me-2" style="width: 60px;">1 <i class="bi bi-star-fill" style="font-size: 12px; color: #ffc107;"></i></span>
                                    <div class="progress flex-grow-1 me-2" style="height: 8px;">
                                        <div class="progress-bar bg-warning" role="progressbar" style="width: <?php echo $one_star_percentage; ?>%"></div>
                                    </div>
                                    <span class="text-muted" style="width: 40px;"><?php echo $one_star_count; ?></span>
                                </div>
                            </div>
                        </div>

                        <!-- Price -->
                        <?php
                        $price = $product_data["retail_price"];
                        $adding_price = ($price / 100) * 10;
                        $new_price = $price + $adding_price;
                        $difference = $new_price - $price;
                        ?>
                        <div class="mb-4">
                            <span class="price">RS. <?php echo number_format($price, 2);; ?></span>
                            <span class="original-price ms-2">Rs. <?php echo $new_price; ?>.00</span>
                            <span class="badge bg-danger ms-2">10% OFF</span>
                        </div>

                        <!-- Description -->
                        <p class="text-muted mb-4">
                            <?php echo $product_data["description"] ?>
                        </p>

                        <!-- Quantity Selector -->
                        <div class="mb-4">
                            <label class="form-label fw-bold mb-2">Quantity</label>
                            <div class="d-flex align-items-center gap-3">
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-outline-primary" onclick="qty_dec();">
                                        <i class="bi bi-dash-lg"></i>
                                    </button>
                                    <input type="number" class="form-control text-center" id="qty_input" value="1"
                                        onkeyup='check_value(<?php echo $product_data["qty"]; ?>);'
                                        style="width: 70px; border-left: none; border-right: none;" readonly>
                                    <button type="button" class="btn btn-outline-primary" onclick='qty_inc(<?php echo $product_data["qty"]; ?>);'>
                                        <i class="bi bi-plus-lg"></i>
                                    </button>
                                </div>
                                <span class="badge bg-success">
                                    <i class="bi bi-check-circle me-1"></i><?php echo $product_data['qty']; ?> in stock
                                </span>
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="d-grid gap-2 d-md-flex">
                            <button class="btn btn-primary btn-lg px-4" type="submit" id="pay_now" onclick="buynow(<?php echo $product_data['id'] ?>);">
                                <i class="bi bi-lightning-fill me-2"></i>Buy Now
                            </button>
                            <button class="btn btn-outline-primary btn-lg px-4" onclick="CartAdding(<?php echo $product_data['id']; ?>);">
                                <i class="bi bi-cart-plus me-2"></i>Add to Cart
                            </button>
                        </div>


                    </div>
                </div>

                <!-- Write Review Section -->
                <div class="row mt-4">
                    <div class="col-12 text-center">
                        <h3 class="mb-3">Write a Review Here</h3>
                        <?php if (isset($_SESSION['u'])): ?>
                            <button type="button" id="add_review" class="btn btn-primary btn-lg">
                                <i class="fas fa-pen me-2"></i>Add Review
                            </button>
                        <?php else: ?>
                            <a href="index.php" class="btn btn-secondary">
                                Login to Write a Review
                            </a>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Reviews Display Section -->
                <?php
                // Fetch reviews for THIS PRODUCT ONLY
                $review_query = "SELECT * FROM `review_table` WHERE `products_id` = '" . $pId . "' ORDER BY `id` DESC";
                $review_result = Database::search($review_query);
                $review_count = $review_result->num_rows;
                ?>

                <div class="row mt-3">
                    <div class="col-12">
                        <h3 class="mb-4">Customer Reviews</h3>

                        <?php if ($review_count > 0): ?>
                            <div class="review-scroll-container">
                                <?php
                                // Loop through reviews for THIS product
                                while ($review_row = $review_result->fetch_assoc()) {
                                    $email = $review_row['user_email'];

                                    // Fetch user name from user table
                                    $user_name_q = Database::search("SELECT `fname` FROM `user` WHERE `email`='" . $email . "'");
                                    if ($user_name_q->num_rows > 0) {
                                        $user_data = $user_name_q->fetch_assoc();
                                        $display_name = $user_data['fname'];
                                    } else {
                                        $display_name = "Anonymous";
                                    }

                                    // Fetch user profile image
                                    $image_q = Database::search("SELECT * FROM `profile_img` WHERE `user_email`='" . $email . "'");
                                    $image_num_rows = $image_q->num_rows;

                                    if ($image_num_rows > 0) {
                                        $revie_img = $image_q->fetch_assoc();
                                        $profile_image = $revie_img["path"];
                                    } else {
                                        $profile_image = null;
                                    }
                                ?>
                                    <div class="row mb-3">
                                        <div class="col-sm-1">
                                            <?php if ($profile_image): ?>
                                                <img src="<?php echo htmlspecialchars($profile_image); ?>"
                                                    class="rounded-circle"
                                                    style="width: 60px; height: 60px; object-fit: cover;"
                                                    alt="Profile">
                                            <?php else: ?>
                                                <div class="rounded-circle bg-danger text-white d-flex align-items-center justify-content-center"
                                                    style="width: 60px; height: 60px;">
                                                    <h3 class="m-0">
                                                        <?php echo strtoupper(substr($display_name, 0, 1)); ?>
                                                    </h3>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="col-sm-11">
                                            <div class="card">
                                                <div class="card-header">
                                                    <b><?php echo htmlspecialchars($display_name); ?></b>
                                                </div>
                                                <div class="card-body">
                                                    <?php
                                                    // Display star rating
                                                    for ($star = 1; $star <= 5; $star++) {
                                                        $star_class = ($review_row['user_rating'] >= $star) ? 'text-warning' : 'star-light';
                                                        echo '<i class="fas fa-star ' . $star_class . ' me-1"></i>';
                                                    }
                                                    ?>
                                                    <br>
                                                    <?php echo nl2br(htmlspecialchars($review_row['user_review'])); ?>
                                                </div>
                                                <div class="card-footer text-end">
                                                    <small class="text-muted mt-0">
                                                        Posted on <?php echo $review_row['rate_date']; ?>
                                                    </small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                        <?php else: ?>
                            <div class="no-reviews-container">
                                <p class="no-reviews-text">
                                    <i class="fas fa-star me-2"></i>
                                    No reviews yet. Be the first to review this product!
                                </p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Review Modal -->
            <?php
            $user_fname = "";
            if (isset($_SESSION["u"])) {
                $email = $_SESSION["u"]["email"];
                $user_rs = Database::search("SELECT `fname` FROM `user` WHERE `email` = '" . $email . "'");
                if ($user_rs->num_rows > 0) {
                    $user_details = $user_rs->fetch_assoc();
                    $user_fname = $user_details['fname'];
                }
            }
            ?>

            <div class="modal fade" id="review_modal" tabindex="-1" aria-labelledby="reviewModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="reviewModalLabel">Submit a Review</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <h4 class="text-center mt-2 mb-4">
                                <i class="fas fa-star submit_star star-light" id="submit_star_1" data-rating="1"></i>
                                <i class="fas fa-star submit_star star-light" id="submit_star_2" data-rating="2"></i>
                                <i class="fas fa-star submit_star star-light" id="submit_star_3" data-rating="3"></i>
                                <i class="fas fa-star submit_star star-light" id="submit_star_4" data-rating="4"></i>
                                <i class="fas fa-star submit_star star-light" id="submit_star_5" data-rating="5"></i>
                            </h4>
                            <form>
                                <div class="mb-3">
                                    <label for="user_name" class="form-label">Your Name:</label>
                                    <input type="text" class="form-control" id="user_name" value="<?php echo $user_fname; ?>" readonly>
                                </div>
                                <div class="mb-3">
                                    <label for="user_review" class="form-label">Your Review:</label>
                                    <textarea class="form-control" id="user_review" rows="4" placeholder="Write your review here..."></textarea>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary" id="save_review">Submit Review</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Scripts -->

            <!-- At the bottom, before </body> -->
            <script src="https://www.payhere.lk/lib/payhere.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
            <script src="script.js"></script>

            <!-- your inline script below -->
            <script>
                var rating_data = 0;

                function changeImage(src) {
                    document.getElementById('mainImage').src = src;
                }

                // Page load event
                document.addEventListener('DOMContentLoaded', function() {

                    // Add review button click
                    var addReviewBtn = document.getElementById('add_review');
                    if (addReviewBtn) {
                        addReviewBtn.addEventListener('click', function() {
                            var modal = document.getElementById('review_modal');
                            var modalOpening = new bootstrap.Modal(modal);
                            modalOpening.show();
                        });
                    }

                    // Star hover and click effects
                    var submitStars = document.querySelectorAll('.submit_star');
                    submitStars.forEach(function(star) {
                        star.addEventListener('mouseenter', function() {
                            var rating = this.getAttribute('data-rating');
                            reset_background();
                            for (var count = 1; count <= rating; count++) {
                                var starElement = document.getElementById('submit_star_' + count);
                                if (starElement) {
                                    starElement.classList.remove('star-light');
                                    starElement.classList.add('text-warning');
                                }
                            }
                        });

                        star.addEventListener('mouseleave', function() {
                            reset_background();
                            if (rating_data > 0) {
                                for (var count = 1; count <= rating_data; count++) {
                                    var starElement = document.getElementById('submit_star_' + count);
                                    if (starElement) {
                                        starElement.classList.remove('star-light');
                                        starElement.classList.add('text-warning');
                                    }
                                }
                            }
                        });

                        star.addEventListener('click', function() {
                            rating_data = this.getAttribute('data-rating');
                        });
                    });

                    // Save review button
                    var saveReviewBtn = document.getElementById('save_review');
                    if (saveReviewBtn) {
                        saveReviewBtn.addEventListener('click', function() {
                            var user_review = document.getElementById('user_review').value;

                            if (user_review == '') {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Missing Fields',
                                    text: 'Please fill the review field',
                                    confirmButtonColor: '#667eea'
                                });
                                return false;
                            }

                            if (rating_data == 0) {
                                Swal.fire({
                                    icon: 'warning',
                                    title: 'No Rating Selected',
                                    text: 'Please select a star rating',
                                    confirmButtonColor: '#667eea'
                                });
                                return false;
                            }

                            var form = new FormData();
                            form.append('rating_data', rating_data);
                            form.append('user_review', user_review);
                            form.append('pid', '<?php echo $pId; ?>');

                            var request = new XMLHttpRequest();
                            request.onreadystatechange = function() {
                                if (request.status == 200 && request.readyState == 4) {
                                    var response = request.responseText;

                                    var modal = bootstrap.Modal.getInstance(document.getElementById('review_modal'));
                                    modal.hide();

                                    document.getElementById('user_review').value = '';
                                    rating_data = 0;
                                    reset_background();

                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Review Submitted!',
                                        text: response,
                                        confirmButtonColor: '#667eea'
                                    }).then(function() {
                                        // Reload page to show new review and updated stats
                                        location.reload();
                                    });
                                }
                            }
                            request.open("POST", "submit_rating.php", true);
                            request.send(form);
                        });
                    }
                });

                function reset_background() {
                    for (var count = 1; count <= 5; count++) {
                        var starElement = document.getElementById('submit_star_' + count);
                        if (starElement) {
                            starElement.classList.add('star-light');
                            starElement.classList.remove('text-warning');
                        }
                    }
                }
            </script>
        </body>

        </html>

<?php
    } else {
        echo ("Don't Worry It's our fault! Please Try Again");
    }
} else {
    echo ("Something Went Wrong");
}
?>
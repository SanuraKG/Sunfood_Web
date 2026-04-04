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

<?php
if (isset($_GET['page-nr'])) {
  $id = $_GET['page-nr'];
} else {
  $id = 1;
}
?>

<body>
  <?php
  include "header.php";


  $pageno;
  ?>



  <div class="container-fluid p-0">

    <img src="Carousal/WhatsApp Image 2025-11-06 at 13.45.28_709c3a5f.jpg"
      class="img-fluid w-100 d-none d-md-block"
      alt="Desktop Banner">


    <img src="Carousal/WhatsApp Image 2025-11-06 at 13.45.28_709c3a5f.jpg"
      class="img-fluid w-100 d-block d-md-none"
      alt="Mobile Banner">
  </div>


  <div class="container my-4">
    <div class="row align-items-center ">


      <div class="col-12 col-lg-3 d-flex  justify-content-center justify-content-lg-start mb-2 mb-lg-0">
        <img src="Branding/SunFood-Re-BrandingF.png" alt="SUN FOODS Logo" class="img-fluid" style="height: 80px; width: 140px;">
      </div>


      <div class="col-12 col-lg-9">
        <div class="row g-2 align-items-center">


          <div class="col-12 col-md-3">
            <select id="basic_search_cat" class="form-select">
              <option value="0">Select Category</option>
              <?php

              $category_rs = Database::search("SELECT * FROM `category`");
              $category_num = $category_rs->num_rows;

              for ($x = 0; $x < $category_num; $x++) {
                $category_data = $category_rs->fetch_assoc();

              ?>
                <option value="<?php echo $category_data["cat_id"]; ?>">
                  <?php echo $category_data["category_name"]; ?></option>

              <?php
              }



              ?>

            </select>
          </div>


          <div class="col-12 col-md-5">
            <input type="text"
              id="basicSearch"
              class="form-control"
              placeholder="Search for products...">
          </div>


          <div class="col-12 col-md-3">
            <button class="btn btn-primary w-100" onclick="basicSearch(0);">
              <i class="fas fa-search me-2"></i>Search
            </button>
          </div>

        </div>
      </div>




    </div>
  </div>

  <hr class="my-2">



  <!-- Side bar eka  -->





  <style>
    /* ---------- Desktop sidebar (visible on md and up) ---------- */
    .desktop-sidebar {
      height: 100vh;
      padding: 20px;
      border-right: 1px solid #e6e6e6;
      background: #fff;
      position: sticky;
      top: 0;
    }

    /* ---------- Mobile sidebar (hidden by default) ---------- */
    .mobile-sidebar {
      position: fixed;
      top: 0;
      right: 0;
      height: 100%;
      width: 320px;
      max-width: 90%;
      background: #fff;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
      transform: translateX(100%);
      /* off-screen */
      transition: transform 0.25s ease;
      z-index: 1200;
      padding: 18px;
      overflow-y: auto;
    }

    .mobile-sidebar.open {
      transform: translateX(0);
    }

    .mobile-overlay {
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, 0.45);
      z-index: 1100;
      display: none;
    }

    .mobile-overlay.show {
      display: block;
    }


    .filter-toggle {
      position: fixed;
      right: 18px;
      bottom: 18px;
      z-index: 1300;
      width: 54px;
      height: 54px;
      padding: 0;
      border-radius: 50%;
    }


    .category-item:hover,
    .rating-item:hover {
      color: #0d6efd;
      cursor: pointer;
    }

    /* ensure main content margin on desktop only */
    @media (min-width: 768px) {
      .main-with-sidebar {
        margin-left: 0;
        /* using grid columns, no manual margin needed */
      }
    }
  </style>
  </head>


  <div class="container-fluid">
    <div class="row">
      <!-- Dekstop Side bar  -->
      <aside class="col-md-3 d-none d-md-block">
        <div class="desktop-sidebar">
          <h5 class="fw-semibold mb-4">Advanced Filter</h5>

          <div class="mb-4 pb-3 border-bottom">
            <select class="form-select" id="category_select">
              <option value="0">Select Category</option>

              <?php
              $category_rs = Database::search("SELECT * FROM `category`");
              $category_num = $category_rs->num_rows;

              for ($x = 0; $x < $category_num; $x++) {
                $category_data = $category_rs->fetch_assoc();

              ?>


                <option value="<?php echo $category_data["cat_id"]; ?>">
                  <?php echo $category_data["category_name"]; ?>
                </option>
              <?php
              }



              ?>

            </select>
          </div>

          <div class="mb-4 pb-3 border-bottom">
            <h6 class="fw-semibold mb-3">Availability</h6>

            <div class="d-flex gap-3">

              <div class="form-check">
                <input type="radio" name="availability" id="inStock" class="form-check-input">
                <label class="form-check-label text-dark" for="inStock">In Stock</label>
              </div>

              <div class="form-check">
                <input type="radio" name="availability" id="outOfStock" class="form-check-input">
                <label class="form-check-label text-dark" for="outOfStock">Out of Stock</label>
              </div>

            </div>
          </div>


          <div class="mb-4 pb-3 border-bottom">
            <h6 class="fw-semibold mb-3">Price</h6>
            <label class="form-label text-dark">Min</label>
            <input type="number" id="min_price" class="form-control mb-2" min="0" max="100000">
            <label class="form-label small">Max</label>
            <input type="number" id="max_price" class="form-control" min="0" max="10000">
          </div>

          <div class="mb-4 pb-3 border-bottom">
            <h6 class="fw-semibold mb-3">Review</h6>
            <div id="star_rating_group">

              <div class="rating-item d-flex align-items-center py-1 text-secondary small">
                <input type="radio" name="rating" id="star_5" value="5" class="form-check-input">
                <label for="star_5" class="text-warning ms-2">⭐⭐⭐⭐⭐</label>
              </div>

              <div class="rating-item d-flex align-items-center py-1 text-secondary small">
                <input type="radio" name="rating" id="star_4" value="4" class="form-check-input">
                <label for="star_4" class="text-warning ms-2">⭐⭐⭐⭐</label>
              </div>


              <div class="rating-item d-flex align-items-center py-1 text-secondary small">
                <input type="radio" name="rating" id="star_4" value="3" class="form-check-input">
                <label for="star_3" class="text-warning ms-2">⭐⭐⭐</label>
              </div>


              <div class="rating-item d-flex align-items-center py-1 text-secondary small">
                <input type="radio" name="rating" id="star_2" value="2" class="form-check-input">
                <label for="star_2" class="text-warning ms-2">⭐⭐</label>
              </div>

              <div class="rating-item d-flex align-items-center py-1 text-secondary small">
                <input type="radio" name="rating" id="star_1" value="1" class="form-check-input">
                <label for="star_1" class="text-warning ms-2">⭐</label>
              </div>
            </div>
          </div>

          <Button class="btn btn-outline-primary" onclick="AdvancedSearch()">Search in Advanced</Button>
          <button class="btn btn-primary" onclick="restSearch()">Reset</button>
        </div>
      </aside>

      <!-- Main content (takes full width on mobile, 9/12 on md+) -->
      <main class="col-12 col-md-9 p-4 main-with-sidebar">

        <?php require_once 'shopPaginationProcess.php'; ?>

        <div class="card shadow-sm">
          <div class="card-body">


            <!-- Product Card  -->
            <div class="row g-3 mt-3">

              <?php

              for ($pp = 0; $pp < $product_li; $pp++) {
                $product_info = $product_result->fetch_assoc();

                $img_result = Database::search("SELECT * FROM `product_img` 
                                    WHERE `products_id`='" . $product_info["id"] . "'");

                $img_details = $img_result->fetch_assoc();

                $image_path = isset($img_details["image_path"]) ? $img_details["image_path"] : "Carousal/default-product.jpg";
              ?>
                <div class="col-md-3 col-sm-6 mb-3">
                  <div class="card h-100 shadow-sm position-relative ProCard">

                    <div class="position-absolute top-0 end-0 m-2 d-flex gap-1">
                      <span class="badge bg-warning">New</span>


                    </div>

                    <img src="<?php echo $image_path; ?>"
                      class="card-img-top p-3"
                      style="height: 250px; object-fit: contain;"
                      alt="<?php echo $product_info["title"]; ?>">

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

                          <span class="badge bg-success"><?= $product_info["qty"]; ?> &nbsp; Availble </span>
                        </div>
                      <?php } else { ?>
                        <div class="mb-3">
                          <span class="badge bg-danger me-1">Out of Stock</span>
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
              <nav aria-label="Page navigation">
                <ul class="pagination pagination-sm justify-content-center">
                  <li class="page-item"><a class="page-link" href="
                  ?page-nr=1">First</a></li>
                  <?php
                  if (isset($_GET['page-nr']) && $_GET['page-nr'] > 1) {
                  ?>

                    <li class="page-item"><a class="page-link" href="?page-nr=<?php echo $_GET['page-nr'] - 1 ?>">Previous</a></li>
                  <?php
                  } else {
                  ?>
                    <li class="page-item"><a class="page-link" href="">Previous</a></li>
                  <?php
                  }
                  ?>
                  <?php
                  $current_page = isset($_GET['page-nr']) ? (int)$_GET['page-nr'] : 1;

                  for ($counter = 1; $counter <= $pages; $counter++) {
                   $active = ($counter == $current_page) ? 'active' : '';
                  ?>
                    <li class="page-item <?= $active ?>">
                      <a class="page-link" href="?page-nr=<?php echo $counter; ?>"><?= $counter; ?></a></li>
                  <?php
                  }
                  ?>







                  <?php
                if (!isset($_GET['page-nr'])) {
                  ?>
                    <li class="page-item"><a class="page-link" href="?page-nr=2">Next</a></li>
                    <?php
                  } else {
                    if ($_GET['page-nr'] >= $pages) {
                    ?>
                      <li class="page-item"><a class="page-link" href="#">Next</a></li>
                    <?php
                    } else {
                    ?>
                      <li class="page-item"><a class="page-link" href="?page-nr=<?php echo $_GET['page-nr'] + 1 ?>">Next</a></li>
                  <?php
                    }
                  }

                  ?>

                  <li class="page-item"><a class="page-link" href="
                  ?page-nr=<?php echo $pages; ?>">Last</a></li>
                </ul>
              </nav>




            </div>
          </div>
        </div>



      </main>
    </div>
  </div>

  <!-- MOBILE: overlay + slide-in sidebar (right) - only used on small screens -->
  <div id="mobileOverlay" class="mobile-overlay d-md-none"></div>

  <div id="mobileSidebar" class="mobile-sidebar d-md-none" aria-hidden="true">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h5 class="mb-0 fw-semibold">Filter Options</h5>
      <button id="mobileCloseBtn" class="btn btn-sm btn-light"><i class="fa fa-times"></i></button>
    </div>

    <!-- duplicate the same filter content (or inject via server-side include / PHP to avoid duplication) -->
    <div class="mb-3">
      <h6 class="fw-semibold mb-2">By Categories</h6>
      <div class="category-item text-secondary small py-1">Skin Care</div>
      <div class="category-item text-secondary small py-1">Makeup</div>
      <div class="category-item text-secondary small py-1">Hair Care</div>
      <div class="category-item text-secondary small py-1">Fragrances</div>
    </div>

    <div class="mb-3">
      <h6 class="fw-semibold mb-2">Price</h6>
      <div class="text-center text-secondary small mb-2">$10 - $100</div>
      <input type="range" class="form-range mb-2" min="0" max="100" value="10">
      <input type="range" class="form-range" min="0" max="100" value="100">
    </div>

    <div class="mb-3">
      <h6 class="fw-semibold mb-2">Availability</h6>
      <div class="form-check"><input class="form-check-input" type="checkbox" id="mobileInStock"><label class="form-check-label small" for="mobileInStock">In Stock</label></div>
      <div class="form-check"><input class="form-check-input" type="checkbox" id="mobileOut"><label class="form-check-label small" for="mobileOut">Out of Stock</label></div>
    </div>

    <!-- Add footer actions -->
    <div class="mt-4 d-flex gap-2">
      <button id="applyMobileFilters" class="btn btn-primary w-50">Apply</button>
      <button id="clearMobileFilters" class="btn btn-outline-secondary w-50">Clear</button>
    </div>
  </div>

  <!-- Floating filter button (only visible on mobile) -->
  <button id="openMobileSidebarBtn" class="btn btn-primary filter-toggle d-md-none" title="Filters">
    <i class="fas fa-filter"></i>
  </button>

  <script>
    // Elements
    const openBtn = document.getElementById('openMobileSidebarBtn');
    const mobileSidebar = document.getElementById('mobileSidebar');
    const mobileOverlay = document.getElementById('mobileOverlay');
    const mobileCloseBtn = document.getElementById('mobileCloseBtn');

    // Open mobile sidebar
    function openMobileSidebar() {
      mobileSidebar.classList.add('open');
      mobileOverlay.classList.add('show');
      mobileSidebar.setAttribute('aria-hidden', 'false');
    }

    // Close mobile sidebar
    function closeMobileSidebar() {
      mobileSidebar.classList.remove('open');
      mobileOverlay.classList.remove('show');
      mobileSidebar.setAttribute('aria-hidden', 'true');
    }

    // Event listeners
    openBtn.addEventListener('click', openMobileSidebar);
    mobileCloseBtn.addEventListener('click', closeMobileSidebar);
    mobileOverlay.addEventListener('click', closeMobileSidebar);

    // Ensure correct state when resizing (if user resizes to desktop, close mobile sidebar)
    window.addEventListener('resize', () => {
      if (window.innerWidth >= 768) {
        // hide mobile UI pieces when switching to desktop
        closeMobileSidebar();
      }
    });

    // Safety: also close on Escape key
    window.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') closeMobileSidebar();
    });
  </script>



  <!-- Side bar eka  -->



  <?php
  include "footer.php"
  ?>

  <script>



  </script>
  <script src="bootstrap.js"></script>
  <script src="bootstrap.bundle.js"></script>

  <script src="script.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</body>

</html>
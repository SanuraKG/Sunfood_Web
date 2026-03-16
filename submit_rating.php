<?php
session_start();
include "connection.php";

// Handle Review Submission
if (isset($_POST["rating_data"]) && isset($_SESSION["u"])) {

    $email = $_SESSION["u"]["email"];
    $user_rating = $_POST["rating_data"];
    $user_review = $_POST["user_review"];
    $pid = $_POST["pid"];

    // Get current timestamp
    $d = new DateTime();
    $tz = new DateTimeZone("Asia/Colombo");
    $d->setTimezone($tz);
    $datetime = $d->format("Y-m-d H:i:s");

    // Check if user already reviewed this product
    $check_review = Database::search("SELECT * FROM `review_table` WHERE `user_email` = '" . $email . "' AND `products_id` = '" . $pid . "'");
    
    if ($check_review->num_rows > 0) {
        // Update existing review
        Database::iud("UPDATE `review_table` SET 
            `user_rating` = '" . $user_rating . "', 
            `user_review` = '" . $user_review . "', 
            `rate_date` = '" . $datetime . "' 
            WHERE `user_email` = '" . $email . "' AND `products_id` = '" . $pid . "'");
        
        echo "Your Review & Rating Successfully Updated";
    } else {
        // Insert new review (WITHOUT user_name since it doesn't exist in your table)
        Database::iud("INSERT INTO `review_table` 
            (`user_rating`, `user_review`, `rate_date`, `user_email`, `products_id`) 
            VALUES 
            ('" . $user_rating . "', '" . $user_review . "', '" . $datetime . "', '" . $email . "', '" . $pid . "')");
        
        echo "Your Review & Rating Successfully Submitted";
    }
}

// Load rating data for a specific product
if (isset($_POST["action"]) && $_POST["action"] == "load_data") {
    $pid = $_POST["pid"];

    $average_rating = 0;
    $total_review = 0;
    $five_star_review = 0;
    $four_star_review = 0;
    $three_star_review = 0;
    $two_star_review = 0;
    $one_star_review = 0;
    $total_user_rating = 0;
    $review_content = array();

    // Get all reviews for specific product
    $query = "SELECT * FROM `review_table` WHERE `products_id` = '" . $pid . "' ORDER BY `id` DESC";
    $result = Database::search($query);
    $num = $result->num_rows;

    for ($x = 0; $x < $num; $x++) {
        $row = $result->fetch_assoc();

        // Add review to content array
        $review_content[] = array(
            'user_email' => $row["user_email"],
            'user_review' => $row["user_review"],
            'rating' => $row["user_rating"],
            'datetime' => $row["rate_date"]
        );

        // Count star ratings
        $rating_value = intval($row["user_rating"]);
        
        if ($rating_value == 5) {
            $five_star_review++;
        }
        if ($rating_value == 4) {
            $four_star_review++;
        }
        if ($rating_value == 3) {
            $three_star_review++;
        }
        if ($rating_value == 2) {
            $two_star_review++;
        }
        if ($rating_value == 1) {
            $one_star_review++;
        }

        $total_review++;
        $total_user_rating = $total_user_rating + $rating_value;
    }

    // Calculate average rating
    if ($total_review > 0) {
        $average_rating = $total_user_rating / $total_review;
    }

    // Prepare output array
    $output = array(
        'average_rating' => number_format($average_rating, 1),
        'total_review' => $total_review,
        'five_star_review' => $five_star_review,
        'four_star_review' => $four_star_review,
        'three_star_review' => $three_star_review,
        'two_star_review' => $two_star_review,
        'one_star_review' => $one_star_review,
        'review_data' => $review_content
    );

    echo json_encode($output);
}
?>
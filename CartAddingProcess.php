<?php
session_start();
include "connection.php";

if (isset($_GET["id"]) && isset($_SESSION["u"])) {
    $product_id = $_GET["id"];
    $user_email = $_SESSION["u"]["email"];
    
    // Check if product exists
    $product_rs = Database::search("SELECT * FROM `products` WHERE `id`='" . $product_id . "'");
    
    if ($product_rs->num_rows > 0) {
        $product_data = $product_rs->fetch_assoc();
        
        // Check if product is in stock
        if ($product_data["qty"] > 0) {
            // Check if item already exists in cart
            $cart_rs = Database::search("SELECT * FROM `cart` WHERE `user_email`='" . $user_email . "' AND `products_id`='" . $product_id . "'");
            
            if ($cart_rs->num_rows > 0) {
                // Item exists, update quantity
                $cart_data = $cart_rs->fetch_assoc();
                $new_qty = $cart_data["qty"] + 1;
                
                // Check if new quantity exceeds stock
                if ($new_qty <= $product_data["qty"]) {
                    Database::iud("UPDATE `cart` SET `qty`='" . $new_qty . "' WHERE `id`='" . $cart_data["id"] . "'");
                    echo "Product quantity updated in cart";
                    
                } else {
                    echo "Cannot add more. Only " . $product_data["qty"] . " items available in stock";
                }
            } else {
              
              
                Database::iud("INSERT INTO `cart` (`products_id`, `user_email`, `qty`)VALUES ('" . $product_id . "', '" . $user_email . "', '1')");
                echo "Product added to cart successfully";
            }
        } else {
            echo "Product is out of stock";
        }
    } else {
        echo "Product not found";
    }
} else {
    echo "Please login first to add items to cart";
}
?>
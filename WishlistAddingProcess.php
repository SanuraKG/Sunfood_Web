<?php
session_start();
include "connection.php";

if (isset($_GET["id"]) && isset($_SESSION["u"])) {
    $product_id = $_GET["id"];
    $user_email = $_SESSION["u"]["email"];

    $product_rs = Database::search("SELECT * FROM `products` WHERE `id`='" . $product_id . "'");

    if ($product_rs->num_rows > 0) {
        $wishlist_rs = Database::search("SELECT * FROM `wishlist` WHERE `user_email`='" . $user_email . "' AND `products_id`='" . $product_id . "'");

        if ($wishlist_rs->num_rows > 0) {
            $wishlist_data = $wishlist_rs->fetch_assoc();
            echo "This product is already added to your list";
        } else {
            Database::iud("INSERT INTO `wishlist` (`user_email`,`products_id`) VALUES ('" . $user_email . "','" . $product_id . "')");
            echo "success";
        }
    } else {
        echo "Product not found";
    }
} else {
    echo "Please login first to add item to cart";
}

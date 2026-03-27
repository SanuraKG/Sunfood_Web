<?php
session_start();
include "connection.php";


if (isset($_SESSION["u"])) {
    $userMail = $_SESSION["u"]["email"];

    $cart_rs = Database::search("SELECT * FROM `cart` WHERE `user_email`='" . $userMail . "'");
    $cart_num = $cart_rs->num_rows;

    if ($cart_num == 0) {
        echo ("No Products Found");
    } else {
        Database::iud("DELETE  FROM `cart` WHERE `user_email`='" . $userMail . "'");
    
        echo ("All Done");
    }
} else {
   ;
    echo ("Please Login First");
}


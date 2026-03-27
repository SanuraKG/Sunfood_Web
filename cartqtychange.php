<?php
include "connection.php";

if (isset($_GET["qty"]) && isset($_GET["id"])) {
    $qty = $_GET["qty"];
    $carti = $_GET["id"];

    $cart_rs = Database::search("SELECT
     `cart`.`products_id`,`products`.`qty` AS `stock_qty` FROM `cart` INNER JOIN `products` ON `cart`.`products_id`=`products`.`id` WHERE `cart`.`id`='" . $carti . "'");


    $cart_num = $cart_rs->num_rows;


    if ($cart_num == 1) {
        $cart_data = $cart_rs->fetch_assoc();

        $availble_stocks = $cart_data["stock_qty"];

        if ($qty > 0 && $qty <= $availble_stocks) {
            Database::iud("UPDATE `cart` SET `qty`='" . $qty . "' WHERE `id`='" . $carti . "'");
            echo ("Updated");
        } else {
            echo ("Invalid Quantity");
        }
    } else {
        echo ("Your Cart is Not valid");
    }
} else {
    echo ("Something Went Wrong");
}

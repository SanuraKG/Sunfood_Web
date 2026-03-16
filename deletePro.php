<?php
include "connection.php";

$del_id = $_GET["id"];

$pro_details = Database::search("SELECT * FROM `products` WHERE `id` = '" . $del_id . "'");
$pro_num = $pro_details->num_rows;


if ($pro_num == 1) {
    $del_img = Database::iud("DELETE FROM `product_img` WHERE `id`='" . $del_id . "'");

    $del_q = Database::iud("DELETE FROM `products` WHERE `id` ='" . $del_id . "' ");
    echo ("Deleted");
} else {
    echo ("No Product Found");
}

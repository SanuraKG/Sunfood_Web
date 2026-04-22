<?php
include "connection.php";

$pro_id = $_GET["id"];

$result = Database::search("SELECT * FROM `products` WHERE `id`='" . $pro_id . "'");
$pro_num = $result->num_rows;

if ($pro_num == 1) {

    $pro_data = $result->fetch_assoc();
    $status = $pro_data["status_status_id"];

    if ($status == 1) {
        Database::iud("UPDATE `products` SET `status_status_id`='2' WHERE `id`='" . $pro_id . "'");
        echo ("Deactivated");
    } else if ($status == 2) {
        Database::iud("UPDATE `products` SET `status_status_id`='1' WHERE `id`='" . $pro_id . "'");
                                                       
        echo ("Activated");
    }
} else {
    echo ("Something went wrong");
}
    
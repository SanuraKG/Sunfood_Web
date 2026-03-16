<?php
include "connection.php";

//adminEmail and Code eka danna one &  mekata insert wenna one locally dena code ekak

$cat = $_POST["cn"];
$code = $_POST["ac"];

if (empty($code)) {
    echo ("Please Enter Your Admin Code");
} else if (empty($cat)) {
    echo ("Please Enter New Category");
} else {
    $adminCode_rs = Database::search("SELECT * FROM `admin` WHERE `code` = '" . $code . "' ");
    $adcode_num = $adminCode_rs->num_rows;

    $category_rs = Database::search("SELECT * FROM  `category` WHERE `category_name` = '" . $cat . "' ");
    $cat_num = $category_rs->num_rows;

    if ($adcode_num == 1 && $cat_num == 0) {
        $addingCat = Database::iud("INSERT INTO `category`(`category_name`) VALUES ('" . $cat . "')");
        echo ("success");
    } else if ($adcode_num == 1 && $cat_num == 1) {
        echo ("This category has already exist");
    } else if ($adcode_num == 0 && $cat_num == 0) {
        echo ("Please Check Your code correctly");
    }
}

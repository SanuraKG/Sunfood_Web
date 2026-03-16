<?php

session_start();
include "connection.php";

// $email = $_SESSION["u"]["email"];


$title = $_POST["pt"];
$foodCat = $_POST["fc"];
$foodFlav = $_POST["ff"];
$rPrice = $_POST["rp"];
$wPrice = $_POST["wp"];
$moq = $_POST["moq"];
$cmbfee = $_POST["cmbfee"];
$outcmbfee = $_POST["outcmbfee"];
$saleType = $_POST["st"]; //Sale type eka
$payMethod = $_POST["pm"];
$qty = $_POST["q"];
$desc = $_POST["desc"];
$minQty = $_POST["mq"];
// $imageup = $_POST["iu"];
$status = 1;

$d = new DateTime();
$tz = new DateTimeZone("Asia/Colombo");
$d->setTimezone($tz);
$date = $d->format("Y-m-d H:i:s");


$sql = Database::iud("INSERT INTO `products`(`retail_price`,`wholesale_price`,`qty`,`min_qty`,`description`,`title`,`datetime_add`,`delivery_fee_cmb`,`delivery_fee_out_cmb`,`moq`,`sale_type_sale_id`,`category_cat_id`,`Payment_methods_pay_id`,`Product_flavour_spec`,`status_status_id`) VALUES('".$rPrice."','".$wPrice."','".$qty."','".$minQty."','".$desc."','".$title."','".$date."','".$cmbfee."','".$outcmbfee."', '".$moq."','".$saleType."','".$foodCat."','".$payMethod."','".$foodFlav."','".$status."')");

// Admin email eka me paththata ganna one and meka admin side eke process ekak 



$product_id = Database::$connection->insert_id;


$length = sizeof($_FILES);

if ($length <= 3 && $length > 0) {

    $allowed_image_extentions = array("image/jpg", "image/jpeg", "image/png", "image/svg+xml");

    for ($x = 0; $x < $length; $x++) {
        if (isset($_FILES["image" . $x])) {

            $image_file = $_FILES["image" . $x];
            $file_extention = $image_file["type"];

            if (in_array($file_extention, $allowed_image_extentions)) {

                $new_img_extention = "";

                if ($file_extention == "image/jpg") {
                    $new_img_extention = ".jpg";
                } else if ($file_extention == "image/jpeg") {
                    $new_img_extention = ".jpeg";
                } else if ($file_extention == "image/png") {
                    $new_img_extention = ".png";
                } else if ($file_extention == "image/svg+xml") {
                    $new_img_extention = ".svg";
                }

                $file_name = "Resources/productImgs/" . $title . "_" . $x . "_" . uniqid() . $new_img_extention;
                move_uploaded_file($image_file["tmp_name"], $file_name);

                Database::iud("INSERT INTO `product_img`(`image_path`,`products_id`) VALUES ('" .$file_name. "','" .$product_id. "')");
            } else {
                echo ("Not an allowed image type");
            }
        }
    }
    echo ("success");
} else {
    echo ("Invalid Image Count");
}
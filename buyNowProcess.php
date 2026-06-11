<?php
session_start();
include "connection.php";

header('Content-Type: application/json');

if (isset($_SESSION["u"])) {

    $id = $_GET["id"];
    $qty = $_GET["qty"];
    $uMail = $_SESSION["u"]["email"];

    $array = [];

    $prefixID = "SF";
    $timestamp = date("YmdHis");
    $random_code = str_pad(mt_rand(0, 9999), 4, '0', STR_PAD_LEFT);
    $order_id = $prefixID . $timestamp . $random_code;

    $product_rs = Database::search("SELECT * FROM `products` WHERE `id`='" . $id . "'");
    $product_data = $product_rs->fetch_assoc();

    $city_rs = Database::search("SELECT * FROM `user_address` WHERE `user_email`='" . $uMail . "' ");
    $city_num = $city_rs->num_rows;

    if ($city_num == 1) {
        $city_data = $city_rs->fetch_assoc();

        $city_id = $city_data["city_city_id"];
        $address = $city_data["line_1"] . ", " . $city_data["line_2"];

        $district_rs = Database::search("SELECT * FROM `city` WHERE `city_id`='" . $city_id . "'");
        $district_data = $district_rs->fetch_assoc();

        $district_id = $district_data["district_district_id"];

        $fee_rs = Database::search("SELECT `fee_amount` FROM `delivery_fees` WHERE `district_district_id`='" . $district_id . "'");
        $delivry = "0";

        if ($fee_rs && $fee_rs->num_rows > 0) {
            $fee_data = $fee_rs->fetch_assoc();
            $delivry = $fee_data["fee_amount"];
        }

        $item = $product_data["title"];
        $amount = ((int)$product_data["retail_price"] * (int)$qty) + (int)$delivry;

        $fname = $_SESSION["u"]["fname"];
        $lname = $_SESSION["u"]["lname"];
        $mobile = $_SESSION["u"]["mobile"];
        $uaddress = $address;
        $city = $district_data["city_name"];
        $merchant_id = "1235608";
        $merchant_secret = "MzQzNDE5MjU1MTM2MzY3NTM4MTkyOTA4NTY2MTIxNjI3MjI2MDc=";
        $currency = "LKR";

        $hash = strtoupper(
            md5(
                $merchant_id .
                    $order_id .
                    number_format($amount, 2, '.', '') .
                    $currency .
                    strtoupper(md5($merchant_secret))
            )
        );

        $array["status"]    = "ok";           // ✅ Always include a clear status flag
        $array["order_id"]  = $order_id;
        $array["items"]     = $item;
        $array["amount"]    = $amount;
        $array["fname"]     = $fname;
        $array["lname"]     = $lname;
        $array["mobile"]    = $mobile;
        $array["address"]   = $uaddress;
        $array["city"]      = $city;
        $array["umail"]     = $uMail;
        $array["mid"]       = $merchant_id;
        $array["msecret"]   = $merchant_secret;
        $array["currency"]  = $currency;
        $array["hash"]      = $hash;

        echo json_encode($array);
    } else {
        // ✅ Return plain numeric string so JS `response == 2` works, OR use status key
        echo json_encode(["status" => "2"]);
    }
} else {
    // ✅ Return plain numeric string consistently
    echo json_encode(["status" => "1"]);
}

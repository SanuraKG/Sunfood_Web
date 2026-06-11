<?php
session_start();
include "connection.php";


$aName = $_POST["aName"];
$code = $_POST["code"];

if (empty($aName)) {

    echo ("Please enter the given name to login");
} else if (empty($code)) {
    echo ("Please enter your code to login");
} else {

    $adminrs = Database::search("SELECT * FROM `admin` WHERE `adminName`='" . $aName . "' AND `code`='" . $code . "' ");
    $n = $adminrs->num_rows;

    if ($n == 1) {

        echo ("success");
        $dt = $adminrs->fetch_assoc();
        $_SESSION["u"] = $dt;
    } else {
        echo ("Try Again ");
    }
}

<?php
session_start();
include "connection.php";

$nic = $_POST["nic"];
$fname = $_POST["fname"];
$code = $_POST["code"];

if (empty($nic)) {

    echo ("Please enter your NIC");
} else if (empty($fname)) {
    echo ("Please enter your first name ");
} else if (empty($code)) {
    echo ("Please enter your code to login");
} else {

    $adminrs = Database::search("SELECT * FROM `admin` WHERE `nic`='" . $nic . "' AND `fname`='" . $fname . "' AND `code`='" . $code . "'");
    $n = $adminrs->num_rows;

    if ($n == 1) { 

            echo ("success");
            $dt = $adminrs->fetch_assoc();
            $_SESSION["u"] = $dt;

        
    }else{
        echo("Try Again ");
    }
}

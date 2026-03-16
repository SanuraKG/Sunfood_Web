<?php

include "connection.php";
$callName =  $_POST["cn"];
$callNo = $_POST["cno"];

if (empty($callName)) {
    echo ("Please Fill Out with your name !");
} else if (empty($callNo)) {
    echo ("Please Fill out with your working Contact");
} else if (strlen($callNo) != 10) {
    echo ("Mobile Number Must Contain 10 characters.");
} else if (!preg_match("/07[0,1,2,4,5,6,7,8]{1}[0-9]{7}/", $callNo)) {
    echo ("Invalid Mobile Number.");
} else {
    Database::iud("INSERT INTO `callbacks`
        (`caller_name`,`caller_no`) VALUES 
        ('" . $callName . "','" . $callNo . "')");

    echo ("success");
}

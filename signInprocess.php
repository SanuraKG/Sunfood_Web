<?php
ob_start();

error_reporting(0);

session_start();
include "connection.php";
ob_clean();

$email = $_POST["e"];
$password = $_POST["p"];
$rememberme = $_POST["r"];

if (empty($email)) {
    echo ("Please Enter Your Email Address");
} else if (empty($password)) {
    echo ("Please Enter Your Passoword");
} else {
    $rs = Database::search("SELECT * FROM `user` WHERE `email`='" . $email . "' AND `password`='" . $password . "' ");
    $nn = $rs->num_rows;


    if ($nn == 1) {


        $d = $rs->fetch_assoc();
        $_SESSION["u"] = $d;

        if ($rememberme == "true") {
            setcookie("email", $email, time() + (60 * 60 * 24 * 365));
            setcookie("password", $password, time() + (60 * 60 * 24 * 365));
        } else {
            setcookie("email", "", -1);
            setcookie("password", "", -1);
        }

        ob_clean();
        echo "success";
    } else {
        ob_clean();
        echo ("Invalid Username or Password");
    }
}

<?php
session_start();
include "connection.php";

if (isset($_SESSION["u"])) {
    $uInfo = $_SESSION["u"]["email"];
    Database::search("DELETE FROM `wishlist` WHERE `user_email`='" . $uInfo . "'");
} else {
    echo ("something went wrong");
}

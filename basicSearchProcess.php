<?php
include "connection.php";

$txt = $_POST["t"];
$cSelect = $_POST["s"];

$pQ = "SELECT  * FROM `product`";

if (!empty($txt) && $cSelect == 0) {
    $query .= "WHERE `title` LIKE '%" . $txt . "%'";
} else if (empty($txt) && $cSelect != 0) {
    $query .= "WHERE `category_cat_id``='" . $cSelect . "' ";
} else if (!empty($txt) && $cSelect != 0) {
    $query .= "WHERE `title` LIKE '%" . $txt . "%' AND `category_cat_id`='" . $cSelect . "'";
}



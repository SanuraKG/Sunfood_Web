<?php

//Setting the start from the value 
$start = 0;


$rows_per_page = 1;


//get the nr of Rows
$result  = Database::search("SELECT * FROM `products` WHERE `status_status_id`='1'
            ORDER BY `datetime_add` ");
$nr_of_rows = $result->num_rows;

//Calculating thhe nr of pages 
$pages = ceil($nr_of_rows / $rows_per_page);

//if the user click on the pagination  button We set a new Starting point 
if (isset($_GET["page-nr"])) {
    $page = $_GET["page-nr"] - 1;
    $start = $page * $rows_per_page;
}

$product_result = Database::search(
    "SELECT * FROM `products` 
     WHERE `status_status_id`='1'
     ORDER BY `datetime_add` 
     LIMIT " . $rows_per_page . " OFFSET " . $start
);

// ✅ Now this works because $product_result exists
$product_li = $product_result->num_rows;

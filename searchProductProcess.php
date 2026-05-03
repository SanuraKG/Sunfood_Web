<?php
include 'connection.php';

if (isset($_GET["k"])) {

    $keyWord = $_GET["k"];

    $db_text = Database::search("SELECT p.*, c.category_name 
    FROM products p 
    INNER JOIN category c ON p.category_cat_id = c.cat_id
    WHERE p.title LIKE '%" . $keyWord . "%' 
    OR c.category_name LIKE '%" . $keyWord . "%'");
}

if ($db_text->num_rows === 0) {
    echo '<tr><td colspan="8" class="text-center py-3">No products found.</td></tr>';
    exit;
}

while ($row = $db_text->fetch_assoc()) {

    if ($row['qty'] == 0) {
        $badge = '<span class="badge bg-danger">Out of Stock</span>';
    } elseif ($row['qty'] <= $row['min_qty']) {
        $badge = '<span class="badge bg-warning">Low Stock</span>';
    } else {
        $badge = '<span class="badge bg-success">In Stock</span>';
    }


    echo '
    <tr>
        <td>' . $row['id'] . '</td>
        <td>' . $row['title'] . '</td>
        <td>' . $row['category_name'] . '</td>
        <td>' . $row['qty'] . '</td>
        <td>' . $row['min_qty'] . '</td>
        <td>' . $badge . '</td>
        <td>' . $row['datetime_add'] . '</td>
        <td>
            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#adjustStockModal">
                <i class="bi bi-pencil"></i>
            </button>
            <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#stockHistoryModal">
                <i class="bi bi-clock-history"></i>
            </button>
        </td>
    </tr>';
}

    ?>
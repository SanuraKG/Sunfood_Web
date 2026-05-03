<?php
include 'connection.php';

if (isset($_GET["k"])) {
    $keyWord = $_GET["k"];

    $db_text = Database::search("SELECT u.email, u.fname, u.lname, u.mobile,
               ut.buyer_type, s.status, u.status_status_id, u.email
        FROM user u
        INNER JOIN user_type ut ON u.user_type_id = ut.id
        INNER JOIN status s ON u.status_status_id = s.status_id
        WHERE u.fname LIKE '%" . $keyWord . "%'
        OR u.lname LIKE '%" . $keyWord . "%'
        OR u.email LIKE '%" . $keyWord . "%'");
}

if ($db_text->num_rows === 0) {
    echo '<tr><td colspan="7" class="text-center py-3">No users found.</td></tr>';
    exit;
}

while ($row = $db_text->fetch_assoc()) {

    // Buyer type badge
    if ($row['buyer_type'] == 'Wholesale') {
        $buyerBadge = '<span class="badge bg-success">' . $row['buyer_type'] . '</span>';
    } else {
        $buyerBadge = '<span class="badge bg-info">' . $row['buyer_type'] . '</span>';
    }

    // Status button
    if ($row['status_status_id'] == 1) {
        $statusBtn = '<button class="btn btn-sm btn-success toggle-status">
                        <i class="bi bi-toggle-on me-1"></i>Activated
                      </button>';
    } else {
        $statusBtn = '<button class="btn btn-sm btn-danger toggle-status">
                        <i class="bi bi-toggle-off me-1"></i>Deactivated
                      </button>';
    }

    echo '
    <tr>
        <td>' . $row['fname'] . ' ' . $row['lname'] . '</td>
        <td>' . $row['email'] . '</td>
        <td>' . $row['mobile'] . '</td>
        <td>' . $buyerBadge . '</td>
        <td>' . $statusBtn . '</td>
        <td>
            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#viewCustomerModal">
                <i class="bi bi-eye-fill"></i>
            </button>
            <button class="btn btn-sm btn-danger">
                <i class="bi bi-trash-fill"></i>
            </button>
        </td>
    </tr>';
}

<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

require_once "../config/database.php";
require_once "../middleware/auth.php";

$user = authenticate($conn);

$query = mysqli_query($conn, "
    SELECT 
        payments.*,
        rentals.rental_status,
        rental_units.unit_name
    FROM payments
    JOIN rentals ON payments.rental_id = rentals.id
    JOIN rental_units ON rentals.rental_unit_id = rental_units.id
    WHERE rentals.user_id = '{$user['id']}'
    ORDER BY payments.created_at DESC
");

$data = [];

while ($row = mysqli_fetch_assoc($query)) {
    $data[] = $row;
}

echo json_encode([
    "success" => true,
    "message" => "Payments fetched successfully",
    "data" => $data
]);
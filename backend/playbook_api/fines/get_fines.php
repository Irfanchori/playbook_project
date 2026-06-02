<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Authorization");

require_once "../config/database.php";
require_once "../middleware/user_only.php";

$user = userOnly($conn);

$query = mysqli_query($conn, "
    SELECT 
        fines.*,
        rentals.rental_status,
        rental_units.unit_name
    FROM fines
    JOIN rentals
        ON fines.rental_id = rentals.id
    JOIN rental_units
        ON rentals.rental_unit_id = rental_units.id
    WHERE rentals.user_id = '{$user['id']}'
    ORDER BY fines.created_at DESC
");

$data = [];

while ($row = mysqli_fetch_assoc($query)) {
    $data[] = $row;
}

echo json_encode([
    "success" => true,
    "message" => "Fines fetched successfully",
    "data" => $data
]);
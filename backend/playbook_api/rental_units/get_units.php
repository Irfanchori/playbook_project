<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");

require_once "../config/database.php";
require_once "../middleware/auth.php";

$user = authenticate($conn);

$query = mysqli_query($conn, "
    SELECT
        id,
        unit_name,
        console_type,
        included_items,
        description,
        status,
        condition_status,
        created_at,
        updated_at
    FROM rental_units
    ORDER BY id DESC
");

$data = [];

while ($row = mysqli_fetch_assoc($query)) {
    $data[] = $row;
}

echo json_encode([
    "success" => true,
    "message" => "Units fetched successfully",
    "data" => $data
]);
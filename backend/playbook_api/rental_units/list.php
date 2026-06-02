<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");

require_once "../config/database.php";

$query = "SELECT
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
          WHERE status = 'available'
          ORDER BY id DESC";

$result = $conn->query($query);

$data = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
}

echo json_encode([
    "success" => true,
    "message" => "Rental units fetched successfully",
    "data" => $data
]);
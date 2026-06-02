<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");

require_once "../config/database.php";
require_once "../middleware/auth.php";

$user = authenticate($conn);

$query = "SELECT 
            id,
            package_name,
            duration_hours,
            price,
            description,
            status,
            created_at,
            updated_at
          FROM rental_packages
          WHERE status = 'active'
          ORDER BY id DESC";

$result = $conn->query($query);

$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode([
    "success" => true,
    "message" => "Packages fetched successfully",
    "data" => $data
]);
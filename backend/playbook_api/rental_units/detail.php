<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");

require_once "../config/database.php";

if (!isset($_GET['id'])) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Rental unit ID required"
    ]);
    exit();
}

$id = $_GET['id'];

$query = "SELECT 
            ru.id,
            ru.unit_name,
            ru.console_type,
            ru.included_items,
            ru.description,
            ru.status,
            ru.condition_status,
            ru.created_at
          FROM rental_units ru
          WHERE ru.id = ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(404);
    echo json_encode([
        "success" => false,
        "message" => "Rental unit not found"
    ]);
    exit();
}

$unit = $result->fetch_assoc();

$imageQuery = "SELECT image_url FROM rental_unit_images WHERE rental_unit_id = ?";
$imageStmt = $conn->prepare($imageQuery);
$imageStmt->bind_param("i", $id);
$imageStmt->execute();

$imageResult = $imageStmt->get_result();

$images = [];

while ($img = $imageResult->fetch_assoc()) {
    $images[] = $img['image_url'];
}

$unit['images'] = $images;

echo json_encode([
    "success" => true,
    "message" => "Rental unit detail fetched successfully",
    "data" => $unit
]);
<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");

require_once "../config/database.php";

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    echo json_encode([
        "success" => false,
        "message" => "Method not allowed"
    ]);
    exit;
}

$rental_unit_id = $_GET['rental_unit_id'] ?? '';

if (empty($rental_unit_id)) {
    echo json_encode([
        "success" => false,
        "message" => "rental_unit_id is required"
    ]);
    exit;
}

$query = mysqli_query($conn, "
    SELECT *
    FROM rental_units
    WHERE id = '$rental_unit_id'
");

if (mysqli_num_rows($query) == 0) {
    echo json_encode([
        "success" => false,
        "message" => "Rental unit not found"
    ]);
    exit;
}

$unit = mysqli_fetch_assoc($query);

$is_available = ($unit['status'] === 'available');

echo json_encode([
    "success" => true,
    "message" => "Availability checked successfully",
    "data" => [
        "rental_unit_id" => $unit['id'],
        "unit_name" => $unit['unit_name'],
        "status" => $unit['status'],
        "available" => $is_available
    ]
]);
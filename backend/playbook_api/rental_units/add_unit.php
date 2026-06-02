<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");

require_once "../config/database.php";
require_once "../middleware/admin_only.php";

$admin = adminAuthenticate($conn);

$unit_name = $_POST['unit_name'] ?? '';
$console_type = $_POST['console_type'] ?? '';
$included_items = $_POST['included_items'] ?? '';
$description = $_POST['description'] ?? '';
$status = $_POST['status'] ?? 'available';
$condition_status = $_POST['condition_status'] ?? 'good';

if (
    empty($unit_name) ||
    empty($console_type)
) {
    echo json_encode([
        "success" => false,
        "message" => "Required fields missing"
    ]);
    exit;
}

$query = "INSERT INTO rental_units
(
    unit_name,
    console_type,
    included_items,
    description,
    status,
    condition_status
)
VALUES
(
    '$unit_name',
    '$console_type',
    '$included_items',
    '$description',
    '$status',
    '$condition_status'
)";

if ($conn->query($query)) {
    echo json_encode([
        "success" => true,
        "message" => "Unit added successfully"
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => $conn->error
    ]);
}
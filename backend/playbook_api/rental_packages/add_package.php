<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");

require_once "../config/database.php";
require_once "../middleware/admin_only.php";

$admin = adminAuthenticate($conn);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        "success" => false,
        "message" => "Method not allowed"
    ]);
    exit;
}

$package_name = $_POST['package_name'] ?? '';
$duration_hours = $_POST['duration_hours'] ?? '';
$price = $_POST['price'] ?? '';
$description = $_POST['description'] ?? '';
$status = $_POST['status'] ?? 'active';

if (
    empty($package_name) ||
    empty($duration_hours) ||
    empty($price)
) {
    echo json_encode([
        "success" => false,
        "message" => "Required fields are missing"
    ]);
    exit;
}

$query = "INSERT INTO rental_packages 
          (package_name, duration_hours, price, description, status)
          VALUES 
          ('$package_name', '$duration_hours', '$price', '$description', '$status')";

if ($conn->query($query)) {
    echo json_encode([
        "success" => true,
        "message" => "Package added successfully"
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Failed to add package"
    ]);
}
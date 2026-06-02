<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");

require_once "../config/database.php";
require_once "../middleware/admin_only.php";

$admin = adminAuthenticate($conn);

$id = $_POST['id'] ?? '';

if (empty($id)) {
    echo json_encode([
        "success" => false,
        "message" => "Unit id required"
    ]);
    exit;
}

$query = "UPDATE rental_units
          SET status='inactive'
          WHERE id='$id'";

if ($conn->query($query)) {
    echo json_encode([
        "success" => true,
        "message" => "Unit deactivated successfully"
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => $conn->error
    ]);
}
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

$id = $_POST['id'] ?? '';

if (empty($id)) {
    echo json_encode([
        "success" => false,
        "message" => "Package ID is required"
    ]);
    exit;
}

$check = mysqli_query($conn, "SELECT * FROM rental_packages WHERE id='$id'");

if (mysqli_num_rows($check) == 0) {
    echo json_encode([
        "success" => false,
        "message" => "Package not found"
    ]);
    exit;
}

$query = "UPDATE rental_packages 
          SET status='inactive' 
          WHERE id='$id'";

$result = mysqli_query($conn, $query);

if ($result) {
    echo json_encode([
        "success" => true,
        "message" => "Package deactivated successfully"
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => mysqli_error($conn)
    ]);
}
?>
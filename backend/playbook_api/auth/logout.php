<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

require_once "../config/database.php";
require_once "../middleware/auth.php";

$user = authenticate($conn);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    http_response_code(405);

    echo json_encode([
        "success" => false,
        "message" => "Method not allowed"
    ]);

    exit();
}

$user_id = $user['id'];

$query = "UPDATE users SET token = NULL WHERE id = ?";
$stmt = $conn->prepare($query);

$stmt->bind_param("i", $user_id);

if ($stmt->execute()) {

    echo json_encode([
        "success" => true,
        "message" => "Logout successful"
    ]);

} else {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Logout failed"
    ]);
}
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

$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$phone = $_POST['phone'] ?? '';

if (
    empty($name) ||
    empty($email) ||
    empty($phone)
) {

    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => "All fields are required"
    ]);

    exit();
}

$checkQuery = "SELECT id FROM users WHERE email = ? AND id != ?";
$checkStmt = $conn->prepare($checkQuery);

$checkStmt->bind_param("si", $email, $user_id);

$checkStmt->execute();

$checkResult = $checkStmt->get_result();

if ($checkResult->num_rows > 0) {

    http_response_code(409);

    echo json_encode([
        "success" => false,
        "message" => "Email already used"
    ]);

    exit();
}

$query = "UPDATE users 
          SET name = ?, email = ?, phone = ?, updated_at = NOW()
          WHERE id = ?";

$stmt = $conn->prepare($query);

$stmt->bind_param(
    "sssi",
    $name,
    $email,
    $phone,
    $user_id
);

if ($stmt->execute()) {

    echo json_encode([
        "success" => true,
        "message" => "Profile updated successfully"
    ]);

} else {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Failed to update profile"
    ]);
}
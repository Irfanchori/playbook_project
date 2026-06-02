<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

require_once "../config/database.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        "success" => false,
        "message" => "Method not allowed"
    ]);
    exit();
}

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if (empty($email) || empty($password)) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Email and password are required"
    ]);
    exit();
}

$query = "SELECT * FROM users WHERE email = ? AND status = 'active' LIMIT 1";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $email);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(401);
    echo json_encode([
        "success" => false,
        "message" => "User not found"
    ]);
    exit();
}

$user = $result->fetch_assoc();

if ($password !== $user['password']) {
    http_response_code(401);
    echo json_encode([
        "success" => false,
        "message" => "Invalid password"
    ]);
    exit();
}

$token = bin2hex(random_bytes(32));

$update = "UPDATE users SET token = ? WHERE id = ?";
$updateStmt = $conn->prepare($update);
$updateStmt->bind_param("si", $token, $user['id']);
$updateStmt->execute();

echo json_encode([
    "success" => true,
    "message" => "Login successful",
    "data" => [
        "id" => $user['id'],
        "role_id" => $user['role_id'],
        "name" => $user['name'],
        "email" => $user['email'],
        "phone" => $user['phone'],
        "status" => $user['status'],
        "token" => $token
    ]
]);
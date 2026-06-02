<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");

require_once "../config/database.php";
require_once "../middleware/admin_only.php";

$id = $_GET['id'] ?? '';

if (empty($id)) {
    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => "User ID required"
    ]);
    exit();
}

$query = "
SELECT
    id,
    role_id,
    name,
    email,
    phone,
    status,
    created_at,
    updated_at
FROM users
WHERE id = ?
LIMIT 1
";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {

    http_response_code(404);

    echo json_encode([
        "success" => false,
        "message" => "User not found"
    ]);
    exit();
}

$user = $result->fetch_assoc();

echo json_encode([
    "success" => true,
    "message" => "User fetched successfully",
    "data" => $user
]);
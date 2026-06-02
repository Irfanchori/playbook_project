<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");

require_once "../config/database.php";
require_once "../middleware/admin_only.php";

$id = $_POST['id'] ?? '';

if (empty($id)) {

    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => "User ID required"
    ]);
    exit();
}

$query = "
UPDATE users
SET status = 'inactive'
WHERE id = ?
";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {

    echo json_encode([
        "success" => true,
        "message" => "User deactivated successfully"
    ]);

} else {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Failed to deactivate user"
    ]);
}
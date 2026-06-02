<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Authorization");

require_once "../config/database.php";
require_once "../middleware/auth.php";

$user = authenticate($conn);

$query = "
SELECT
    p.id,
    p.permission_name
FROM role_permissions rp
INNER JOIN permissions p
    ON rp.permission_id = p.id
WHERE rp.role_id = ?
";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user['role_id']);
$stmt->execute();

$result = $stmt->get_result();

$permissions = [];

while ($row = $result->fetch_assoc()) {
    $permissions[] = $row['permission_name'];
}

echo json_encode([
    "success" => true,
    "message" => "Permissions fetched successfully",
    "data" => [
        "user_id" => $user['id'],
        "role_id" => $user['role_id'],
        "permissions" => $permissions
    ]
]);
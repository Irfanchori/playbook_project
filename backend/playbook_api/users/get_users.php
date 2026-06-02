<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");

require_once "../config/database.php";
require_once "../middleware/admin_only.php";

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
ORDER BY id DESC
";

$result = $conn->query($query);

$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode([
    "success" => true,
    "message" => "Users fetched successfully",
    "data" => $data
]);
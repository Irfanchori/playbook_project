<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

require_once "../config/database.php";
require_once "../middleware/auth.php";

$authUser = authenticate($conn);

echo json_encode([
    "success" => true,
    "message" => "Profile fetched successfully",
    "data" => [
        "id" => $authUser['id'],
        "role_id" => $authUser['role_id'],
        "name" => $authUser['name'],
        "email" => $authUser['email'],
        "phone" => $authUser['phone'],
        "status" => $authUser['status']
    ]
]);
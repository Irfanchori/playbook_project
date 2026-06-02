<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Authorization");

require_once "../config/database.php";
require_once "../middleware/user_only.php";

$authUser = userOnly($conn);

echo json_encode([
    "success" => true,
    "message" => "Welcome User",
    "data" => $authUser
]);
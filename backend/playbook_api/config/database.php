<?php

header("Content-Type: application/json");

$host = "localhost";
$db_name = "playbook_db";
$username = "root";
$password = "";

$conn = new mysqli($host, $username, $password, $db_name);

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Database connection failed",
        "error" => $conn->connect_error
    ]);
    exit();
}

$conn->set_charset("utf8");
?>
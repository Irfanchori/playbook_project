<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");

require_once "../config/database.php";
require_once "../middleware/admin_only.php";

$admin = adminAuthenticate($conn);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        "success" => false,
        "message" => "Method not allowed"
    ]);
    exit;
}

$rental_id = $_POST['rental_id'] ?? '';
$fine_amount = $_POST['fine_amount'] ?? '';
$fine_reason = $_POST['fine_reason'] ?? '';

if (empty($rental_id) || empty($fine_amount)) {
    echo json_encode([
        "success" => false,
        "message" => "rental_id and fine_amount are required"
    ]);
    exit;
}

$checkRental = mysqli_query($conn, "
    SELECT * FROM rentals
    WHERE id = '$rental_id'
");

if (mysqli_num_rows($checkRental) == 0) {
    echo json_encode([
        "success" => false,
        "message" => "Rental not found"
    ]);
    exit;
}

$insert = mysqli_query($conn, "
    INSERT INTO fines (rental_id, fine_amount, fine_reason)
    VALUES ('$rental_id', '$fine_amount', '$fine_reason')
");

if ($insert) {
    echo json_encode([
        "success" => true,
        "message" => "Fine created successfully"
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Create fine failed",
        "error" => mysqli_error($conn)
    ]);
}
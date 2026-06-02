<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");

require_once "../config/database.php";
require_once "../middleware/admin_only.php";

$admin = adminAuthenticate($conn);

$rental_id = $_POST['rental_id'] ?? '';

if (empty($rental_id)) {
    echo json_encode([
        "success" => false,
        "message" => "rental_id is required"
    ]);
    exit;
}

$check = mysqli_query($conn,"
    SELECT *
    FROM rentals
    WHERE id='$rental_id'
");

if (!$check || mysqli_num_rows($check) == 0) {
    echo json_encode([
        "success" => false,
        "message" => "Rental not found"
    ]);
    exit;
}

$rental = mysqli_fetch_assoc($check);

if ($rental['rental_status'] != 'pending') {
    echo json_encode([
        "success" => false,
        "message" => "Only pending rental can be confirmed"
    ]);
    exit;
}

$update = mysqli_query($conn,"
    UPDATE rentals
    SET rental_status='confirmed',
        updated_at=NOW()
    WHERE id='$rental_id'
");

if ($update) {
    echo json_encode([
        "success" => true,
        "message" => "Rental confirmed successfully"
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Update failed",
        "error" => mysqli_error($conn)
    ]);
}
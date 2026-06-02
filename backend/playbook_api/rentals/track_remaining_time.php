<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");

require_once "../config/database.php";
require_once "../middleware/auth.php";

$user = authenticate($conn);

$rental_id = $_GET['rental_id'] ?? '';

if (empty($rental_id)) {
    echo json_encode([
        "success" => false,
        "message" => "rental_id is required"
    ]);
    exit;
}

$query = mysqli_query($conn,"
    SELECT *
    FROM rentals
    WHERE id='$rental_id'
    AND user_id='{$user['id']}'
");

if (!$query || mysqli_num_rows($query) == 0) {
    echo json_encode([
        "success" => false,
        "message" => "Rental not found"
    ]);
    exit;
}

$rental = mysqli_fetch_assoc($query);

$remaining = 0;

if (
    $rental['rental_status'] != 'completed' &&
    $rental['rental_status'] != 'cancelled'
) {

    $now = time();
    $end = strtotime($rental['end_datetime']);

    $remaining = $end - $now;

    if ($remaining < 0) {
        $remaining = 0;
    }
}

echo json_encode([
    "success" => true,
    "message" => "Remaining time fetched successfully",
    "data" => [
        "rental_id" => $rental['id'],
        "rental_status" => $rental['rental_status'],
        "pickup_status" => $rental['pickup_status'],
        "end_datetime" => $rental['end_datetime'],
        "remaining_seconds" => $remaining
    ]
]);
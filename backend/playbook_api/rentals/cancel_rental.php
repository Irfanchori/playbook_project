<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");

require_once "../config/database.php";
require_once "../middleware/auth.php";

$user = authenticate($conn);

$rental_id = $_POST['rental_id'] ?? '';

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

if ($rental['rental_status'] == 'ongoing') {
    echo json_encode([
        "success" => false,
        "message" => "Cannot cancel ongoing rental"
    ]);
    exit;
}

if ($rental['rental_status'] == 'completed') {
    echo json_encode([
        "success" => false,
        "message" => "Rental already completed"
    ]);
    exit;
}

if ($rental['rental_status'] == 'cancelled') {
    echo json_encode([
        "success" => false,
        "message" => "Rental already cancelled"
    ]);
    exit;
}

$update = mysqli_query($conn,"
    UPDATE rentals
    SET rental_status='cancelled',
        updated_at=NOW()
    WHERE id='$rental_id'
");

if ($update) {

    mysqli_query($conn,"
        UPDATE rental_units
        SET status='available'
        WHERE id='{$rental['rental_unit_id']}'
    ");

    echo json_encode([
        "success" => true,
        "message" => "Rental cancelled successfully"
    ]);

} else {

    echo json_encode([
        "success" => false,
        "message" => "Cancel rental failed",
        "error" => mysqli_error($conn)
    ]);
}
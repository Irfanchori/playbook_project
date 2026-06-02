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

if ($rental['rental_status'] != 'ongoing') {
    echo json_encode([
        "success" => false,
        "message" => "Only ongoing rental can be completed"
    ]);
    exit;
}

$update = mysqli_query($conn,"
    UPDATE rentals
    SET rental_status='completed',
        pickup_status='returned',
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
        "message" => "Rental completed successfully"
    ]);

} else {

    echo json_encode([
        "success" => false,
        "message" => "Complete rental failed",
        "error" => mysqli_error($conn)
    ]);
}
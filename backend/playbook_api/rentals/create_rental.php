<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");

require_once "../config/database.php";
require_once "../middleware/auth.php";

$user = authenticate($conn);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        "success" => false,
        "message" => "Method not allowed"
    ]);
    exit;
}

$rental_unit_id = $_POST['rental_unit_id'] ?? '';
$rental_package_id = $_POST['rental_package_id'] ?? '';
$start_datetime = $_POST['start_datetime'] ?? '';

$guarantee_type = $_POST['guarantee_type'] ?? null;
$guarantee_note = $_POST['guarantee_note'] ?? null;
$note = $_POST['note'] ?? null;

if (
    empty($rental_unit_id) ||
    empty($rental_package_id)
) {
    echo json_encode([
        "success" => false,
        "message" => "rental_unit_id and rental_package_id are required"
    ]);
    exit;
}

if (empty($start_datetime)) {
    echo json_encode([
        "success" => false,
        "message" => "start_datetime is required"
    ]);
    exit;
}

$unitQuery = mysqli_query($conn,"
    SELECT *
    FROM rental_units
    WHERE id='$rental_unit_id'
    AND status='available'
");

if (!$unitQuery || mysqli_num_rows($unitQuery) == 0) {
    echo json_encode([
        "success" => false,
        "message" => "Rental unit not available"
    ]);
    exit;
}

$packageQuery = mysqli_query($conn,"
    SELECT *
    FROM rental_packages
    WHERE id='$rental_package_id'
");

if (!$packageQuery || mysqli_num_rows($packageQuery) == 0) {
    echo json_encode([
        "success" => false,
        "message" => "Rental package not found"
    ]);
    exit;
}

$package = mysqli_fetch_assoc($packageQuery);

$total_price = $package['price'];

$end_datetime = date(
    "Y-m-d H:i:s",
    strtotime($start_datetime . " +".$package['duration_hours']." hours")
);

$insert = mysqli_query($conn,"
    INSERT INTO rentals(
        user_id,
        rental_unit_id,
        rental_package_id,
        start_datetime,
        end_datetime,
        total_price,
        guarantee_type,
        guarantee_note,
        rental_status,
        note
    )
    VALUES(
        '{$user['id']}',
        '$rental_unit_id',
        '$rental_package_id',
        '$start_datetime',
        '$end_datetime',
        '$total_price',
        ".($guarantee_type ? "'$guarantee_type'" : "NULL").",
        ".($guarantee_note ? "'$guarantee_note'" : "NULL").",
        'pending',
        ".($note ? "'$note'" : "NULL")."
    )
");

if ($insert) {
    echo json_encode([
        "success" => true,
        "message" => "Rental created successfully"
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Insert rental failed",
        "error" => mysqli_error($conn)
    ]);
}
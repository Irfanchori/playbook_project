<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");

require_once "../config/database.php";
require_once "../middleware/admin_only.php";

$admin = adminAuthenticate($conn);

$id = $_POST['id'] ?? '';

if (empty($id)) {
    echo json_encode([
        "success" => false,
        "message" => "Unit id required"
    ]);
    exit;
}

$check = mysqli_query($conn, "
    SELECT *
    FROM rental_units
    WHERE id='$id'
");

if (mysqli_num_rows($check) == 0) {
    echo json_encode([
        "success" => false,
        "message" => "Rental unit not found"
    ]);
    exit;
}

$old = mysqli_fetch_assoc($check);

$unit_name = $_POST['unit_name'] ?? $old['unit_name'];
$console_type = $_POST['console_type'] ?? $old['console_type'];
$included_items = $_POST['included_items'] ?? $old['included_items'];
$description = $_POST['description'] ?? $old['description'];
$status = $_POST['status'] ?? $old['status'];
$condition_status = $_POST['condition_status'] ?? $old['condition_status'];

$query = mysqli_query($conn, "
    UPDATE rental_units
    SET
        unit_name='$unit_name',
        console_type='$console_type',
        included_items='$included_items',
        description='$description',
        status='$status',
        condition_status='$condition_status',
        updated_at=NOW()
    WHERE id='$id'
");

if ($query) {
    echo json_encode([
        "success" => true,
        "message" => "Unit updated successfully"
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => mysqli_error($conn)
    ]);
}
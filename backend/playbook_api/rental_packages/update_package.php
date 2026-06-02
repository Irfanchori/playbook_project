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
        "message" => "Package id required"
    ]);
    exit;
}

$check = mysqli_query($conn, "
    SELECT *
    FROM rental_packages
    WHERE id='$id'
");

if (mysqli_num_rows($check) == 0) {
    echo json_encode([
        "success" => false,
        "message" => "Package not found"
    ]);
    exit;
}

$old = mysqli_fetch_assoc($check);

$package_name = $_POST['package_name'] ?? $old['package_name'];
$duration_hours = $_POST['duration_hours'] ?? $old['duration_hours'];
$price = $_POST['price'] ?? $old['price'];
$description = $_POST['description'] ?? $old['description'];
$status = $_POST['status'] ?? $old['status'];

$update = mysqli_query($conn, "
    UPDATE rental_packages
    SET
        package_name='$package_name',
        duration_hours='$duration_hours',
        price='$price',
        description='$description',
        status='$status',
        updated_at=NOW()
    WHERE id='$id'
");

if ($update) {
    echo json_encode([
        "success" => true,
        "message" => "Package updated successfully"
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => mysqli_error($conn)
    ]);
}
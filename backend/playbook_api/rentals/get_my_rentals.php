<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

require_once "../config/database.php";
require_once "../middleware/auth.php";

$user = authenticate($conn);

$query = mysqli_query($conn, "
    SELECT
        rentals.id,
        rentals.start_datetime,
        rentals.end_datetime,
        rentals.total_price,
        rentals.guarantee_type,
        rentals.guarantee_note,
        rentals.pickup_status,
        rentals.rental_status,
        rentals.note,
        rentals.created_at,

        rental_units.unit_name,
        rental_units.console_type,

        rental_packages.package_name,
        rental_packages.duration_hours

    FROM rentals
    JOIN rental_units ON rentals.rental_unit_id = rental_units.id
    JOIN rental_packages ON rentals.rental_package_id = rental_packages.id
    WHERE rentals.user_id = '{$user['id']}'
    ORDER BY rentals.id DESC
");

$data = [];

while ($row = mysqli_fetch_assoc($query)) {
    $data[] = $row;
}

echo json_encode([
    "success" => true,
    "message" => "My rentals fetched successfully",
    "data" => $data
]);
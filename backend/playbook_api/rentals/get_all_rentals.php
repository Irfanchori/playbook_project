<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Authorization");

require_once "../config/database.php";
require_once "../middleware/admin_only.php";

$admin = adminAuthenticate($conn);

$query = "
SELECT
    rentals.id,
    
    users.name AS customer_name,
    users.email,
    users.phone,

    rental_units.unit_name,
    rental_units.console_type,

    rental_packages.package_name,
    rental_packages.duration_hours,

    rentals.start_datetime,
    rentals.end_datetime,
    rentals.total_price,

    rentals.guarantee_type,
    rentals.guarantee_note,

    rentals.pickup_status,
    rentals.rental_status,

    rentals.note,
    rentals.created_at,
    rentals.updated_at

FROM rentals

JOIN users
ON rentals.user_id = users.id

JOIN rental_units
ON rentals.rental_unit_id = rental_units.id

JOIN rental_packages
ON rentals.rental_package_id = rental_packages.id

ORDER BY rentals.id DESC
";

$result = mysqli_query($conn, $query);

$data = [];

while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

echo json_encode([
    "success" => true,
    "message" => "All rentals fetched successfully",
    "total_data" => count($data),
    "data" => $data
]);
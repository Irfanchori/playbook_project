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
    r.id AS rental_id,

    u.name AS customer_name,
    u.phone,

    ru.unit_name,
    ru.console_type,

    rp.package_name,

    r.start_datetime,
    r.end_datetime,

    r.total_price,

    r.guarantee_type,
    r.guarantee_note,

    r.pickup_status,
    r.rental_status,

    p.payment_status,
    p.payment_method,
    p.amount,

    r.created_at

FROM rentals r

LEFT JOIN users u
ON r.user_id = u.id

LEFT JOIN rental_units ru
ON r.rental_unit_id = ru.id

LEFT JOIN rental_packages rp
ON r.rental_package_id = rp.id

LEFT JOIN payments p
ON p.rental_id = r.id

ORDER BY r.id DESC
";

$result = $conn->query($query);

$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode([
    "success" => true,
    "message" => "Transaction report fetched successfully",
    "total_data" => count($data),
    "data" => $data
]);
<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");

require_once "../config/database.php";
require_once "../middleware/admin_only.php";

$admin = adminAuthenticate($conn);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        "success" => false,
        "message" => "Method not allowed"
    ]);
    exit;
}

$rental_id = $_POST['rental_id'] ?? '';

if (empty($rental_id)) {
    echo json_encode([
        "success" => false,
        "message" => "rental_id is required"
    ]);
    exit;
}

$query = "
    SELECT *
    FROM rentals
    WHERE id = ?
    AND rental_status = 'confirmed'
    LIMIT 1
";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $rental_id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo json_encode([
        "success" => false,
        "message" => "Rental not found or not confirmed"
    ]);
    exit;
}

$rental = $result->fetch_assoc();

$updateRental = "
    UPDATE rentals
    SET
        rental_status = 'ongoing',
        pickup_status = 'picked_up',
        updated_at = NOW()
    WHERE id = ?
";

$stmtRental = $conn->prepare($updateRental);
$stmtRental->bind_param("i", $rental_id);
$stmtRental->execute();

$updateUnit = "
    UPDATE rental_units
    SET status = 'rented'
    WHERE id = ?
";

$stmtUnit = $conn->prepare($updateUnit);
$stmtUnit->bind_param("i", $rental['rental_unit_id']);
$stmtUnit->execute();

echo json_encode([
    "success" => true,
    "message" => "Rental started successfully"
]);
<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Authorization");

require_once "../config/database.php";
require_once "../middleware/user_only.php";

$user = userOnly($conn);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    echo json_encode([
        "success" => false,
        "message" => "Method not allowed"
    ]);
    exit;
}

$fine_id = $_POST['fine_id'] ?? '';

if (empty($fine_id)) {

    echo json_encode([
        "success" => false,
        "message" => "fine_id is required"
    ]);
    exit;
}

$check = mysqli_query($conn, "
    SELECT fines.*
    FROM fines
    JOIN rentals
        ON fines.rental_id = rentals.id
    WHERE fines.id = '$fine_id'
    AND rentals.user_id = '{$user['id']}'
");

if (mysqli_num_rows($check) == 0) {

    echo json_encode([
        "success" => false,
        "message" => "Fine not found"
    ]);
    exit;
}

$fine = mysqli_fetch_assoc($check);

if ($fine['fine_status'] == 'paid') {

    echo json_encode([
        "success" => false,
        "message" => "Fine already paid"
    ]);
    exit;
}

$update = mysqli_query($conn, "
    UPDATE fines
    SET fine_status = 'paid'
    WHERE id = '$fine_id'
");

if ($update) {

    echo json_encode([
        "success" => true,
        "message" => "Fine paid successfully"
    ]);

} else {

    echo json_encode([
        "success" => false,
        "message" => "Pay fine failed",
        "error" => mysqli_error($conn)
    ]);
}
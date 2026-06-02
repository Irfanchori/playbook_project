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

$rental_id = $_POST['rental_id'] ?? '';
$payment_method = $_POST['payment_method'] ?? '';
$amount = $_POST['amount'] ?? '';
$payment_note = $_POST['payment_note'] ?? '';

if (empty($rental_id) || empty($payment_method) || empty($amount)) {
    echo json_encode([
        "success" => false,
        "message" => "rental_id, payment_method, and amount are required"
    ]);
    exit;
}

$checkRental = mysqli_query($conn, "
    SELECT * FROM rentals
    WHERE id='$rental_id'
    AND user_id='{$user['id']}'
");

if (mysqli_num_rows($checkRental) == 0) {
    echo json_encode([
        "success" => false,
        "message" => "Rental not found"
    ]);
    exit;
}

$insert = mysqli_query($conn, "
    INSERT INTO payments (
        rental_id,
        payment_method,
        amount,
        payment_status,
        payment_note
    ) VALUES (
        '$rental_id',
        '$payment_method',
        '$amount',
        'unpaid',
        '$payment_note'
    )
");

if ($insert) {
    echo json_encode([
        "success" => true,
        "message" => "Payment created successfully"
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Create payment failed",
        "error" => mysqli_error($conn)
    ]);
}
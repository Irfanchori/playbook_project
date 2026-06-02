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

$payment_id = $_POST['payment_id'] ?? '';
$payment_status = $_POST['payment_status'] ?? '';

if (empty($payment_id) || empty($payment_status)) {
    echo json_encode([
        "success" => false,
        "message" => "payment_id and payment_status are required"
    ]);
    exit;
}

$allowedStatus = ['unpaid', 'paid', 'failed'];

if (!in_array($payment_status, $allowedStatus)) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid payment status"
    ]);
    exit;
}

$check = mysqli_query($conn, "
    SELECT * FROM payments
    WHERE id = '$payment_id'
");

if (!$check || mysqli_num_rows($check) == 0) {
    echo json_encode([
        "success" => false,
        "message" => "Payment not found"
    ]);
    exit;
}

$update = mysqli_query($conn, "
    UPDATE payments
    SET payment_status = '$payment_status'
    WHERE id = '$payment_id'
");

if ($update) {
    echo json_encode([
        "success" => true,
        "message" => "Payment status updated successfully"
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Update failed",
        "error" => mysqli_error($conn)
    ]);
}
<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

require_once "../config/database.php";
require_once "../middleware/admin_only.php";

$admin = adminAuthenticate($conn);

$id = $_POST['id'] ?? '';
$role_id = $_POST['role_id'] ?? '';
$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$phone = $_POST['phone'] ?? '';
$status = $_POST['status'] ?? '';

if (
    empty($id) ||
    empty($role_id) ||
    empty($name) ||
    empty($email) ||
    empty($phone) ||
    empty($status)
) {
    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => "All fields are required"
    ]);
    exit();
}

/*
|--------------------------------------------------------------------------
| CEK EMAIL DUPLIKAT
|--------------------------------------------------------------------------
| Pastikan email yang diinput belum digunakan user lain
|--------------------------------------------------------------------------
*/

$checkQuery = "
    SELECT id
    FROM users
    WHERE email = ?
    AND id != ?
    LIMIT 1
";

$checkStmt = $conn->prepare($checkQuery);
$checkStmt->bind_param("si", $email, $id);
$checkStmt->execute();

$checkResult = $checkStmt->get_result();

if ($checkResult->num_rows > 0) {

    http_response_code(409);

    echo json_encode([
        "success" => false,
        "message" => "Email already used by another user"
    ]);
    exit();
}

/*
|--------------------------------------------------------------------------
| UPDATE USER
|--------------------------------------------------------------------------
*/

$query = "
    UPDATE users
    SET
        role_id = ?,
        name = ?,
        email = ?,
        phone = ?,
        status = ?,
        updated_at = NOW()
    WHERE id = ?
";

$stmt = $conn->prepare($query);

$stmt->bind_param(
    "issssi",
    $role_id,
    $name,
    $email,
    $phone,
    $status,
    $id
);

if ($stmt->execute()) {

    echo json_encode([
        "success" => true,
        "message" => "User updated successfully"
    ]);

} else {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Failed to update user"
    ]);
}
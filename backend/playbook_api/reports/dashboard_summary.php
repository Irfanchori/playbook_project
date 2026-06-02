<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Authorization");

require_once "../config/database.php";
require_once "../middleware/admin_only.php";

$admin = adminAuthenticate($conn);

$totalUsers = $conn->query("
    SELECT COUNT(*) as total
    FROM users
    WHERE role_id = 2
")->fetch_assoc()['total'];

$totalUnits = $conn->query("
    SELECT COUNT(*) as total
    FROM rental_units
")->fetch_assoc()['total'];

$totalPackages = $conn->query("
    SELECT COUNT(*) as total
    FROM rental_packages
    WHERE status = 'active'
")->fetch_assoc()['total'];

$totalRentals = $conn->query("
    SELECT COUNT(*) as total
    FROM rentals
")->fetch_assoc()['total'];

$pendingRentals = $conn->query("
    SELECT COUNT(*) as total
    FROM rentals
    WHERE rental_status = 'pending'
")->fetch_assoc()['total'];

$confirmedRentals = $conn->query("
    SELECT COUNT(*) as total
    FROM rentals
    WHERE rental_status = 'confirmed'
")->fetch_assoc()['total'];

$completedRentals = $conn->query("
    SELECT COUNT(*) as total
    FROM rentals
    WHERE rental_status = 'completed'
")->fetch_assoc()['total'];

$totalRevenue = $conn->query("
    SELECT COALESCE(SUM(amount),0) as total
    FROM payments
    WHERE payment_status = 'paid'
")->fetch_assoc()['total'];

$totalFineRevenue = $conn->query("
    SELECT COALESCE(SUM(fine_amount),0) as total
    FROM fines
    WHERE fine_status = 'paid'
")->fetch_assoc()['total'];

echo json_encode([
    "success" => true,
    "message" => "Dashboard summary fetched successfully",
    "data" => [
        "total_users" => (int)$totalUsers,
        "total_units" => (int)$totalUnits,
        "total_packages" => (int)$totalPackages,
        "total_rentals" => (int)$totalRentals,
        "pending_rentals" => (int)$pendingRentals,
        "confirmed_rentals" => (int)$confirmedRentals,
        "completed_rentals" => (int)$completedRentals,
        "total_revenue" => (int)$totalRevenue,
        "total_fine_revenue" => (int)$totalFineRevenue
    ]
]);
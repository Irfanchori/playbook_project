<?php

require_once "auth.php";

function adminAuthenticate($conn)
{
    $user = authenticate($conn);

    if (!$user || !isset($user['role_id']) || $user['role_id'] != 1) {
        echo json_encode([
            "success" => false,
            "message" => "Access denied. Admin only."
        ]);
        exit;
    }

    return $user;
}
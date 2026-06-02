<?php

require_once "auth.php";

function userOnly($conn)
{
    $user = authenticate($conn);

    if (!$user || $user['role_id'] != 2) {
        http_response_code(403);
        echo json_encode([
            "success" => false,
            "message" => "Access denied. User only."
        ]);
        exit;
    }

    return $user;
}
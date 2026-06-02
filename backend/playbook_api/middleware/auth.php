<?php

function authenticate($conn)
{
    $headers = [];

    if (function_exists('getallheaders')) {
        $headers = getallheaders();
    }

    $authHeader = null;

    if (isset($headers['Authorization'])) {
        $authHeader = $headers['Authorization'];
    } elseif (isset($headers['authorization'])) {
        $authHeader = $headers['authorization'];
    } elseif (isset($_SERVER['HTTP_AUTHORIZATION'])) {
        $authHeader = $_SERVER['HTTP_AUTHORIZATION'];
    } elseif (isset($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) {
        $authHeader = $_SERVER['REDIRECT_HTTP_AUTHORIZATION'];
    }

    if (!$authHeader) {
        http_response_code(401);

        echo json_encode([
            "success" => false,
            "message" => "Authorization token required"
        ]);
        exit;
    }

    $token = str_replace("Bearer ", "", trim($authHeader));

    $stmt = $conn->prepare("
        SELECT *
        FROM users
        WHERE token = ?
        AND status = 'active'
        LIMIT 1
    ");

    $stmt->bind_param("s", $token);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 0) {

        http_response_code(401);

        echo json_encode([
            "success" => false,
            "message" => "Invalid or inactive token"
        ]);
        exit;
    }

    return $result->fetch_assoc();
}
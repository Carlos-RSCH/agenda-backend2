<?php
// backend/api/helpers/auth.php
require_once __DIR__ . "/jwt.php";

function getBearerToken() {
    $headers = null;

    if (isset($_SERVER["Authorization"])) {
        $headers = trim($_SERVER["Authorization"]);
    } elseif (isset($_SERVER["HTTP_AUTHORIZATION"])) {
        $headers = trim($_SERVER["HTTP_AUTHORIZATION"]);
    } elseif (function_exists("apache_request_headers")) {
        $requestHeaders = apache_request_headers();
        if (isset($requestHeaders["Authorization"])) {
            $headers = trim($requestHeaders["Authorization"]);
        }
    }

    if (!empty($headers)) {
        if (preg_match("/Bearer\\s(\\S+)/", $headers, $matches)) {
            return $matches[1];
        }
    }
    return null;
}

function require_user() {
    $token = getBearerToken();
    if (!$token) {
        http_response_code(401);
        echo json_encode(["ok" => false, "message" => "Token no enviado."]);
        exit;
    }

    $payload = jwt_decode($token);
    if (!$payload || !isset($payload["user_id"])) {
        http_response_code(401);
        echo json_encode(["ok" => false, "message" => "Token inválido o expirado."]);
        exit;
    }

    return $payload;
}

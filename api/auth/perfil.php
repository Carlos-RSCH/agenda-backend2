<?php
// backend/api/auth/perfil.php

require_once __DIR__ . "/../config/headers.php";
require_once __DIR__ . "/../config/db.php";
require_once __DIR__ . "/../helpers/auth.php";

$payload = require_user();
$user_id = $payload["user_id"];

$sql = "SELECT id, nombre_de_usuario, fecha_registro FROM usuarios WHERE id = :id LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bindParam(":id", $user_id, PDO::PARAM_INT);
$stmt->execute();
$user = $stmt->fetch();

if (!$user) {
    http_response_code(404);
    echo json_encode(["ok" => false, "message" => "Usuario no encontrado."]);
    exit;
}

echo json_encode(["ok" => true, "user" => $user]);

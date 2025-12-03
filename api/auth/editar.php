<?php
// backend/api/auth/editar.php

require_once __DIR__ . "/../config/headers.php";
require_once __DIR__ . "/../config/db.php";
require_once __DIR__ . "/../helpers/auth.php";

if ($_SERVER["REQUEST_METHOD"] !== "PUT") {
    http_response_code(405);
    echo json_encode(["ok" => false, "message" => "Método no permitido."]);
    exit;
}

$payload = require_user();
$user_id = $payload["user_id"];

$data = json_decode(file_get_contents("php://input"), true);
$nuevo_username = $data["username"] ?? null;

if (!$nuevo_username) {
    http_response_code(400);
    echo json_encode(["ok" => false, "message" => "Nombre de usuario requerido."]);
    exit;
}

// Verificar si el nuevo nombre de usuario ya está en uso por otro usuario
$sql = "SELECT id FROM usuarios WHERE nombre_de_usuario = :username AND id != :id LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bindParam(":username", $nuevo_username);
$stmt->bindParam(":id", $user_id);
$stmt->execute();

if ($stmt->fetch()) {
    http_response_code(409);
    echo json_encode(["ok" => false, "message" => "Ese nombre de usuario ya está en uso."]);
    exit;
}

// Actualizar el nombre de usuario
$sql = "UPDATE usuarios SET nombre_de_usuario = :username WHERE id = :id";
$stmt = $conn->prepare($sql);
$stmt->bindParam(":username", $nuevo_username);
$stmt->bindParam(":id", $user_id);

if ($stmt->execute()) {
    echo json_encode(["ok" => true, "message" => "Perfil actualizado correctamente."]);
} else {
    http_response_code(500);
    echo json_encode(["ok" => false, "message" => "Error al actualizar perfil."]);
}

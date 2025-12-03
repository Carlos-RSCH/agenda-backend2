<?php
// backend/api/auth/registrar.php

require_once __DIR__ . "/../config/headers.php";
require_once __DIR__ . "/../config/db.php";

$data = json_decode(file_get_contents("php://input"), true);
$username = $data["username"] ?? null;
$password = $data["password"] ?? null;

if (!$username || !$password) {
    http_response_code(400);
    echo json_encode(["ok" => false, "message" => "Usuario y contraseña requeridos."]);
    exit;
}

// Evitar duplicados
$sql = "SELECT id FROM usuarios WHERE nombre_de_usuario = :username LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bindParam(":username", $username);
$stmt->execute();

if ($stmt->fetch()) {
    http_response_code(409);
    echo json_encode(["ok" => false, "message" => "El nombre de usuario ya existe."]);
    exit;
}

// Encriptar contraseña
$hash = password_hash($password, PASSWORD_DEFAULT);

// Insertar usuario nuevo
$sql = "INSERT INTO usuarios (nombre_de_usuario, password) VALUES (:username, :password)";
$stmt = $conn->prepare($sql);
$stmt->bindParam(":username", $username);
$stmt->bindParam(":password", $hash);

if ($stmt->execute()) {
    http_response_code(201);
    echo json_encode(["ok" => true, "message" => "Usuario registrado correctamente."]);
} else {
    http_response_code(500);
    echo json_encode(["ok" => false, "message" => "Error al registrar usuario."]);
}

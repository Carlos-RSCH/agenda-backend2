<?php
// backend/api/auth/login.php
require_once __DIR__ . "/../config/headers.php";
require_once __DIR__ . "/../config/db.php";
require_once __DIR__ . "/../helpers/jwt.php";

$data = json_decode(file_get_contents("php://input"), true);
$username = $data["username"] ?? null;
$password = $data["password"] ?? null;

if (!$username || !$password) {
    http_response_code(400);
    echo json_encode(["ok" => false, "message" => "Usuario y contraseña requeridos."]);
    exit;
}

$sql = "SELECT id, nombre_de_usuario, password FROM usuarios WHERE nombre_de_usuario = :username LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bindParam(":username", $username, PDO::PARAM_STR);
$stmt->execute();
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user["password"])) {
    http_response_code(401);
    echo json_encode(["ok" => false, "message" => "Credenciales incorrectas."]);
    exit;
}

$token = jwt_encode(["user_id" => $user["id"], "username" => $user["nombre_de_usuario"]], 3600);

echo json_encode([
    "ok" => true,
    "message" => "Login exitoso",
    "token" => $token,
    "user" => [
        "id" => $user["id"],
        "nombre_de_usuario" => $user["nombre_de_usuario"]
    ]
]);

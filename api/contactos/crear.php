<?php
// backend/api/contactos/crear.php
require_once __DIR__ . "/../config/headers.php";
require_once __DIR__ . "/../config/db.php";
require_once __DIR__ . "/../helpers/auth.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode(["ok" => false, "message" => "Método no permitido."]);
    exit;
}

$payload = require_user();
$user_id = $payload["user_id"];

$data = json_decode(file_get_contents("php://input"), true);

$nombre   = $data["nombre"]   ?? null;
$telefono = $data["telefono"] ?? null;
$apellido  = $data["apellido"]  ?? null;
$email     = $data["email"]     ?? null;
$direccion = $data["direccion"] ?? null;
$notas     = $data["notas"]     ?? null;

if (!$nombre || !$telefono) {
    http_response_code(400);
    echo json_encode(["ok" => false, "message" => "Nombre y teléfono son obligatorios."]);
    exit;
}

$sql = "INSERT INTO contactos (usuario_id, nombre, apellido, telefono, email, direccion, notas)
        VALUES (:usuario_id, :nombre, :apellido, :telefono, :email, :direccion, :notas)";
$stmt = $conn->prepare($sql);
$stmt->bindParam(":usuario_id", $user_id);
$stmt->bindParam(":nombre", $nombre);
$stmt->bindParam(":apellido", $apellido);
$stmt->bindParam(":telefono", $telefono);
$stmt->bindParam(":email", $email);
$stmt->bindParam(":direccion", $direccion);
$stmt->bindParam(":notas", $notas);

if ($stmt->execute()) {
    http_response_code(201);
    echo json_encode(["ok" => true, "message" => "Contacto creado correctamente."]);
} else {
    http_response_code(500);
    echo json_encode(["ok" => false, "message" => "Error al crear contacto."]);
}

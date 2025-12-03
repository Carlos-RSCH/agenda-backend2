<?php
// backend/api/contactos/actualizar.php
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

$id = $_GET["id"] ?? null;
if (!$id) {
    http_response_code(400);
    echo json_encode(["ok" => false, "message" => "ID de contacto requerido."]);
    exit;
}

$sql = "SELECT id FROM contactos WHERE id = :id AND usuario_id = :uid LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bindParam(":id", $id);
$stmt->bindParam(":uid", $user_id);
$stmt->execute();

if (!$stmt->fetch()) {
    http_response_code(404);
    echo json_encode(["ok" => false, "message" => "Contacto no encontrado."]);
    exit;
}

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

$sql = "UPDATE contactos
        SET nombre = :nombre,
            apellido = :apellido,
            telefono = :telefono,
            email = :email,
            direccion = :direccion,
            notas = :notas
        WHERE id = :id AND usuario_id = :uid";
$stmt = $conn->prepare($sql);
$stmt->bindParam(":nombre", $nombre);
$stmt->bindParam(":apellido", $apellido);
$stmt->bindParam(":telefono", $telefono);
$stmt->bindParam(":email", $email);
$stmt->bindParam(":direccion", $direccion);
$stmt->bindParam(":notas", $notas);
$stmt->bindParam(":id", $id);
$stmt->bindParam(":uid", $user_id);

if ($stmt->execute()) {
    echo json_encode(["ok" => true, "message" => "Contacto actualizado correctamente."]);
} else {
    http_response_code(500);
    echo json_encode(["ok" => false, "message" => "Error al actualizar contacto."]);
}

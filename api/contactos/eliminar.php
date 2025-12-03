<?php
// backend/api/contactos/eliminar.php
require_once __DIR__ . "/../config/headers.php";
require_once __DIR__ . "/../config/db.php";
require_once __DIR__ . "/../helpers/auth.php";

if ($_SERVER["REQUEST_METHOD"] !== "DELETE") {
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

$sql = "DELETE FROM contactos WHERE id = :id AND usuario_id = :uid";
$stmt = $conn->prepare($sql);
$stmt->bindParam(":id", $id);
$stmt->bindParam(":uid", $user_id);

if ($stmt->execute()) {
    echo json_encode(["ok" => true, "message" => "Contacto eliminado correctamente."]);
} else {
    http_response_code(500);
    echo json_encode(["ok" => false, "message" => "Error al eliminar contacto."]);
}

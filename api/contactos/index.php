<?php
// backend/api/contactos/index.php
require_once __DIR__ . "/../config/headers.php";
require_once __DIR__ . "/../config/db.php";
require_once __DIR__ . "/../helpers/auth.php";

$payload = require_user();
$user_id = $payload["user_id"];

$sql = "SELECT * FROM contactos WHERE usuario_id = :uid ORDER BY fecha_creacion DESC";
$stmt = $conn->prepare($sql);
$stmt->bindParam(":uid", $user_id, PDO::PARAM_INT);
$stmt->execute();
$contactos = $stmt->fetchAll();

echo json_encode(["ok" => true, "data" => $contactos]);

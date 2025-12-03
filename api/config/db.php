<?php
// backend/api/config/db.php
$host = "localhost";
$db_name = "agenda_db";
$username = "root";
$password = "1604";

try {
    $dsn = "mysql:host={$host};dbname={$db_name};charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];
    $conn = new PDO($dsn, $username, $password, $options);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["ok" => false, "message" => "Error de conexión a la base de datos."]);
    exit;
}

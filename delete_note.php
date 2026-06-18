<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit();
}

require_once "config/database.php";

$data = json_decode(
    file_get_contents("php://input"),
    true
);

$id = $data["id"] ?? 0;

$sql = "DELETE FROM notes WHERE id = ?";

$stmt = $conn->prepare($sql);

$success = $stmt->execute([$id]);

echo json_encode([
    "success" => $success
]);
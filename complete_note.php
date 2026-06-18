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

$noteId = $data["note_id"] ?? 0;
$userId = $data["user_id"] ?? 0;

/* marcar nota completada */
$sql = "UPDATE notes
        SET completed = 1
        WHERE id = ?";

$stmt = $conn->prepare($sql);
$stmt->execute([$noteId]);

/* revisar premium */
$sql = "SELECT is_premium
        FROM users
        WHERE id = ?";

$stmt = $conn->prepare($sql);
$stmt->execute([$userId]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

$points = ($user["is_premium"] == 1)
    ? 20
    : 10;

/* sumar puntos */
$sql = "UPDATE users
        SET points = points + ?
        WHERE id = ?";

$stmt = $conn->prepare($sql);
$success = $stmt->execute([
    $points,
    $userId
]);

$updatedPoints = null;
if ($success) {
    $sql = "SELECT points FROM users WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$userId]);
    $userPoints = $stmt->fetch(PDO::FETCH_ASSOC);
    $updatedPoints = $userPoints["points"] ?? null;
}

echo json_encode([
    "success" => $success,
    "points_added" => $points,
    "points" => $updatedPoints
]);
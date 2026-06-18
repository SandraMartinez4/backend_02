<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit();
}

require_once "config/database.php";

$data = json_decode(file_get_contents("php://input"), true);

$id = $data["user_id"] ?? null;
$reward_id = $data["reward_id"] ?? null;
$cost = intval($data["cost"] ?? 0);

if (!$id || !$reward_id || $cost <= 0) {
    echo json_encode([
        "success" => false,
        "message" => "Datos inválidos para canjear la recompensa."
    ]);
    exit();
}

// Obtener puntos actuales
$sql = "SELECT points FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    echo json_encode([
        "success" => false,
        "message" => "Usuario no encontrado."
    ]);
    exit();
}

$currentPoints = intval($user["points"] ?? 0);
if ($currentPoints < $cost) {
    echo json_encode([
        "success" => false,
        "message" => "No tienes suficientes puntos para esta recompensa."
    ]);
    exit();
}

// Restar puntos
$newPoints = $currentPoints - $cost;
$sql = "UPDATE users SET points = ? WHERE id = ?";
$stmt = $conn->prepare($sql);
$success = $stmt->execute([$newPoints, $id]);

if (!$success) {
    echo json_encode([
        "success" => false,
        "message" => "No se pudo procesar el canje."
    ]);
    exit();
}

// Respuesta final
echo json_encode([
    "success" => true,
    "message" => "🎉 Recompensa canjeada correctamente. ¡Disfruta tu regalo!",
    "points" => $newPoints
]);

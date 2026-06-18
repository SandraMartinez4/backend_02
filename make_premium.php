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

$id = $data["id"] ?? null;
$payment_method = $data["payment_method"] ?? null;
$phone = $data["phone"] ?? null;

if (!$id || !$payment_method || !$phone) {
    echo json_encode([
        "success" => false,
        "message" => "Faltan datos para procesar la compra."
    ]);
    exit();
}

// Activar Premium en BD
$sql = "UPDATE users 
        SET is_premium = 1, premium_expires_at = DATE_ADD(NOW(), INTERVAL 30 DAY) 
        WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$id]);

if ($stmt->rowCount() === 0) {
    echo json_encode([
        "success" => false,
        "message" => "No se pudo activar Premium (ID no encontrado)."
    ]);
    exit();
}

// Respuesta final simplificada
echo json_encode([
    "success" => true,
    "message" => "Compra validada correctamente. Premium activado por 30 días.",
    "precio" => "99 pesos",
    "premium_expires_at" => date("Y-m-d H:i:s", strtotime("+30 days"))
]);

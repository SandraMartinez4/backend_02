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

$email = $data["email"];
$password = $data["password"];

$sql = "SELECT * FROM users WHERE email = ?";

$stmt = $conn->prepare($sql);
$stmt->execute([$email]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && password_verify($password, $user["password"])) {
    if ($user["is_premium"] == 1 && $user["premium_expires_at"] !== null) {
        $expiresAt = strtotime($user["premium_expires_at"]);
        if ($expiresAt !== false && $expiresAt < time()) {
            $expireStmt = $conn->prepare("UPDATE users SET is_premium = 0 WHERE id = ?");
            $expireStmt->execute([$user["id"]]);
            $user["is_premium"] = 0;
        }
    }

    echo json_encode([
        "success" => true,
        "user" => [
            "id" => $user["id"],
            "name" => $user["name"],
            "email" => $user["email"],
            "points" => $user["points"],
            "is_premium" => $user["is_premium"],
            "font_family" => $user["font_family"],
            "premium_expires_at" => $user["premium_expires_at"]
        ]
    ]);

} else {

    echo json_encode([
        "success" => false,
        "message" => "Credenciales incorrectas"
    ]);
} 
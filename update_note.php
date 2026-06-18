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


$sql = "SELECT is_premium FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

$isPremium = $user["is_premium"] ?? 0;





$id = $data["id"] ?? 0;

$title =
    $data["title"] ?? "";

$content =
    $data["content"] ?? "";

$note_color =
    $data["note_color"] ?? "#ffffff";

$font_family =
    $data["font_family"] ?? "Inter";

$sql = "
UPDATE notes
SET
    title = ?,
    content = ?,
    note_color = ?,
    font_family = ?
WHERE id = ?
";

if ($isPremium == 0) {
    $note_color = "#ffffff";
    $font_family = "Inter";
    $image_url = null;
}



$stmt = $conn->prepare($sql);

$success = $stmt->execute([
    $title,
    $content,
    $note_color,
    $font_family,
    $id
]);

echo json_encode([
    "success" => $success
]);
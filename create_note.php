<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit();
}

require_once "config/database.php";

$user_id = $_POST["user_id"] ?? 0;
$title = $_POST["title"] ?? "";
$content = $_POST["content"] ?? "";

$note_color =
    $_POST["note_color"] ?? "#ffffff";

$font_family =
    $_POST["font_family"] ?? "Inter";

$image_url = null;

if (
    isset($_FILES["image"])
    &&
    $_FILES["image"]["error"] == 0
) {

    $uploadDir =
        "uploads/";

    if (!file_exists($uploadDir)) {
        mkdir(
            $uploadDir,
            0777,
            true
        );
    }

    $fileName =
        time() .
        "_" .
        basename(
            $_FILES["image"]["name"]
        );

    $targetFile =
        $uploadDir .
        $fileName;

    move_uploaded_file(
        $_FILES["image"]["tmp_name"],
        $targetFile
    );

    $image_url = $targetFile;
}

$sql = "
INSERT INTO notes
(
 user_id,
 title,
 content,
 note_color,
 font_family,
 image_url
)
VALUES
(
 ?, ?, ?, ?, ?, ?
)
";

$stmt = $conn->prepare($sql);

$success = $stmt->execute([
    $user_id,
    $title,
    $content,
    $note_color,
    $font_family,
    $image_url
]);

echo json_encode([
    "success" => $success
]);
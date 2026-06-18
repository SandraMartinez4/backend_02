<?php

header("Access-Control-Allow-Origin: http://localhost:5173");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

try {

    require_once "config/database.php";

    $data = json_decode(
        file_get_contents("php://input"),
        true
    );

    if (!isset($data["id"])) {

        echo json_encode([
            "success" => false,
            "message" => "ID no recibido"
        ]);

        exit();
    }

    $id = $data["id"];

    $sql = "DELETE FROM notes WHERE id = ?";

    $stmt = $conn->prepare($sql);

    $success = $stmt->execute([$id]);

    echo json_encode([
        "success" => $success
    ]);

} catch (Exception $e) {

    echo json_encode([
        "success" => false,
        "error" => $e->getMessage()
    ]);

}